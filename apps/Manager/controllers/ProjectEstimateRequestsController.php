<?php

namespace Manager\Controllers;

use Manager\Models\Projects          as Projects,
    Manager\Models\EstimateRequests  as EstimateRequests,
    Manager\Models\ProjectActivities as ProjectActivities;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class ProjectEstimateRequestsController extends ControllerBase
{
  private $uniqueP;
  private $uniqueE;
  private $uniqueR;
  private $project;
  private $estimate;
  private $rmethod;
  private $request;

  public function onConstruct()
  {
    # set all variables before layout
    $this->uniqueP = $this->dispatcher->getParam("project","string");
    $this->uniqueE = $this->dispatcher->getParam("estimate","string");
    $this->uniqueR = $this->dispatcher->getParam("request","string");
    $this->rmethod = $this->dispatcher->getParam("method","string");

    $this->project  = Projects::findFirstByUnique($this->uniqueP);
    $this->estimate = ProjectEstimates::findFirstByUnique($this->uniqueE);
    $this->request  = EstimateRequests::findFirstByUnique($this->uniqueR);
  }

  public function IndexAction()
  {
    switch($this->rhyno_user->permission)
    {
      case $this->permissions->admin:
        $this->view->pick("projects/admin/requests");
      break;
      case $this->permissions->team:
        if($this->configuration->team_crud->projectrequests_page)
        {
          $this->view->pick("projects/team/requests");
          $this->view->crud = $this->configuration->team_crud;
        }
        else
        {
          $this->permissionHandler("admin");
        }
      break;
      case $this->permissions->client:
        if($this->configuration->client_crud->projectrequests_page)
        {
          $this->view->pick("projects/client/requests");
          $this->view->crud = $this->configuration->client_crud;
        }
        else
        {
          $this->permissionHandler("team");
        }
      break;
    }

    $requests = EstimateRequests::find([
      "project" => $this->project->_,
      "order"   => "status ASC , date ASC"
    ]);

    $this->view->requests = $requests;
    $this->view->project = $this->project;
    $this->view->pick("projects/requests");
  }

  public function ModalAction()
  {
    $this->response->setContentType("application/json");

    $uniqueP = $this->dispatcher->getParam("project","string");
    $uniqueF = $this->dispatcher->getParam("file","string");
    $method  = $this->dispatcher->getParam("method","string");

    if(!$this->request->isGet()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";
    endif;

    if($this->flags['status']):

      $form = new Form();
      $inputs = [];

      if($uniqueF)
      {
        $file = ProjectFiles::findFirstByUnique($uniqueF);
      }

      if($method == "remove"):

      else:
        # CREATING ELEMENTS
        $element['title'] = new Text( "title" ,[
          'label' => "File Title",
        ]);
        $element['file'] = new File( "file" ,[
          'label' => "Select File",
          'file'  => true
        ]);
      endif;

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken(),
      ]);

      # IF REQUEST IS TO CREATE JUST POPULATE WITH DEFAULT ELEMENTS
      if( $method == "create" ):
        $modal_form   = true;
        $modal_action = "/project/{$uniqueP}/files/new";
        $modal_header = "Upload project files!";

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "remove"):
        $modal_form   = true;
        $modal_action = "/project/{$uniqueP}/files/delete/{$uniqueF}";
        $modal_header = "Remove Project files!";

        $modal_card = [
          "content"  => "Are you sure? The selected file will me permanently removed from the server."
        ];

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
