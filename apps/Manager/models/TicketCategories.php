<?php

namespace Manager\Models;

class TicketCategories extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("ticket_categories");
    }

}
