<?php

namespace Manager\Controllers;

use Manager\Models\Team as Team,
    Manager\Models\Tasks as Tasks,
    Manager\Models\TaskCollaborators as TaskCollaborators,
    Manager\Models\Projects as Projects;

class IndexController extends ControllerBase
{
  public function IndexAction()
  {
    $this->assets->addCss("assets/manager/css/pages/dashboard.css");
    $user = $this->session->get($this->rhyno_token);
    $member = Team::findFirstByUid($user);
    // create a redirect for clients

    $p = ["pending"=>0,"completed"=>0,"canceled"=>0,"total"=>0];
    foreach (Projects::find() as $project) {
      $p['total'] = $p['total'] + 1;
      switch ($project->status){
        case 1 : $p['pending']    = $p['pending'] + 1 ; break;
        case 2 : $p['completed']  = $p['completed'] + 1 ; break;
        case 3 : $p['canceled']   = $p['canceled'] + 1 ; break;
      }
    }

    $t = ["pending"=>0,"completed"=>0,"canceled"=>0,"total"=>0];
    foreach (Tasks::find() as $task) {
      $t['total'] = $t['total'] + 1;
      switch ($task->status){
        case 1 : $t['pending']    = $t['pending'] + 1 ; break;
        case 2 : $t['completed']  = $t['completed'] + 1 ; break;
        case 3 : $t['canceled']   = $t['canceled'] + 1 ; break;
      }
    }

    $this->view->project = [ "pending" => $p['pending'],"completed" => $p['completed'],"canceled" => $p['canceled'],"total" => $p['total'] ];
    $this->view->tasks   = [ "pending" => $p['pending'],"completed" => $p['completed'],"canceled" => $p['canceled'],"total" => $p['total'], 'collaborating' => TaskCollaborators::findByMember($member->_)->count() ];

  }
}
