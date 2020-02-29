<?php

namespace Manager\Models;

class TaskCollaborators extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("task_collaborators");
    }

}
