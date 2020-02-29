<?php

namespace Manager\Models;

class RequestCodes extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("request_codes");
    }

}
