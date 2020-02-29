<?php

namespace Manager\Models;

class Logs extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("logs");
    }

}
