<?php

namespace Manager\Controllers;

use Manager\Models\Users              as Users,
    Manager\Models\Projects           as Projects,
    Manager\Models\ProjectActivities  as ProjectActivities,
    Manager\Models\ProjectEstimates   as ProjectEstimates,
    Manager\Models\EstimateItems      as EstimateItems,
    Manager\Models\EstimateRequests   as EstimateRequests;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Check,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class ProjectEstimatesController extends ControllerBase
{
  public function IndexAction()
  {
    $unique  = $this->dispatcher->getParam("project","string");
    $user    = Users::findFirst($this->session->get($this->rhyno_token));
    $project = Projects::findFirstByUnique($unique);

    if($user->permission >= $this->permissions->team):

      $estimates = ProjectEstimates::query()
      ->columns([
        "Manager\Models\ProjectEstimates._",
        "Manager\Models\ProjectEstimates.title",
        "Manager\Models\ProjectEstimates.unique",
        "Manager\Models\ProjectEstimates.status",
        "Manager\Models\ProjectEstimates.issue",
        "Manager\Models\ProjectEstimates.due",
        "Manager\Models\ProjectEstimates.recurring",
        "(SELECT SUM(Manager\Models\EstimateItems.amount) FROM Manager\Models\EstimateItems WHERE Manager\Models\EstimateItems.estimate = Manager\Models\ProjectEstimates._) as items",
        "(SELECT SUM(Manager\Models\EstimateItems.price * Manager\Models\EstimateItems.amount) FROM Manager\Models\EstimateItems WHERE Manager\Models\EstimateItems.estimate = Manager\Models\ProjectEstimates._) as value",
      ])
      ->where("Manager\Models\ProjectEstimates.project = :project:")
      ->bind([
        "project" => $project->_
      ])
      ->orderBy("Manager\Models\ProjectEstimates.due ASC")
      ->execute();
      $this->view->pick("projects/estimates");
    elseif($user->permission <= $this->permissions->client):

      $estimates = ProjectEstimates::query()
      ->columns([
        "Manager\Models\ProjectEstimates._",
        "Manager\Models\ProjectEstimates.title",
        "Manager\Models\ProjectEstimates.unique",
        "Manager\Models\ProjectEstimates.status",
        "Manager\Models\ProjectEstimates.issue",
        "Manager\Models\ProjectEstimates.due",
        "Manager\Models\ProjectEstimates.recurring",
        "(SELECT SUM(Manager\Models\EstimateItems.amount) FROM Manager\Models\EstimateItems WHERE Manager\Models\EstimateItems.estimate = Manager\Models\ProjectEstimates._) as items",
        "(SELECT SUM(Manager\Models\EstimateItems.price * Manager\Models\EstimateItems.amount) FROM Manager\Models\EstimateItems WHERE Manager\Models\EstimateItems.estimate = Manager\Models\ProjectEstimates._) as value",
      ])
      ->where("Manager\Models\ProjectEstimates.project = :project: AND Manager\Models\ProjectEstimates.status != :pending:")
      ->bind([
        "project" => $project->_,
        "pending" => 1
      ])
      ->orderBy("Manager\Models\ProjectEstimates.due ASC")
      ->execute();
      $this->view->pick("projects/client/estimates");
    endif;

    $this->view->project   = $project;
    $this->view->estimates = $estimates;
  }

  public function OverviewAction()
  {
    $form     = new Form;
    $user     = Users::findFirst($this->session->get($this->rhyno_token));
    $unique   = $this->dispatcher->getParam("estimate","string");

    $estimate = ProjectEstimates::query()
    ->columns([
      "Manager\Models\ProjectEstimates._",
      "Manager\Models\ProjectEstimates.title",
      "Manager\Models\ProjectEstimates.unique",
      "Manager\Models\ProjectEstimates.status",
      "Manager\Models\ProjectEstimates.issue",
      "Manager\Models\ProjectEstimates.due",
      "Manager\Models\ProjectEstimates.recurring",
      "(SELECT SUM(Manager\Models\EstimateItems.price * Manager\Models\EstimateItems.amount) FROM Manager\Models\EstimateItems WHERE Manager\Models\EstimateItems.estimate = Manager\Models\ProjectEstimates._) as total",
    ])
    ->where("Manager\Models\ProjectEstimates.unique = :estimate:")
    ->bind([
      "estimate" => $unique
    ])
    ->execute();

    $project  = Projects::findFirst($estimate[0]->project);
    $items    = EstimateItems::findByEstimate($estimate[0]->_);

    $form->add(new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken(),
    ]));

    if($user->permission >= $this->permissions->team):
      $this->view->pick("projects/estimate-overview");
    elseif($user->permission <= $this->permissions->client):
      $this->view->pick("projects/client/estimate-overview");
    endif;

    $this->view->project  = $project;
    $this->view->estimate = $estimate[0];
    $this->view->items    = $items;
    $this->view->form     = $form;
  }

  public function NewAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif((new \DateTime($this->request->getPost("issue","string"))) > (new \DateTime($this->request->getPost("due","string")))):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah! Issue date can't be after the due date!";

    elseif(!$this->dispatcher->getParam("project","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No project was assigned.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $unique  = $this->dispatcher->getParam("project","string");
      $project = Projects::findFirstByUnique($unique);
      $user    = $this->session->get($this->rhyno_token);
      $title   = $this->request->getPost("title","string");

      $est = new ProjectEstimates;
        $est->unique  = $this->uniqueCode("EST");
        $est->project = $project->_;
        $est->status  = 1;
        $est->title   = $title;
        $est->issue   = (new \DateTime($this->request->getPost("issue","string")))->format("Y-m-d H:i:s");
        $est->due     = (new \DateTime($this->request->getPost("due","string")))->format("Y-m-d H:i:s");
        $est->recurring = ($this->request->getPost("recurring") == true ? 1 : 0);
      $est->save();

      $act = new ProjectActivities;
        $act->project = $project->_;
        $act->text    = "Created a new estimate, '{$title}' to the project.";
        $act->user    = $user;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project estimate successfully created!";
      $this->flags['redirect']   = "/project/estimates/{$unique}";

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

  public function UpdateAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif((new \DateTime($this->request->getPost("issue","string"))) > (new \DateTime($this->request->getPost("due","string")))):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah! Issue date can't be after the due date!";

    elseif(!$this->dispatcher->getParam("estimate","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No estimate was assigned.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $unique = $this->dispatcher->getParam("estimate","string");

      $est = ProjectEstimates::findFirstByUnique($unique);
        $est->status  = 1;
        $est->title   = $this->request->getPost("title","string");
        $est->issue   = (new \DateTime($this->request->getPost("issue","string")))->format("Y-m-d H:i:s");
        $est->due     = (new \DateTime($this->request->getPost("due","string")))->format("Y-m-d H:i:s");
        $est->recurring = ($this->request->getPost("recurring") == true ? 1 : 0);
      $est->save();

      $project = Projects::findFirst($est->project);

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project estimate successfully updated!";
      $this->flags['redirect']   = "/project/estimates/{$project->unique}";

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

  public function DeleteAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->dispatcher->getParam("estimate","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No Estimate Assigned";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $unique   = $this->dispatcher->getParam("estimate","string");
      $estimate = ProjectEstimates::findFirstByUnique($unique);
      $project  = Projects::findFirst($estimate->project);
      $estimate->delete();
      # DELETE INVOICE ITEMS
      EstimateItems::findByEstimate($estimate->_)->delete();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project estimate successfully removed!";
      $this->flags['redirect']   = "/project/estimates/{$project->unique}";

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

  public function SendAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->dispatcher->getParam("estimate","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No estimate was assigned.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $unique   = $this->dispatcher->getParam("estimate","string");
      $estimate = ProjectEstimates::findFirstByUnique($unique);
      $project  = Projects::findFirst($estimate->project);
      $user     = $this->session->get($this->rhyno_token);

      $estimate->status  = 2;
      $estimate->save();

      $act = new ProjectActivities;
        $act->project = $project->_;
        $act->text    = "Estimate '#{$estimate->unique}' sent to client.";
        $act->user    = $user;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project estimate successfully sent to client!";
      $this->flags['redirect']   = "/project/estimates/{$project->unique}";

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

      $form     = new Form;
      $inputs   = [];
      $uniqueP  = $this->dispatcher->getParam("project","string");
      $uniqueE  = $this->dispatcher->getParam("estimate","string");
      $method   = $this->dispatcher->getParam("method","string");

      if($uniqueE)
      {
        $estimate = ProjectEstimates::findFirstByUnique($uniqueE);
      }

      if($method == "remove"):

      else:
        # CREATING ELEMENTS
        $element['title'] = new Text( "title" ,[
          'label' => "Estimate Title",
        ]);
        $element['issue'] = new Text( "issue" ,[
          'label' => "Issue Date",
          'class' => "datepicker",
        ]);
        $element['due'] = new Text( "due" ,[
          'label' => "Due Date",
          'class' => "datepicker",
        ]);
        $element['recurring'] = new Check( "recurring" ,[
          'label'  => "Recurrent Invoice?",
          'switch' => true,
        ]);
      endif;

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken(),
      ]);

      # IF REQUEST IS TO CREATE JUST POPULATE WITH DEFAULT ELEMENTS
      if( $method == "create" ):
        $modal_form   = true;
        $modal_action = "/project/estimates/new/{$uniqueP}";
        $modal_header = "Create a Estimate!";

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "modify"):
        $modal_form   = true;
        $modal_action = "/project/estimates/update/{$uniqueE}";
        $modal_header = "Update Project estimate!";

        $element['title']->setAttribute("active",true)->setAttribute("value",$estimate->title);
        $element['issue']->setAttribute("active",true)->setAttribute("value",(new \DateTime($estimate->issue))->format($this->rhyno_date));
        $element['due']  ->setAttribute("active",true)->setAttribute("value",(new \DateTime($estimate->due))->format($this->rhyno_date));
        ($estimate->recurring == 0) ?: $element['recurring']->setAttribute("checked",true);

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "remove"):
        $modal_form   = true;
        $modal_action = "/project/estimates/delete/{$est}";
        $modal_header = "Remove Project invoice!";

        $modal_card = [
          "content"  => "Are you sure? The selected estimate will me permanently removed from the server along with it's items."
        ];

      endif;

      foreach($element as $e)
      {
        $form->add($e);
      }
      # POPULATE ARRAY WITH TITLE AND INPUTS FOR RENDERING
      foreach($form as $f)
      {
        array_push($inputs,[
          "label"  => $f->getAttribute("label"),
          "input"  => $f->render($f->getName()),
          "file"   => $f->getAttribute("file"),
          "active" => $f->getAttribute("active"),
          "switch" => $f->getAttribute("switch"),
          "cl"     => $f->getAttribute("cl")
        ]);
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
