<?php

namespace Manager\Models;

class ClientContacts extends \Phalcon\Mvc\Model
{
  public function initialize()
  {
      $this->setSource('cleant_contacts');
  }

}
