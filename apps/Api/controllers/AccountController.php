<?php

namespace Api\Controllers;

use Phalcon\Mvc\Controller,
    Api\Misc\ApiExceptions  as ApiException;

use Api\Models\Users       as Users,
    Api\Models\Clients     as Clients,
    Api\Models\Currencies  as Currencies,
    Api\Models\Team        as Team;

class AccountController extends ControllerBase
{
  public function UpdateAction()
  {
    $this->response->setContentType("application/json");

    $username = preg_replace('/\s+/', '', $this->request->getPost("username","string"));
    $password = preg_replace('/\s+/', '', $this->request->getPost("password","string"));
    $email    = preg_replace('/\s+/', '', $this->request->getPost("email","email"));

    try
    {
      if(!$this->request->isPost()):
        return ApiException::InvalidRequestMethod();

      elseif(!$email):
        return ApiException::EmptyInput("E-Mail");

      elseif(!$this->isEmail($email)):
        return ApiException::InvalidEmailAddress();

      elseif($email != $this->rhyno_user->email && Users::findFirstByEmail($email)):
        return ApiException::RegisteredEmailAddress();

      elseif($username != $this->rhyno_user->username && Users::findFirstByUsername($username)):
        return ApiException::RegisteredUsername();

      elseif(!$this->security->checkToken()):
        return ApiException::InvalidCsrfToken();
      endif;

      # handle image change
      if($this->request->hasFiles()):
        @unlink("assets/manager/images/avatar/{$this->rhyno_user_info->image}");
        foreach($this->request->getUploadedFiles() as $file):
          if($file->getError() != 0):
            $this->flags['data']['redirect'] = (object)["location"=>"{$this->rhyno_url}/account","time"=>2500];
            return ApiException::UploadError($file->getError());
          endif;
          $filename = substr(sha1(uniqid()), 0, 12).'.'.$file->getExtension();
          $file->moveTo("assets/manager/images/avatar/{$filename}");
          $this->ResizeImage("assets/manager/images/avatar/{$filename}");
        endforeach;
      endif;

      # update user info
      $this->rhyno_user->username   = $username;
      $this->rhyno_user->password   = ($password != null ) ? password_hash($password, PASSWORD_BCRYPT ) : $this->rhyno_user->password;
      $this->rhyno_user->email      = $email;
      if(!$this->rhyno_user->save()) { return ApiException::DBError(); }

      # update team|client info
      $this->rhyno_user_info->name      = $this->request->getPost("name","string");
      $this->rhyno_user_info->phone     = $this->request->getPost("phone","string");
      $this->rhyno_user_info->domain    = $this->request->getPost("domain","string");
      $this->rhyno_user_info->address   = $this->request->getPost("address","string");
      $this->rhyno_user_info->zip       = $this->request->getPost("zip","string");
      $this->rhyno_user_info->country   = $this->request->getPost("country","string");
      $this->rhyno_user_info->city      = $this->request->getPost("city","string");
      $this->rhyno_user_info->state     = $this->request->getPost("state","string");
      $this->rhyno_user_info->vat       = $this->request->getPost("vat","string");
      $this->rhyno_user_info->currency  = $this->request->getPost("currency","int");
      $this->rhyno_user_info->company   = $this->request->getPost("company","string");
      $this->rhyno_user_info->role      = $this->request->getPost("role","string");
      $this->rhyno_user_info->image     = ($filename ?: $this->rhyno_user_info->image);
      if(!$this->rhyno_user_info->save()) { return ApiException::DBError(); }

      $this->flags['data'] = [
        "status"  => true,
        "label"   => "success",
        "message" => "Account information successfully updated!",
        "redirect"=> (object)["location"=>"{$this->rhyno_url}/account","time"=>2500]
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
