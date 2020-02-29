<?php

namespace Manager\Models;

class StripePayments extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("stripe_payments");
    }

}
