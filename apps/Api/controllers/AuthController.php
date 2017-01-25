<?php

namespace Api\Controllers;

use Phalcon\Mvc\Controller,
    Api\Misc\ApiExceptions  as ApiException;

use Api\Models\Users    as Users,
    Api\Models\Team     as Team,
    Api\Models\Clients  as Clients;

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

      elseif(!password_verify( $password , $user->password )):
        return ApiException::AccessDenied("password");

      else:

        $this->session->set("kestt_session", $user->_);

        $info = UserInfo::findFirstByUid($user->_);
        if(!$info) { return ApiException::Unknown(); }

        $this->flags['data'] = [
          'status'    =>  "success",
          'message'   =>  "Wellcome, {$info->name} !",
          'redirect'  =>  ["/",0]
        ];

      endif;

    }
    catch(\Exception $e)
    {
      $this->flags['data'] = [
        'status'  => "error",
        'message' => $e->getMessage()
      ];
    }

    return $this->response->setJsonContent($this->flags['data']);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }

  public function LogoutAction()
  {
    $this->session->destroy();
    return $this->response->redirect();
  }
}
