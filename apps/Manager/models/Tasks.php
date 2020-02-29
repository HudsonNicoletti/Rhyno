<?php

namespace Manager\Models;

class Tasks extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("tasks");
    }

}
