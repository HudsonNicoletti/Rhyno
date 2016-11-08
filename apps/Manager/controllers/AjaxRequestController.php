<?php

namespace Manager\Controllers;

use Manager\Models\Users as Users;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Hidden;

class AjaxRequestController extends ControllerBase
{
  public function CurrencyRatesAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isGet() || !$this->request->isAjax()):
      $this->flags['status'] = false;
      return $this->response->redirect("/error/notfound ");
    endif;

    if($this->flags['status']):
      return $this->response->setJsonContent($this->CurrencyRateCheck());
    endif;

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }

  public function clsnnAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost() || !$this->request->isAjax()):
      $this->flags['status'] = false;
      return $this->response->redirect("/error/notfound ");
    endif;

    if($this->flags['status']):

      $this->clearNewNotifications();
      return true;
    endif;

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }
}
