<?php

namespace Manager\Models;

class EstimateItems extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("estimate_items");
    }

}
