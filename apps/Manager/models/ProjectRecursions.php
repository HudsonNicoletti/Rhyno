<?php

namespace Manager\Models;

class ProjectRecursions extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("project_recursions");
    }

}
