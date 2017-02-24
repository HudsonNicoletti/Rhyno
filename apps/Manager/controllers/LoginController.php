<?php

namespace Manager\Controllers;

use Manager\Controllers\RhynoException;

use Manager\Models\Users        as Users,
    Manager\Models\Team         as Team,
    Manager\Models\Clients      as Clients,
    Manager\Models\RequestCodes as RequestCodes;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Hidden;

class LoginController extends ControllerBase
{
    public function IndexAction()
    {
      $this->assets->addCss("assets/manager/css/login.css");

      $form = new Form();

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken()
      ]);


      $element['username'] = new Text( "username" ,[
        'required'     => true,
      ]);

      $element['password'] = new Password( "password" ,[
        'required'     => true,
      ]);

      foreach ($element as $e)
      {
        $form->add($e);
      }

      $title    = explode(" ",$this->configuration->app->title);
      $title_2 = "";
      foreach($title as $i => $t)
      {
        if($i != 0)
        {
          $title_2 .= $t." ";
        }
      }

      $this->view->form    = $form;
      $this->view->installer    = $this->configuration->debug->installer;
      $this->view->title   = (object)["first"=>$title[0],"all"=>$title_2];
    }

    public function ResetAction()
    {
      $this->assets->addCss("assets/manager/css/login.css");

      $form = new Form();

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken()
      ]);

      $element['username'] = new Text( "username" ,[
        'required'     => true,
      ]);

      foreach ($element as $e)
      {
        $form->add($e);
      }

      $this->view->form = $form;
    }

    public function ConfirmationAction()
    {
      $this->assets->addCss("assets/manager/css/login.css");
      $hash = $this->dispatcher->getParam("hash");

      if(!$hash):
        $this->response->redirect("{$this->rhyno_url}/login",true);

      elseif(!RequestCodes::findFirstByHash($hash)):
        $this->response->redirect("{$this->rhyno_url}/login",true);
      endif;

      $form = new Form();

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken()
      ]);

      $element['code'] = new Password( "code" ,[
        'required'     => true,
      ]);

      $element['password'] = new Password( "password" ,[
        'required'     => true,
      ]);

      foreach ($element as $e)
      {
        $form->add($e);
      }

      $this->view->form = $form;
      $this->view->hash = $hash;
    }

}
