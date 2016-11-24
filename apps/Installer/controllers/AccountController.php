<?php

namespace Installer\Controllers;

use Mustache_Engine as Mustache;

use Installer\Models\Users as Users,
    Installer\Models\Team as Team;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\Hidden;

class IndexController extends ControllerBase
{
  public function CreateAction()
  {

      $this->response->setContentType("application/json");

      $username = preg_replace('/\s+/', '', $this->request->getPost("username","string"));
      $password = preg_replace('/\s+/', '', $this->request->getPost("password","string"));
      $email    = $this->request->getPost("email","email");

      if(!$this->request->isPost()):
        $this->flags['status'] = false ;
        $this->flags['toast']  = "error";
        $this->flags['title']  = "Invalid Method.";

      elseif(!$this->request->getPost("name","string")):
        $this->flags['status'] = false ;
        $this->flags['toast']  = "error";
        $this->flags['title']  = "Please input the member's name.";

      elseif(!$email):
        $this->flags['status'] = false ;
        $this->flags['toast']  = "error";
        $this->flags['title']  = "Please input the member's e-mail address.";

      elseif(!$username || !$password):
        $this->flags['status'] = false ;
        $this->flags['toast']  = "error";
        $this->flags['title']  = "Please input the member's login information.";

      elseif(!$this->isEmail($email)):
        $this->flags['status'] = false ;
        $this->flags['toast']  = "error";
        $this->flags['title']  = "Invalid E-Mail Address.";

      elseif( Users::findFirstByEmail($email)->_ != NULL ):
        $this->flags['status'] = false ;
        $this->flags['toast']  = "error";
        $this->flags['title']  = "E-Mail already in use, please use a different e-mail.";

      elseif( Users::findFirstByUsername($username)->_ != NULL ):
        $this->flags['status'] = false ;
        $this->flags['toast']  = "error";
        $this->flags['title']  = "Username already in use, please use a different username.";

      elseif(!$this->security->checkToken()):
        $this->flags['status'] = false ;
        $this->flags['toast']  = "error";
        $this->flags['title']  = "Invalid CSRF Token.";
      endif;

      if($this->flags['status']):

        $user = new Users;
          $user->username   = $username;
          $user->password   = password_hash($password, PASSWORD_BCRYPT );
          $user->email      = $email;
          $user->permission = $this->permissions->admin;
        if($user->save())
        {
          $member = new Team;
            $member->uid    = $user->_;
            $member->name   = $this->request->getPost("name","string");
            $member->phone  = $this->request->getPost("phone","string");
            $member->image  = null;
          $member->save();
        }

        $this->flags['toast']      = "success";
        $this->flags['title']      = "Account successfully created!";
        $this->flags['redirect']   = "{$this->rhyno_url}/team";

      endif;

      return $this->response->setJsonContent([
        "toast"     =>  $this->flags['toast'],
        "title"     =>  $this->flags['title'],
        "redirect"  =>  $this->flags['redirect'],
        "time"      =>  $this->flags['time']
      ]);

      $this->response->send();
      $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }
}
