<?php

namespace Manager\Models;

class InvoicePayments extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("invoice_payments");
    }

}
