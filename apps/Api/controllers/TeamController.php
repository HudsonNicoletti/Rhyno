<?php

namespace Api\Controllers;

use Phalcon\Mvc\Controller,
    Api\Misc\ApiExceptions  as ApiException,
    Mustache_Engine         as Mustache;

use Api\Models\Team         as Team,
    Api\Models\Users        as Users,
    Api\Models\Tasks        as Tasks,
    Api\Models\Assignments  as Assignments,
    Api\Models\Departments  as Departments,
    Api\Models\DepartmentMembers  as DepartmentMembers;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class TeamController extends ControllerBase
{
  public function NewMemberAction()
  {
    $this->response->setContentType("application/json");

    $username = preg_replace('/\s+/', '', $this->request->getPost("username","string"));
    $password = preg_replace('/\s+/', '', $this->request->getPost("password","string"));
    $email    = preg_replace('/\s+/', '', $this->request->getPost("email","email"));

    try
    {
      if(!$this->request->isPost()):
        return ApiException::InvalidRequestMethod();

      elseif(!$username || !$password):
        return ApiException::EmptyInput(["Username","Password"]);

      elseif(!$email):
        return ApiException::EmptyInput("E-Mail");

      elseif(!$this->isEmail($email)):
        return ApiException::InvalidEmailAddress();

      elseif(Users::findFirstByEmail($email)):
        return ApiException::RegisteredEmailAddress();

      elseif(Users::findFirstByUsername($username)):
        return ApiException::RegisteredUsername();

      elseif(!$this->security->checkToken()):
        return ApiException::InvalidCsrfToken();
      endif;

      # handle image change
      if($this->request->hasFiles()):
        foreach($this->request->getUploadedFiles() as $file):
          if($file->getError() != 0):
            $this->flags['data']['redirect'] = (object)["location"=>"{$this->rhyno_url}/team","time"=>2500];
            return ApiException::UploadError($file->getError());
          endif;
          $filename = substr(sha1(uniqid()), 0, 12).'.'.$file->getExtension();
          $file->moveTo("assets/manager/images/avatar/{$filename}");
          $this->ResizeImage("assets/manager/images/avatar/{$filename}");
        endforeach;
      endif;

      $user = new Users;
        $user->username   = $username;
        $user->password   = password_hash($password, PASSWORD_BCRYPT );
        $user->email      = $email;
        $user->permission = $this->permissions->team;

      if(!$user->save()){ return ApiException::CouldNotSave(); }

      $member = new Team;
        $member->uid    = $user->_;
        $member->name   = $this->request->getPost("name","string");
        $member->phone  = $this->request->getPost("phone","string");
        $member->image  = ($filename ?: null);
        if(!$member->save()){ return ApiException::CouldNotSave(); }

      $this->flags['data'] = [
        "status"  => true,
        "label"   => "success",
        "message" => "Member successfully created!",
        "redirect"=> (object)["location"=>"{$this->rhyno_url}/team","time"=>2500]
      ];
    }
    catch (\Exception $e)
    {
      $this->flags['data'] = [
        "status"  => false,
        "label"   => "error",
        "message" => $e->getMessage(),
        "redirect" => false
      ];
    }

    return $this->response->setJsonContent($this->flags);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }
}
