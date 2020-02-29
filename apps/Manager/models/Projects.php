<?php

namespace Manager\Models;

class Projects extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("projects");
    }

}
