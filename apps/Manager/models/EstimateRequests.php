<?php

namespace Manager\Models;

class EstimateRequests extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("estimate_requests");
    }

}
