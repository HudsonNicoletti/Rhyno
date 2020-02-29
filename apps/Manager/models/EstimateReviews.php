<?php

namespace Manager\Models;

class EstimateReviews extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("estimate_reviews");
    }

}
