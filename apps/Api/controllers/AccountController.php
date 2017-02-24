<?php

namespace Api\Controllers;

use Phalcon\Mvc\Controller;

use Api\Misc\ApiExceptions  as ApiException,
    Api\Misc\ApiFunctions   as ApiFunctions;

use Api\Models\Users       as Users,
    Api\Models\Clients     as Clients,
    Api\Models\Currencies  as Currencies,
    Api\Models\Team        as Team;

class AccountController extends ControllerBase
{
  public function UpdateAction()
  {
    $this->response->setContentType("application/json");

    $ApiFunctions = new ApiFunctions;

    $inputs = $ApiFunctions->StripSpaces([
      "username" => $this->request->getPost("username","string"),
      "password" => $this->request->getPost("password","string"),
      "email"    => $this->request->getPost("email","email"),
    ]);

    try
    {
      if(!$this->request->isPost()):
        return ApiException::InvalidRequestMethod();

      elseif(!$inputs->email):
        return ApiException::EmptyInput([
          (!$inputs->email ? $this->rhyno_translate->global->labels->email : null )
        ]);

      elseif(!$ApiFunctions->isEmail($email)):
        return ApiException::InvalidEmailAddress();

      elseif($inputs->email != $this->rhyno_user->email && Users::findFirstByEmail($inputs->email)):
        return ApiException::RegisteredEmailAddress();

      elseif($inputs->username != $this->rhyno_user->username && Users::findFirstByUsername($inputs->username)):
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
          $ApiFunctions->ResizeImage("assets/manager/images/avatar/{$filename}");
        endforeach;
      endif;

      # update user info
      $this->rhyno_user->username   = $inputs->username;
      $this->rhyno_user->password   = ($inputs->password != null ) ? password_hash($inputs->password, PASSWORD_BCRYPT ) : $this->rhyno_user->password;
      $this->rhyno_user->email      = $inputs->email;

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
      $this->rhyno_user_info->image     = $filename ?? $this->rhyno_user_info->image;

      if(!$this->rhyno_user->save()):
        return ApiException::CouldNotSave();
      elseif(!$this->rhyno_user_info->save()):
        return ApiException::CouldNotSave();
      endif;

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
