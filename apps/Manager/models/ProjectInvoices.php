<?php

namespace Manager\Models;

class ProjectInvoices extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("project_invoices");
    }

}
