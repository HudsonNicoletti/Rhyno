<?php

namespace Manager\Controllers;

use Manager\Models\Team               as Team,
    Manager\Models\Tasks              as Tasks,
    Manager\Models\Tickets            as Tickets,
    Manager\Models\Projects           as Projects,
    Manager\Models\TaskCollaborators  as TaskCollaborators;

class IndexController extends ControllerBase
{
  public function IndexAction()
  {
    switch($this->rhyno_user->permission)
    {
      case $this->permissions->admin:
        $this->view->pick("index/admin/index");
      break;
      case $this->permissions->team:
        $this->view->pick("index/team/index");
        $this->view->crud = $this->configuration->team_crud;
      break;
      case $this->permissions->client:
        $this->view->pick("index/client/index");
        $this->view->crud = $this->configuration->client_crud;
      break;
    }
    $this->assets->addCss("assets/manager/css/pages/dashboard.css");

      $member = Team::findFirstByUid($this->rhyno_user->_);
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

      $k = ["open"=>0,"pending"=>0,"closed"=>0,"total"=>0];
      foreach (Tickets::find() as $ticket) {
        $k['total'] = $k['total'] + 1;
        switch ($ticket->status){
          case 1 : $k['open']    = $k['open'] + 1 ; break;
          case 2 : $k['open']    = $k['open'] + 1 ; break;
          case 3 : $k['pending'] = $k['pending'] + 1 ; break;
          case 4 : $k['closed']  = $k['closed'] + 1 ; break;
        }
      }

      $this->view->project = [ "pending" => $p['pending'],"completed" => $p['completed'],"canceled" => $p['canceled'],"total" => $p['total'] ];
      $this->view->tasks   = [ "pending" => $t['pending'],"completed" => $t['completed'],"canceled" => $t['canceled'],"total" => $t['total'], 'collaborating' => TaskCollaborators::findByMember($member->_)->count() ];
      $this->view->tickets = [ "open"    => $k['open'],"pending" => $k['pending'],"closed" => $k['closed'],"total" => $k['total'] ];

  }
}
