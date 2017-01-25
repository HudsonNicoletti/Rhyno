<?php

namespace Api\Models;

class InvoicePayments extends \Phalcon\Mvc\Model
{

    public function getSource()
    {
        return "invoice_payments";
    }

}
