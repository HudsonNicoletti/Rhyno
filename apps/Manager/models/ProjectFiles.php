<?php

namespace Manager\Models;

class ProjectFiles extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("project_files");
    }

}
