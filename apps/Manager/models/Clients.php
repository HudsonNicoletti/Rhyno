<?php

namespace Manager\Models;

class Clients extends \Phalcon\Mvc\Model
{
  public function initialize()
  {
      $this->setSource('clients');
  }
}
