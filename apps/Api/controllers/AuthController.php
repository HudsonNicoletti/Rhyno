<?php

namespace Api\Controllers;

use Phalcon\Mvc\Controller,
    Api\Misc\ApiExceptions  as ApiException;

use Api\Models\Users        as Users,
    Api\Models\Team         as Team,
    Api\Models\Clients      as Clients,
    Api\Models\RequestCodes as RequestCodes;

class AuthController extends ControllerBase
{
  public function LoginAction()
  {
    $this->response->setContentType("application/json");

    $username = preg_replace('/\s+/', '', $this->request->getPost("username","string"));
    $password = preg_replace('/\s+/', '', $this->request->getPost("password","string"));
    $user = ( !$this->isEmail( $username ) ) ? Users::findFirstByUsername($username) : Users::findFirstByEmail($username);

    try
    {
      if(!$this->request->isPost()):
        return ApiException::InvalidRequestMethod();

      elseif(!$user->_):
        return ApiException::DoesNotExist("user");

      elseif(!in_array( $user->permission , range( $this->permissions->client, $this->permissions->admin ))):
        return ApiException::AccessDenied(null);

      elseif(!password_verify( $password , $user->password )):
        return ApiException::AccessDenied("password");

      elseif(!$this->security->checkToken()):
        return ApiException::InvalidCsrfToken();

      else:

        $this->session->set($this->rhyno_token, $user->_);

        $team   = Team::findFirstByUid($user->_);
        $client = Clients::findFirstByUid($user->_);

        if(!$team && !$client)
        {
          return ApiException::DoesNotExist("user");
        }

        $name = ( $team->name ?: $client->name );

        $this->flags['data'] = [
          'status'    =>  true,
          'label'     =>  "success",
          'message'   =>  "Wellcome, {$name} !",
          'redirect'  =>  (object)["location"=>"/","time"=>0]
        ];

      endif;

    }
    catch(\Exception $e)
    {
      $this->flags['data'] = [
        'status'  => false,
        "label"   => "error",
        'message' => $e->getMessage(),
        'redirect'=> false
      ];
    }

    return $this->response->setJsonContent($this->flags);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }

  public function LogoutAction()
  {
    $this->session->destroy();
    return $this->response->redirect();
  }

  public function RequestCodeAction()
  {
    $this->response->setContentType("application/json");

    $username = preg_replace('/\s+/', '', $this->request->getPost("username"));
    $user     = ( $this->isEmail( $username ) ) ? Users::findFirstByEmail($username) : Users::findFirstByUsername($username);

    try
    {
      if(!$this->request->isPost()):
        return ApiException::InvalidRequestMethod();

      elseif(!$username):
        return ApiException::EmptyInput("username");

      elseif(!$user):
        return ApiException::DoesNotExist("user");

      elseif(!$this->security->checkToken()):
        return ApiException::InvalidCsrfToken();
      endif;

      $code = sha1(time());
      $hash = sha1($code);

      # Set Request Code
      $request_code = new RequestCodes;
        $request_code->user    = $user->_;
        $request_code->code    = password_hash($code, PASSWORD_BCRYPT );
        $request_code->hash    = $hash;
        $request_code->expires = (new \DateTime("+25 minutes"))->format("Y-m-d H:i:s");
      if(!$request_code->save())
      {
        return ApiException::CouldNotSave();
      }

      # send email
      $this->mail->functions->From       = $this->configuration->mail->email;
      $this->mail->functions->FromName   = $this->configuration->mail->name;

      $this->mail->functions->addAddress($user->email,  $user->name);
      $this->mail->functions->Subject = "Password Rest Confirmation";

      $this->mail->functions->Body = (new Mustache)->render(file_get_contents(__DIR__."/../../../templates/mail.tpl"), [
        'PASSWORD_RESET' => true,
        'SENDER'  => $this->configuration->app->title,
        'LOGO'    => 'data: '.mime_content_type("assets/manager/images/{$this->configuration->app->logo}").';base64,'.base64_encode(file_get_contents("assets/manager/images/{$this->configuration->app->logo}")),
        'CODE'    => $code,
        'LINK'    => $this->request->getHttpHost().$this->rhyno_url."/login/confirmation/{$hash}",
        'DATE'    => (new \DateTime())->format($this->rhyno_date)
      ]);

      if(!$this->mail->functions->send())
      {
        return ApiException::EmailSendError($user->email);
      }
      $this->mail->functions->ClearAddresses();

      # response
      $this->flags['data'] = [
        'status'  => true,
        "label"   => "success",
        'message' => "An E-Mail was sent to you! Please follow the instructions to create a new password.",
        'redirect'=> ["location"=>"{$this->rhyno_url}/login/confirmation/{$hash}","time"=>2500]
      ];

    }
    catch (\Exception $e)
    {
      $this->flags['data'] = [
        'status'  => false,
        "label"   => "error",
        'message' => $e->getMessage(),
        'redirect'=> false
      ];
    }

    return $this->response->setJsonContent($this->flags);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }
}
