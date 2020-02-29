<?php

namespace Manager\Models;

class Notifications extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("notifications");
    }

}
