<?php

namespace Manager\Models;

class ProjectTypes extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("project_types");
    }

}
