<?php

namespace Manager\Models;

class DepartmentMembers extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("department_members");
    }

}
