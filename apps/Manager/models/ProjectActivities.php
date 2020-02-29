<?php

namespace Manager\Models;

class ProjectActivities extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("project_activities");
    }

}
