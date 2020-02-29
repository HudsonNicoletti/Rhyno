<?php

namespace Manager\Models;

class Departments extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("departments");
    }

}
