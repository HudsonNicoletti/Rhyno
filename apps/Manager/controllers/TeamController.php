<?php

namespace Manager\Controllers;

use Manager\Models\Team         as Team,
    Manager\Models\Users        as Users,
    Manager\Models\Tasks        as Tasks,
    Manager\Models\Assignments  as Assignments,
    Manager\Models\Departments  as Departments,
    Manager\Models\DepartmentMembers  as DepartmentMembers;

use Mustache_Engine as Mustache,
    Gregwar\Image\Image as ImageHandler;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class TeamController extends ControllerBase
{
  private $member_info_inner;
  private $member_info_email;

  public function onConstruct()
  {
    $this->member_info_inner = $this->configuration->team_notification->member_info_inner;
    $this->member_info_email = $this->configuration->team_notification->member_info_email;
  }
  public function IndexAction()
  {
    switch($this->rhyno_user->permission)
    {
      case $this->permissions->admin:
        $this->view->pick("team/admin/index");
      break;
      case $this->permissions->team:
        if($this->configuration->team_crud->members_page)
        {
          $this->view->pick("team/team/index");
          $this->view->crud = $this->configuration->team_crud;
        }
        else
        {
          $this->permissionHandler("admin");
        }
      break;
      case $this->permissions->client:
        $this->permissionHandler("team");
      break;
    }

    $members = Users::query()
    ->columns([
      'Manager\Models\Users.email',
      'Manager\Models\Team.name',
      'Manager\Models\Team._',
      'Manager\Models\Team.image',
      'Manager\Models\Team.phone'
    ])
    ->innerJoin('Manager\Models\Team', 'Manager\Models\Team.uid = Manager\Models\Users._')
    ->orderBy("name ASC")
    ->execute();

    $this->view->members = $members;
  }

  public function NewAction()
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

      $filename = null;
      if($this->request->hasFiles()):
        foreach($this->request->getUploadedFiles() as $file):
          $filename = substr(sha1(uniqid()), 0, 12).'.'.$file->getExtension();
          $file->moveTo("assets/manager/images/avatar/{$filename}");
          $this->ResizeImage("assets/manager/images/avatar/{$filename}",[75,75]);
        endforeach;
      endif;

      $user = new Users;
        $user->username   = $username;
        $user->password   = password_hash($password, PASSWORD_BCRYPT );
        $user->email      = $email;
        $user->permission = $this->permissions->team;
      if($user->save())
      {
        $member = new Team;
          $member->uid    = $user->_;
          $member->name   = $this->request->getPost("name","string");
          $member->phone  = $this->request->getPost("phone","string");
          $member->image  = $filename;
        $member->save();
      }

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Member successfully created!";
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

  public function UpdateAction()
  {
    $this->response->setContentType("application/json");

    $m = Team::findFirst($this->dispatcher->getParam("member","int"));
    $u = Users::findFirst($m->uid);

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

    elseif(!$username):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please input the member's login information.";

    elseif(!$this->isEmail($email)):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid E-Mail Address.";

    elseif( $email != $u->email && Users::findFirstByEmail($email)->_ != NULL ):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "E-Mail already in use, please use a different e-mail.";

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
          $this->ResizeImage($_SERVER['DOCUMENT_ROOT']."assets/manager/images/avatar/{$filename}",[75,75]);
        endforeach;
      else:
        $filename = $m->image;
      endif;

        $u->username   = $username;
        $u->password   = ($password != null ) ? password_hash($password, PASSWORD_BCRYPT ) : $u->password;
        $u->email      = $email;
        $u->save();

        $m->name          = $this->request->getPost("name","string");
        $m->phone         = $this->request->getPost("phone","string");
        $m->image         = $filename;
        $m->save();

        ($this->member_info_inner) ? $this->NewNotification([
          "receiver" => $m->uid,
          "text"     => "Your account information was updated!",
          "href"     => "{$this->rhyno_url}/account"
        ]) : null ;

        ($this->member_info_email) ? $this->NewEmailNotification([
          "receiver" => $m->uid,
          "title"    => "Your account information was updated!",
          "text"     => "You are receiving this e-mail because your account information was updated by a admin!",
          "href"     => "{$this->rhyno_url}/account",
        ]) : null ;

      $this->flags['toast']     = "success";
      $this->flags['title']     = "Member information successfully updated!";
      $this->flags['redirect']  = "{$this->rhyno_url}/team";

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

  public function DeleteAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $mid = $this->dispatcher->getParam('member','int');

      # REMOVE FROM Team & Users
      $t = Team::findFirst($mid); $t->delete();
      # REMOVE FROM Users
      $u = Users::findFirst($t->uid); $u->delete();
      # REMOVE FROM Assignments
      $a = Assignments::findByMember($mid); $a->delete();
      # REMOVE FROM DepartmentMembers
      $d = DepartmentMembers::findByMember($mid); $d->delete();

      # remove image from server
      unlink("assets/manager/images/avatar/{$t->image}");

      # UPDATE Tasks
      foreach(Tasks::findByAssigned($mid) as $task)
      {
        $task->assigned = $this->request->getPost("member","int");
        $task->save();
      }

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Team member deleted!";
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

  public function ModalAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isGet()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";
    endif;

    if($this->flags['status']):

      $form = new Form();
      $inputs = [];
      $uid = $this->dispatcher->getParam("member");

      if($uid)
      {
        $member = Users::query()
        ->columns([
          'Manager\Models\Users.email',
          'Manager\Models\Users.username',
          'Manager\Models\Team._',
          'Manager\Models\Team.name',
          'Manager\Models\Team.phone'
        ])
        ->innerJoin('Manager\Models\Team', 'Manager\Models\Team.uid = Manager\Models\Users._')
        ->where("Manager\Models\Team._ = :user:")
        ->bind([
          "user"  => $uid
        ])
        ->execute();
      }

      if($this->dispatcher->getParam("method") == "remove"):
        $element['member'] = new Select( "member" , Team::find([" uid != '{$uid}' "]) ,[
          'using' =>  ['_','name'],
        ]);
      else:

      # CREATING ELEMENTS
      $element['name'] = new Text( "name" ,[
        'class'         => "validate",
        'label'         => "Full Name",
      ]);

      $element['email'] = new Text( "email" ,[
        'class'         => "validate",
        'label'         => "E-Mail",
      ]);

      $element['phone'] = new Text( "phone" ,[
        'class'         => "validate",
        'label'         => "Phone Number",
      ]);

      $element['username'] = new Text( "username" ,[
        'class'         => "validate",
        'label'         => "Username",
        'data-validate' => true,
      ]);

      $element['password'] = new Password( "password" ,[
        'class'         => "validate",
        'label'         => "Password",
      ]);

      $element['image'] = new File( "image" ,[
        'class' => "validate",
        'label' => "User Image",
        'file'  => true
      ]);

      endif;

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken(),
      ]);

      # IF REQUEST IS TO CREATE JUST POPULATE WITH DEFAULT ELEMENTS
      if( $this->dispatcher->getParam("method") == "create" ):
        $modal_form   = true;
        $modal_action = "{$this->rhyno_url}/team/new";
        $modal_header = "Create a new member!";

        $element['password']->setAttribute("data-validate",true)->setAttribute("data-empty","* Campo Obrigatório");
        foreach($element as $e)
        {
          $form->add($e);
        }

      # IF REQUEST IS TO UPDATE POPULATE WITH VALJUE TO ELEMENT
      elseif ($this->dispatcher->getParam("method") == "modify"):
        $modal_form   = true;
        $modal_action = "{$this->rhyno_url}/team/update/{$uid}";
        $modal_header = "Update member information!";

        $modal_card = [
          ["content"  => "Please note that the fields are optional for updating: <i>Password</i> , <i>User Image</i> , <i>Phone</i>"]
        ];

        ($this->configuration->team_notification->member_info_email) ? array_push($modal_card,["content" => 'E-Mail Notification is enabled , this might take a sec depending on your connection.']) : null ;

        $element['name']        ->setAttribute("active",true)->setAttribute("value",$member[0]->name);
        $element['email']       ->setAttribute("active",true)->setAttribute("value",$member[0]->email);
        $element['phone']       ->setAttribute("active",true)->setAttribute("value",$member[0]->phone);
        $element['username']    ->setAttribute("active",true)->setAttribute("value",$member[0]->username);
        foreach($element as $e)
        {
          $form->add($e);
        }

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($this->dispatcher->getParam("method") == "remove"):
        $modal_form   = true;
        $modal_action = "{$this->rhyno_url}/team/delete/{$uid}";
        $modal_header = "Remove Member!";

        $modal_card = [
          "content"  => "Please select a member to transfer all projects and tasks assignments from this member."
        ];

        foreach($element as $e)
        {
          $form->add($e);
        }

      # IF REQUEST IS TO VIEW POPULATE WITH VALJUE TO ELEMENT
      elseif ($this->dispatcher->getParam("method") == "view"):
        $modal_header = "Member Information!";
        $modal_info = [
          "titles" => [
            ["title" => "Full Name"],
            ["title" => "E-Mail"],
            ["title" => "Phone"],
            ["title" => "Username"],
          ],
          "contents"  => [
            ["content" => $member[0]->name],
            ["content" => $member[0]->email],
            ["content" => $member[0]->phone],
            ["content" => $member[0]->username],
          ]
        ];

      endif;

      # POPULATE ARRAY WITH TITLE AND INPUTS FOR RENDERING
      foreach($form as $f)
      {
        array_push($inputs,[ "label" => $f->getAttribute("label") , "input" => $f->render($f->getName()) , "file" => $f->getAttribute("file") , "active" => $f->getAttribute("active") ]);
      }

      # RENDER
      $body = (new Mustache)->render(file_get_contents(__DIR__."/../../../templates/modal.tpl"),[
        "form"    => $modal_form,
        "header"  => $modal_header,
        "action"  => $modal_action,
        "card"    => $modal_card,
        "info"    => $modal_info,
        "bottom"  => $modal_bottom,
        "inputs"  => $inputs
      ]);

    endif;

    return $this->response->setJsonContent([
      "status"    =>  $this->flags['status'],
      "data"      =>  $body
    ]);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }

  private function ResizeImage($img, $param)
  {
    $image = ImageHandler::open($img)
            ->zoomCrop($param[0], $param[1], "0xffffff", "center", "center")
            ->save($img);
  }
}
