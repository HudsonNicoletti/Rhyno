<?php

namespace Manager\Models;

class TicketResponses extends \Phalcon\Mvc\Model
{
  public function initialize()
  {
      $this->setSource('ticket_responses');
  }
}
