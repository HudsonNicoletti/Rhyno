<?php

namespace Manager\Models;

class Currencies extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("currencies");
    }

}
