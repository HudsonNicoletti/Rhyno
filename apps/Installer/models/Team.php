<?php

namespace Installer\Models;

class Team extends \Phalcon\Mvc\Model
{
  public function initialize()
  {
      $this->setSource('team');
  }
}
