<?php

namespace Manager\Models;

class Assignments extends \Phalcon\Mvc\Model
{
  public function initialize()
  {
      $this->setSource('assignments');
  }

}
