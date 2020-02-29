<?php

namespace Manager\Models;

class InvoiceItems extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("invoice_items");
    }

}
