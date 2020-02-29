<?php

namespace Manager\Models;

class PayPalPayments extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("paypal_payments");
    }

}
