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
        return ApiException::AccessDenied(null);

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
          return ApiException::Unknown();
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
}
