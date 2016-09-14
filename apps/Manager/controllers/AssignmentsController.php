<?php

namespace Manager\Controllers;

use Manager\Models\Logs         as Logs,
    Manager\Models\Team         as Team,
    Manager\Models\Tasks        as Tasks,
    Manager\Models\Clients      as Clients,
    Manager\Models\Departments  as Departments,
    Manager\Models\Assignments  as Assignments,
    Manager\Models\ProjectTypes as ProjectTypes,
    Manager\Models\Projects     as Projects;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Check,
    Phalcon\Forms\Element\Hidden;

class AssignmentsController extends ControllerBase
{

  public function AssignAction()
  {
    $this->response->setContentType("application/json");

    $uniqueP = $this->dispatcher->getParam("project","string");
    $project = Projects::findFirstByUnique($uniqueP);

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$uniqueP):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$project):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Unable to locate in database.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $members     = $this->request->getPost("members");
      $assignments = Assignments::findByProject($project->_);

      $assignments->delete();
      foreach ($members as $m)
      {
        $assign = new Assignments;
          $assign->project = $project->_;
          $assign->member  = $m;
        $assign->save();
      }

      $this->flags['toast']      = "success";
      $this->flags['title']      = "members successfully assigned to the project!";
      $this->flags['redirect']   = "/project/{$uniqueP}/overview";

    endif;

    return $this->response->setJsonContent([
      "toast"     =>  $this->flags['toast'],
      "title"     =>  $this->flags['title'],
      "redirect"  =>  $this->flags['redirect'],
      "time"      =>  $this->flags['time']
    ]);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }

  public function ModalAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isGet()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";
    endif;

    if($this->flags['status']):

      $form   = new Form;
      $inputs = [];
      $unique = $this->dispatcher->getParam("project","string");
      $method = $this->dispatcher->getParam("method","string");

      if($unique)
      {
        $project     = Projects::findFirstByUnique($unique);
        $assignments = Assignments::findByProject($project->_);
      }

      $element['departments'] = new Select( "departments[]" , Departments::find(["order"=>"department asc"]) ,[
        'using'     => ["_","department"],
        'label'     => "Team Departments ",
        'multiple'  => true ,
        'checkbox'  => "members[]",
        'data-ajax' => "/department/members",
      ]);

      foreach(Team::find(["order"=>"name asc"]) as $team)
      {
        $element[$team->_] = new Check( $team->_ ,[
          'name'  => "members[]",
          'id'    => explode(" ",$team->name)[0],
          'value' => $team->_,
          'label' => $team->name ,
          'cl'    => "m6 l4" # Classes
        ]);
      }

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken(),
      ]);

      # IF REQUEST IS TO CREATE JUST POPULATE WITH DEFAULT ELEMENTS
      if( $method == "assign" ):
        $modal_form   = true;
        $modal_action = "/project/{$unique}/assign";
        $modal_header = "Manage assigned members to the project!";
        $modal_card = [
          "content" => 'Hey! You can select multiple members by selecting departments or individual team members to assign to the project!'
        ];

        foreach($assignments as $d)
        {
          $element[$d->member]->setAttribute("checked",true);
        }
      endif;

      foreach($element as $e)
      {
        $form->add($e);
      }
      # POPULATE ARRAY WITH TITLE AND INPUTS FOR RENDERING
      foreach($form as $f)
      {
        array_push($inputs,[ "label" => $f->getAttribute("label") , "input" => $f->render($f->getName()) , "file" => $f->getAttribute("file") , "active" => $f->getAttribute("active") , "cl" => $f->getAttribute("cl") ]);
      }

      # RENDER
      $body = (new Mustache)->render(file_get_contents($_SERVER['DOCUMENT_ROOT']."/templates/modal.tpl"),[
        "form"    => $modal_form,
        "header"  => $modal_header,
        "action"  => $modal_action,
        "card"    => $modal_card,
        "info"    => $modal_info,
        "bottom"  => $modal_bottom,
        "inputs"  => $inputs
      ]);

    endif;

    return $this->response->setJsonContent([
      "status"    =>  $this->flags['status'],
      "data"      =>  $body
    ]);

    $this->response->send();
    $this->view->setRenderLevel(View::LEVEL_ACTION_VIEW);
  }
}
