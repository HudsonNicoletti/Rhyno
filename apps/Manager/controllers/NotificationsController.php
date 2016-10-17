<?php

namespace Manager\Controllers;

use Manager\Models\Notifications as Notifications;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Hidden;

class NotificationsController extends ControllerBase
{
  public function IndexAction()
  {
    foreach(Notifications::find(["new = '1' AND receiver = '{$this->rhyno_user->_}' "]) as $n)
    {
      $n->new = 0;
      $n->save();
    }
    $this->view->allnotifications = $this->Notifications(10);
  }
}
