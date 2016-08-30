<?php

namespace Manager\Controllers;

use Manager\Models\Logs as Logs,
    Manager\Models\Tasks as Tasks,
    Manager\Models\Projects as Projects;

class IndexController extends ControllerBase
{
  public function IndexAction()
  {
    $this->assets->addCss("assets/manager/css/pages/dashboard.css");
    // create a redirect for clients

    $projects = Projects::find();
    $p = ["open"=>0,"completed"=>0];
    foreach ($projects as $project) {
      switch ($project->status) {
        case 1 : $p['open']       = $p['open'] + 1 ; break;
        case 2 : $p['completed']  = $p['completed'] + 1 ; break;
      }
    }

    $this->view->logs     = $logs;
    $this->view->project  = [ "open" => $p['open'],"completed" => $p['completed'],"total" => $projects->count() ];

  }
}
