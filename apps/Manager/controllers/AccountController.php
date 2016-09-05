<?php

namespace Manager\Controllers;

use Manager\Models\Users as Users,
    Manager\Models\Clients  as Clients,
    Manager\Models\Currencies  as Currencies,
    Manager\Models\Team  as Team;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class AccountController extends ControllerBase
{
  public function IndexAction()
  {
    $this->assets->addCss("assets/manager/css/pages/profile.css");
    $user = Users::findFirst($this->session->get($this->rhino_token));
    $form = new Form;

    $element['currency'] = new Select( "currency" , Currencies::find(["order"=>"code asc"]) ,[
      'using' => ['_','code'],
      'class' => "validate",
    ]);

    $element['security'] = new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken(),
    ]);

    # SELECT VIEW
    if($user->permission >= $this->permissions->team):

      $member = Team::query()
      ->columns([
        "Manager\Models\Team.name",
        "Manager\Models\Team.image",
        "Manager\Models\Team.phone",
        "Manager\Models\Users.email",
        "Manager\Models\Users.username",
      ])
      ->innerJoin("Manager\Models\Users","Manager\Models\Team.uid = Manager\Models\Users._")
      ->where("Manager\Models\Team.uid = :user:")
      ->bind([
        "user" => $user->_
      ])
      ->execute();

      $this->view->member = $member[0];
      $this->view->pick("account/member");

    elseif($user->permission <= $this->permissions->client):

      $client = Clients::query()
      ->columns([
        'Manager\Models\Clients._',
        'Manager\Models\Clients.name',
        'Manager\Models\Clients.phone',
        'Manager\Models\Clients.domain',
        'Manager\Models\Clients.image',
        'Manager\Models\Clients.company',
        'Manager\Models\Clients.role',
        'Manager\Models\Clients.address',
        'Manager\Models\Clients.country',
        'Manager\Models\Clients.zip',
        'Manager\Models\Clients.currency',
        'Manager\Models\Clients.city',
        'Manager\Models\Clients.state',
        'Manager\Models\Clients.vat',
        'Manager\Models\Users.username',
        'Manager\Models\Users.email',
        'Manager\Models\Currencies.code as currency',
      ])
      ->innerJoin('Manager\Models\Users', 'Manager\Models\Users._ = Manager\Models\Clients.uid')
      ->innerJoin('Manager\Models\Currencies', 'Manager\Models\Currencies._ = Manager\Models\Clients.currency')
      ->where("Manager\Models\Clients.uid = :user: ")
      ->bind([
        "user" => $user->_
      ])
      ->execute();

      $element['currency']->setAttribute("value",$client[0]->currency);

      $this->view->client = $client[0];
      $this->view->pick("account/client");
    endif;

    foreach($element as $e){ $form->add($e); }
    $this->view->form = $form;
  }

  public function UpdateAction()
  {
    $this->response->setContentType("application/json");

    $id = $this->session->get($this->rhino_token);
    $m = Team::findFirstByUid($id);
    $c = Clients::findFirstByUid($id);
    $u = Users::findFirst($id);

    $username = preg_replace('/\s+/', '', $this->request->getPost("username","string"));
    $password = preg_replace('/\s+/', '', $this->request->getPost("password","string"));
    $email    = $this->request->getPost("email","email");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->isEmail($email)):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid E-Mail Address.";

    elseif( $email != $u->email && Users::findFirstByEmail($email)->_ != NULL ):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "E-Mail already in use, please use a different e-mail address.";

    elseif( $username != $u->username && Users::findFirstByUsername($username)->_ != NULL ):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Username already in use, please use a different username.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      if($this->request->hasFiles()):
        unlink("assets/manager/images/avatar/{$m->image}");
        foreach($this->request->getUploadedFiles() as $file):
          $filename = substr(sha1(uniqid()), 0, 12).'.'.$file->getExtension();
          $file->moveTo("assets/manager/images/avatar/{$filename}");
        endforeach;
      else:
        $filename = $m->image;
      endif;

        $u->username   = $username;
        $u->password   = ($password != null ) ? password_hash($password, PASSWORD_BCRYPT ) : $u->password;
        $u->email      = $email;
        $u->save();

      if($m)
      {
        $m->name    = $this->request->getPost("name","string");
        $m->phone   = $this->request->getPost("phone","string");
        $m->image   = $filename;
        $m->save();
      }
      elseif($c)
      {
        $c->name      = $this->request->getPost("name","string");
        $c->phone     = $this->request->getPost("phone","string");
        $c->domain    = $this->request->getPost("domain","string");
        $c->address   = $this->request->getPost("address","string");
        $c->zip       = $this->request->getPost("zip","string");
        $c->country   = $this->request->getPost("country","string");
        $c->city      = $this->request->getPost("city","string");
        $c->state     = $this->request->getPost("state","string");
        $c->vat       = $this->request->getPost("vat","string");
        $c->currency  = $this->request->getPost("currency","string");
        $c->company   = $this->request->getPost("company","string");
        $c->role      = $this->request->getPost("role","string");
        $c->save();
      }


      $this->flags['toast']     = "success";
      $this->flags['title']     = "Account information successfully updated!";
      $this->flags['redirect']  = "/account";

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
