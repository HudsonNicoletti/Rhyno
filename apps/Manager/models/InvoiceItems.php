<?php

namespace Manager\Models;

class InvoiceItems extends \Phalcon\Mvc\Model
{

    public function getSource()
    {
        return "invoice_items";
    }

}
