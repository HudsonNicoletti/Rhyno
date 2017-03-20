<?php

namespace Api\Controllers;

use Phalcon\Mvc\Controller;

use Api\Misc\ApiExceptions  as ApiException,
    Api\Misc\ApiFunctions   as ApiFunctions;

use Mustache_Engine as Mustache;

use Api\Models\Users        as Users,
    Api\Models\Team         as Team,
    Api\Models\Clients      as Clients,
    Api\Models\RequestCodes as RequestCodes;

class AuthController extends ControllerBase
{
  public function LoginAction()
  {
    $this->response->setContentType("application/json");

    $ApiFunctions  = new ApiFunctions;
    $permission    = $this->app->permission;

    try
    {
      /* strip spacing */
      $inputs = $ApiFunctions->StripSpaces([
        "username" => $this->request->getPost("username","string"),
        "password" => $this->request->getPost("password","string"),
      ]);

      /* verify empty inputs */
      $ApiFunctions->CheckForNull([
        $this->rhyno_translate->global->labels->username => $inputs->username ,
        $this->rhyno_translate->global->labels->password => $inputs->password ,
      ]);

      /* user data */
      $user = (!$ApiFunctions->isEmail($inputs->username)) ? Users::findFirstByUsername($inputs->username) : Users::findFirstByEmail($inputs->username);

      if(!$this->request->isPost()):
        return ApiException::InvalidRequestMethod();

      elseif(!$user):
        return ApiException::AccessDenied();

      elseif(!in_array( $user->permission , range( $permission->client, $permission->admin ))):
        return ApiException::AccessDenied();

      elseif(!password_verify( $inputs->password , $user->password )):
        return ApiException::PasswordDenied();

      elseif(!$this->security->checkToken()):
        return ApiException::InvalidCsrfToken();
      else:

        $this->session->set($this->rhyno_token, $user->_);

        # get right name
        switch ($user->permission)
        {
          case $permission->client :
            $name = Clients::findFirstByUid($user->_)->name;
          break;
          case $permission->team :
            $name = Team::findFirstByUid($user->_)->name;
          break;
          case $permission->admin :
            $name = Team::findFirstByUid($user->_)->name;
          break;
        }

        if(!$name)
        {
          return ApiException::DoesNotExist("user");
        }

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

    $ApiFunctions  = new ApiFunctions;

    try
    {
      /* strip spacing */
      $inputs = $ApiFunctions->StripSpaces([
        "username" => $this->request->getPost("username","string"),
      ]);

      /* verify empty inputs */
      $ApiFunctions->CheckForNull([
        $this->rhyno_translate->global->labels->username => $inputs->username ,
      ]);

      $user = ( $ApiFunctions->isEmail( $inputs->username ) ) ? Users::findFirstByEmail($inputs->username) : Users::findFirstByUsername($inputs->username);

      if(!$this->request->isPost()):
        return ApiException::InvalidRequestMethod();

      elseif(!$user):
        return ApiException::Unreachable();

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

      switch ($user->permission)
      {
        case $this->permissions->client  : $name = Clients::findFirstByUid($user->_)->name; break;
        case $this->permissions->team    : $name = Team::findFirstByUid($user->_)->name; break;
        case $this->permissions->admin   : $name = Team::findFirstByUid($user->_)->name; break;
      }

      $body = (new Mustache)->render(file_get_contents(__DIR__."/../../../templates/mail.tpl"), [
        'PASSWORD_RESET' => true,
        'SENDER'  => $this->app->data->title,
        'CODE'    => $code,
        'LINK'    => $this->request->getHttpHost().$this->rhyno_url."/login/confirmation/{$hash}",
        'DATE'    => $ApiFunctions->getDate()
      ]);

      $ApiFunctions->sendEmail([
        "to"    =>  [ "name"  => $name,
                      "email" => $user->email ],
        "subject" => "Password Rest Confirmation",
        "body"    => $body,
      ]);

      # response
      $this->flags['data'] = [
        'status'  => true,
        "label"   => "success",
        'message' => "An E-Mail was sent to you! Please follow the instructions to create a new password.",
        'redirect'=> (object)["location"=>"{$this->rhyno_url}/login/confirmation/{$hash}","time"=>2500]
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

  public function VerifyCodeAction()
  {
    $this->response->setContentType("application/json");

    $ApiFunctions  = new ApiFunctions;

    try
    {

      $hash = $this->dispatcher->getParam("hash","string");
      $data = RequestCodes::findFirstByHash($hash);

      /* strip spacing */
      $inputs = $ApiFunctions->StripSpaces([
        "code"      => $this->request->getPost("code","string"),
        "password"  => $this->request->getPost("password","string"),
      ]);

      /* verify empty inputs */
      $ApiFunctions->CheckForNull([
        $this->rhyno_translate->global->labels->security_code => $inputs->code ,
        $this->rhyno_translate->global->labels->password      => $inputs->password ,
      ]);

      if(!$this->request->isPost()):
        return ApiException::InvalidRequestMethod();

      elseif(!$data):
        return ApiException::Unreachable();

      elseif(!password_verify($inputs->code, $data->code)):
        return ApiException::SecurityCodeDenied();

      elseif(!$this->security->checkToken()):
        return ApiException::InvalidCsrfToken();
      endif;

      # REMOVE THE REQUEST CODE
      if(!$data->delete())
      {
        return ApiException::CouldNotRemove();
      }

      # UPDATE Password
      $user = Users::findFirst($data->user);
      $user->password = password_hash($pass , PASSWORD_BCRYPT );
      if(!$user->save())
      {
        return ApiException::CouldNotSave();
      }

      # response
      $this->flags['data'] = [
        'status'  => true,
        "label"   => "success",
        'message' => "Your password has been reset! You will be redirected to the login screen.",
        'redirect'=> (object)["location"=>"/login","time"=>2500]
      ];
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
}
