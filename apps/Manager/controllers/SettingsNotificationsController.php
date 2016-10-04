<?php

namespace Manager\Controllers;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Hidden;

class SettingsNotificationsController extends ControllerBase
{
  public function IndexAction()
  {
    $this->view->pick("settings/notifications");
  }
}
