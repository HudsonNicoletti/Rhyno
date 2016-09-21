<?php

namespace Manager\Controllers;

use Manager\Models\Users              as Users,
    Manager\Models\Projects           as Projects,
    Manager\Models\Clients            as Clients,
    Manager\Models\Currencies         as Currencies,
    Manager\Models\ProjectActivities  as ProjectActivities,
    Manager\Models\ProjectEstimates   as ProjectEstimates,
    Manager\Models\ProjectInvoices    as ProjectInvoices,
    Manager\Models\InvoiceItems       as InvoiceItems,
    Manager\Models\EstimateItems      as EstimateItems,
    Manager\Models\EstimateReviews    as EstimateReviews,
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
    $project = Projects::findFirstByUnique($unique);

    if($this->rhyno_user->permission >= $this->permissions->team):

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

    elseif($this->rhyno_user->permission <= $this->permissions->client):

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

      $c = Clients::findFirstByUid($this->rhyno_user->_);
      $y = Currencies::findFirst($c->currency);
      $v = [];

      foreach($estimates as $e)
      {
        $v[$e->_] = $this->CurrencyConverter($e->value,$y->code);
      }

      $this->view->value = $v;
      $this->view->pick("projects/client/estimates");

    endif;
    $this->view->project   = $project;
    $this->view->estimates = $estimates;
  }

  public function OverviewAction()
  {
    $form     = new Form;
    $uniqueP  = $this->dispatcher->getParam("project","string");
    $uniqueE  = $this->dispatcher->getParam("estimate","string");

    $project  = Projects::findFirstByUnique($uniqueP);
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
      "estimate" => $uniqueE
    ])
    ->execute();

    $form->add(new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken(),
    ]));

    $items = EstimateItems::findByEstimate($estimate[0]->_);

    if($this->rhyno_user->permission >= $this->permissions->team):
      $this->view->pick("projects/estimate-overview");
    elseif($this->rhyno_user->permission <= $this->permissions->client):

      $c = Clients::findFirst($project->client);
      $y = Currencies::findFirst($c->currency);
      $itemval = [];

      foreach ($items as $i)
      {
        $itemval[$i->_] = $this->CurrencyConverter($i->price,$y->code);
      }

      $this->view->value = $this->CurrencyConverter($estimate[0]->total,$y->code);
      $this->view->pick("projects/client/estimate-overview");
    endif;

    $this->view->project  = $project;
    $this->view->estimate = $estimate[0];
    $this->view->itemval  = $itemval;
    $this->view->items    = $items;
    $this->view->form     = $form;
  }

  public function NewAction()
  {
    $this->response->setContentType("application/json");

    $uniqueP = $this->dispatcher->getParam("project","string");

    $project  = Projects::findFirstByUnique($uniqueP);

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

    elseif((new \DateTime($this->request->getPost("issue","string"))) > (new \DateTime($this->request->getPost("due","string")))):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah! Issue date can't be after the due date!";

    elseif(!$this->request->getPost("title","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please input a title.";

    elseif(!$this->request->getPost("issue","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please select a issue date.";

    elseif(!$this->request->getPost("due","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please select a due date.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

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
        $act->user    = $this->rhyno_user->_;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project estimate successfully created!";
      $this->flags['redirect']   = "/project/{$uniqueP}/estimates";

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

    $uniqueP = $this->dispatcher->getParam("project","string");
    $uniqueE = $this->dispatcher->getParam("estimate","string");

    $project  = Projects::findFirstByUnique($uniqueP);
    $estimate = ProjectEstimates::findFirstByUnique($uniqueE);

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$uniqueP || !$uniqueE):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$project || !$estimate):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Unable to locate in database.";

    elseif(!$estimate->project == $project->_):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah! Estimate is not part of this project!";

    elseif((new \DateTime($this->request->getPost("issue","string"))) > (new \DateTime($this->request->getPost("due","string")))):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah! Issue date can't be after the due date!";

    elseif(!$this->request->getPost("title","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please input a title.";

    elseif(!$this->request->getPost("issue","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please select a issue date.";

    elseif(!$this->request->getPost("due","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please select a due date.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $est = ProjectEstimates::findFirstByUnique($uniqueE);
        $est->status  = 1;
        $est->title   = $this->request->getPost("title","string");
        $est->issue   = (new \DateTime($this->request->getPost("issue","string")))->format("Y-m-d H:i:s");
        $est->due     = (new \DateTime($this->request->getPost("due","string")))->format("Y-m-d H:i:s");
        $est->recurring = ($this->request->getPost("recurring") == true ? 1 : 0);
      $est->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project estimate successfully updated!";
      $this->flags['redirect']   = "/project/{$uniqueP}/estimates";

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

    $uniqueP = $this->dispatcher->getParam("project","string");
    $uniqueE = $this->dispatcher->getParam("estimate","string");

    $project  = Projects::findFirstByUnique($uniqueP);
    $estimate = ProjectEstimates::findFirstByUnique($uniqueE);

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$uniqueP || !$uniqueE):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$project || !$estimate):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Unable to locate in database.";

    elseif(!$estimate->project == $project->_):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah! Estimate is not part of this project!";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $estimate->delete();
      # DELETE INVOICE ITEMS
      EstimateItems::findByEstimate($estimate->_)->delete();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project estimate successfully removed!";
      $this->flags['redirect']   = "/project/{$uniqueP}/estimates";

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

    $uniqueP = $this->dispatcher->getParam("project","string");
    $uniqueE = $this->dispatcher->getParam("estimate","string");

    $project  = Projects::findFirstByUnique($uniqueP);
    $estimate = ProjectEstimates::findFirstByUnique($uniqueE);

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$uniqueP || !$uniqueE):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$project || !$estimate):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Unable to locate in database.";

    elseif(!$estimate->project == $project->_):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah! Estimate is not part of this project!";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $estimate->status  = 2;
      $estimate->save();

      $act = new ProjectActivities;
        $act->project = $project->_;
        $act->text    = "Estimate '#{$uniqueE}' sent to client.";
        $act->user    = $this->rhyno_user->_;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project estimate successfully sent to client!";
      $this->flags['redirect']   = "/project/{$uniqueP}/estimates";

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

  public function SubmitAction()
  {
    $this->response->setContentType("application/json");

    $method  = $this->dispatcher->getParam("method","string");
    $uniqueP = $this->dispatcher->getParam("project","string");
    $uniqueE = $this->dispatcher->getParam("estimate","string");

    $project  = Projects::findFirstByUnique($uniqueP);
    $estimate = ProjectEstimates::findFirstByUnique($uniqueE);

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$method || !$uniqueP || !$uniqueE):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$project || !$estimate):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Unable to locate in database.";

    elseif(!$estimate->project == $project->_):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah! Estimate is not part of this project!";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      if($method == "accept")
      {

        $this->flags['title'] = "Project estimate successfully accepted & invoiced!";

        $estimate->status = 3;
        $estimate->save();

        $inv = new ProjectInvoices;
          $inv->unique  = $this->uniqueCode("INV");
          $inv->project = $project->_;
          $inv->status  = 1;
          $inv->title   = $estimate->title;
          $inv->issue   = (new \DateTime($estimate->issue))->format("Y-m-d H:i:s");
          $inv->due     = (new \DateTime($estimate->due))->format("Y-m-d H:i:s");
          $inv->recurring = $estimate->recurring;
        if($inv->save()){
          foreach(EstimateItems::findByEstimate($estimate->_) as $i)
          {
            $itm = new InvoiceItems;
              $itm->unique  = $this->uniqueCode("ITM");
              $itm->invoice = $inv->_;
              $itm->title   = $i->title;
              $itm->text    = $i->text;
              $itm->amount  = $i->amount;
              $itm->price   = $i->price;
              $itm->issued  = $i->issued;
            $itm->save();
          }
        }

        $activity = "Estimate '#{$uniqueE}' was accepted and invoiced as '#{$inv->unique}' ";

      }
      elseif($method == "decline")
      {
        if($this->request->getPost("review"))
        {
          $this->flags['title'] = "Project estimate successfully declined & will be revised!";
          $activity = "Estimate '#{$uniqueE}' was declined and requested a review.";

          $estimate->status = 4;
          $review = new EstimateReviews;
            $review->estimate = $estimate->_;
            $review->text     = $this->request->getPost("text","string");
            $review->date     = (new \DateTime())->format("Y-m-d H:i:s");
          $review->save();
        }
        else
        {
          $this->flags['title'] = "Project estimate successfully declined!";
          $activity = "Estimate '#{$uniqueE}' was declined.";
          $estimate->status = 5;
        }

        $estimate->save();
      }
      else {}

      $act = new ProjectActivities;
        $act->project = $project->_;
        $act->text    = $activity;
        $act->user    = $this->rhyno_user->_;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['redirect']   = "/project/{$uniqueP}/estimates";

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

  public function RequestAction()
  {
    $this->response->setContentType("application/json");

    $uniqueP = $this->dispatcher->getParam("project","string");

    $project  = Projects::findFirstByUnique($uniqueP);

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

    elseif(!$this->reuqest->getPost("title")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please input a title for this request.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      if($method == "accept")
      {

        $this->flags['title'] = "Project estimate successfully accepted & invoiced!";

        $estimate->status = 3;
        $estimate->save();

        $inv = new ProjectInvoices;
          $inv->unique  = $this->uniqueCode("INV");
          $inv->project = $project->_;
          $inv->status  = 1;
          $inv->title   = $estimate->title;
          $inv->issue   = (new \DateTime($estimate->issue))->format("Y-m-d H:i:s");
          $inv->due     = (new \DateTime($estimate->due))->format("Y-m-d H:i:s");
          $inv->recurring = $estimate->recurring;
        if($inv->save()){
          foreach(EstimateItems::findByEstimate($estimate->_) as $i)
          {
            $itm = new InvoiceItems;
              $itm->unique  = $this->uniqueCode("ITM");
              $itm->invoice = $inv->_;
              $itm->title   = $i->title;
              $itm->text    = $i->text;
              $itm->amount  = $i->amount;
              $itm->price   = $i->price;
              $itm->issued  = $i->issued;
            $itm->save();
          }
        }

        $activity = "Estimate '#{$uniqueE}' was accepted and invoiced as '#{$inv->unique}' ";

      }
      elseif($method == "decline")
      {
        if($this->request->getPost("review"))
        {
          $this->flags['title'] = "Project estimate successfully declined & will be revised!";
          $activity = "Estimate '#{$uniqueE}' was declined and requested a review.";

          $estimate->status = 4;
          $review = new EstimateReviews;
            $review->estimate = $estimate->_;
            $review->text     = $this->request->getPost("text","string");
            $review->date     = (new \DateTime())->format("Y-m-d H:i:s");
          $review->save();
        }
        else
        {
          $this->flags['title'] = "Project estimate successfully declined!";
          $activity = "Estimate '#{$uniqueE}' was declined.";
          $estimate->status = 5;
        }

        $estimate->save();
      }
      else {}

      $act = new ProjectActivities;
        $act->project = $project->_;
        $act->text    = $activity;
        $act->user    = $this->rhyno_user->_;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['redirect']   = "/project/{$uniqueP}/estimates";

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

      elseif($method == "request"):
        # CREATING ELEMENTS
        $element['title'] = new Text( "title" ,[
          'label' => "Estimate Title",
        ]);
        $element['text'] = new Textarea( "text" ,[
          'class' => "materialize-textarea",
          'label' => "What you want done?",
        ]);
        $element['budget'] = new Text( "budget" ,[
          'label' => "What budget do you have in mind?",
          'data-mask'         => "000.000.000.000.000,00",
          'data-mask-reverse' => true,
        ]);
        $element['reference'] = new Text( "reference" ,[
          'label' => "Do you have any reference link?",
        ]);

      elseif($method == "decline"):
        # CREATING ELEMENTS
        $element['text'] = new Textarea( "text" ,[
          'class' => "materialize-textarea",
          'label' => "Please describe whats wrong.",
        ]);
        $element['review'] = new Check( "review" ,[
          'label' => "Send a modification request?",
          'switch' => true
        ]);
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
        $modal_action = "/project/{$uniqueP}/estimates/new";
        $modal_header = "Create a Estimate!";

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "modify"):
        $modal_form   = true;
        $modal_action = "/project/{$uniqueP}/estimates/update/{$uniqueE}";
        $modal_header = "Update Project estimate!";

        $element['title']->setAttribute("active",true)->setAttribute("value",$estimate->title);
        $element['issue']->setAttribute("active",true)->setAttribute("value",(new \DateTime($estimate->issue))->format($this->rhyno_date));
        $element['due']  ->setAttribute("active",true)->setAttribute("value",(new \DateTime($estimate->due))->format($this->rhyno_date));
        ($estimate->recurring == 0) ?: $element['recurring']->setAttribute("checked",true);

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "remove"):
        $modal_form   = true;
        $modal_action = "/project/{$uniqueP}/estimates/delete/{$uniqueE}";
        $modal_header = "Remove Project invoice!";

        $modal_card = [
          "content"  => "Are you sure? The selected estimate will me permanently removed from the server along with it's items."
        ];

      elseif ($method == "request"):
        $modal_form   = true;
        $modal_action = "/project/{$uniqueP}/estimates/request";
        $modal_header = "Estimate Request";

        $modal_card = [
          "content"  => "Please fill out the form with all the details so we can analyze your request and send you an estimate."
        ];

      elseif ($method == "decline"):
        $modal_form   = true;
        $modal_action = "/project/{$uniqueP}/estimates/decline/{$uniqueE}/submit";
        $modal_header = "What's Wrong?";

        $modal_card = [
          "content"  => "Hmm, seems that you're not satisfied with this estimate. You can request a modification to this estimate or just cancel and forget about it ;)"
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
