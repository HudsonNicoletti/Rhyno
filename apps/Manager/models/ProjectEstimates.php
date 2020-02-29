<?php

namespace Manager\Models;

class ProjectEstimates extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("project_estimates");
    }

}
