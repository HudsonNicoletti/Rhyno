<?php

namespace Manager\Models;

class Team extends \Phalcon\Mvc\Model
{
  public function initialize()
  {
      $this->setSource('team');
  }
}
