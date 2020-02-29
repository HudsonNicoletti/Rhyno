<?php

namespace Manager\Models;

class TaskResponses extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("task_responses");
    }

}
