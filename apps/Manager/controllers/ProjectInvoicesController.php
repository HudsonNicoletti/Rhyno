<?php

namespace Manager\Controllers;

use Manager\Models\Users              as Users,
    Manager\Models\Clients            as Clients,
    Manager\Models\Projects           as Projects,
    Manager\Models\Currencies         as Currencies,
    Manager\Models\ProjectActivities  as ProjectActivities,
    Manager\Models\ProjectInvoices    as ProjectInvoices,
    Manager\Models\ProjectRecursions  as ProjectRecursions,
    Manager\Models\InvoicePayments    as InvoicePayments,
    Manager\Models\InvoiceItems       as InvoiceItems;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Check,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class ProjectInvoicesController extends ControllerBase
{
  public function IndexAction()
  {
    $unique   = $this->dispatcher->getParam("project","string");
    $project  = Projects::findFirstByUnique($unique);
    $this->VerifyInvoices($unique);

    $invoices = ProjectInvoices::query()
    ->columns([
      "Manager\Models\ProjectInvoices._",
      "Manager\Models\ProjectInvoices.unique",
      "Manager\Models\ProjectInvoices.title",
      "Manager\Models\ProjectInvoices.unique",
      "Manager\Models\ProjectInvoices.status",
      "Manager\Models\ProjectInvoices.issue",
      "Manager\Models\ProjectInvoices.due",
      "Manager\Models\ProjectInvoices.recurring",
      "(SELECT SUM(Manager\Models\InvoiceItems.amount) FROM Manager\Models\InvoiceItems WHERE Manager\Models\InvoiceItems.invoice = Manager\Models\ProjectInvoices._) as items",
      "(SELECT SUM(Manager\Models\InvoiceItems.price * Manager\Models\InvoiceItems.amount) FROM Manager\Models\InvoiceItems WHERE Manager\Models\InvoiceItems.invoice = Manager\Models\ProjectInvoices._) as value",
    ])
    ->where("Manager\Models\ProjectInvoices.project = :project:")
    ->bind([
      "project" => $project->_
    ])
    ->orderBy("Manager\Models\ProjectInvoices.issue DESC, Manager\Models\ProjectInvoices.due ASC")
    ->execute();

    # check recursions
    $this->RecurringInvoices($project->_);

    if($this->rhyno_user->permission >= $this->permissions->team):
      $this->view->pick("projects/invoices");
    elseif($this->rhyno_user->permission <= $this->permissions->client):

      $this->view->currency = Currencies::findFirst($this->rhyno_user_info->currency);
      $this->view->pick("projects/client/invoices");
    endif;

    $this->view->project  = $project;
    $this->view->invoices = $invoices;
  }

  public function OverviewAction()
  {
    $this->assets->addCss("assets/manager/css/pages/profile.css");

    $uniqueP  = $this->dispatcher->getParam("project","string");
    $uniqueI  = $this->dispatcher->getParam("invoice","string");

    $invoice = ProjectInvoices::query()
    ->columns([
      'Manager\Models\ProjectInvoices._',
      'Manager\Models\ProjectInvoices.unique',
      'Manager\Models\ProjectInvoices.project',
      'Manager\Models\ProjectInvoices.title',
      'Manager\Models\ProjectInvoices.status',
      'Manager\Models\ProjectInvoices.issue',
      'Manager\Models\ProjectInvoices.due',
      'Manager\Models\ProjectInvoices.recurring',
      "(SELECT SUM(Manager\Models\InvoiceItems.price * Manager\Models\InvoiceItems.amount) FROM Manager\Models\InvoiceItems WHERE Manager\Models\InvoiceItems.invoice = Manager\Models\ProjectInvoices._) as total",
      "(SELECT SUM(Manager\Models\InvoicePayments.amount) FROM Manager\Models\InvoicePayments where Manager\Models\InvoicePayments.invoice = Manager\Models\ProjectInvoices._) as paid",
    ])
    ->where("Manager\Models\ProjectInvoices.unique = :invoice:")
    ->bind([
      "invoice" => $uniqueI
    ])
    ->execute();

    $project = Projects::findFirstByUnique($uniqueP);
    $items   = InvoiceItems::findByInvoice($invoice[0]->_);

    $this->view->project = $project;
    $this->view->invoice = $invoice[0];
    $this->view->items   = $items;

    if($this->rhyno_user->permission >= $this->permissions->team):
      $this->view->pick("projects/invoice-overview");
    elseif($this->rhyno_user->permission <= $this->permissions->client):
      $this->view->currency = Currencies::findFirst($this->rhyno_user_info->currency);
      $this->view->pick("projects/client/invoice-overview");
    endif;

  }

  public function NewAction()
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
      $this->flags['title']  = "Wrong number of parameters.";

    elseif((new \DateTime($this->request->getPost("issue","string"))) > (new \DateTime($this->request->getPost("due","string")))):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah! Issue date can't be after the due date!";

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

      $inv = new ProjectInvoices;
        $inv->unique  = $this->uniqueCode("INV");
        $inv->project = $project->_;
        $inv->status  = 1;
        $inv->title   = $title;
        $inv->issue   = (new \DateTime($this->request->getPost("issue","string")))->format("Y-m-d H:i:s");
        $inv->due     = (new \DateTime($this->request->getPost("due","string")))->format("Y-m-d H:i:s");
        $inv->last_recursion = (new \DateTime($this->request->getPost("issue","string")))->format("Y-m-d H:i:s");
        $inv->recurring = ($this->request->getPost("recurring") == true ? 1 : 0);
      $inv->save();

      $act = new ProjectActivities;
        $act->project = $project->_;
        $act->text    = "Created a new invoice, '{$title}' to the project.";
        $act->user    = $this->rhyno_user->_;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project invoice successfully created!";
      $this->flags['redirect']   = "/project/{$uniqueP}/invoices";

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
    $uniqueI = $this->dispatcher->getParam("invoice","string");

    $project = Projects::findFirstByUnique($uniqueP);
    $invoice = ProjectInvoices::findFirstByUnique($uniqueI);

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$uniqueP || !$uniqueI):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$project || !$invoice):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$invoice->project == $project->_):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah, this invoice is not part of the project!";

    elseif((new \DateTime($this->request->getPost("issue","string"))) > (new \DateTime($this->request->getPost("due","string")))):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah! Issue date can't be after the due date!";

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

      $invoice->title   = $this->request->getPost("title","string");
      $invoice->issue   = (new \DateTime($this->request->getPost("issue","string")))->format("Y-m-d H:i:s");
      $invoice->due     = (new \DateTime($this->request->getPost("due","string")))->format("Y-m-d H:i:s");
      $invoice->recurring = ($this->request->getPost("recurring") == true ? 1 : 0);
      $invoice->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project invoice successfully updated!";
      $this->flags['redirect']   = $this->request->getHTTPReferer();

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
    $uniqueI = $this->dispatcher->getParam("invoice","string");

    $project = Projects::findFirstByUnique($uniqueP);
    $invoice = ProjectInvoices::findFirstByUnique($uniqueI);

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$uniqueP || !$uniqueI):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$project || !$invoice):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$invoice->project == $project->_):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Woah, this invoice is not part of the project!";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      # DELETE INVOICE & ITEMS
      InvoiceItems::findByInvoice($invoice->_)->delete();
      $invoice->delete();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project invoice successfully removed!";
      $this->flags['redirect']   = "/project/{$uniqueP}/invoices";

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

      $form    = new Form;
      $inputs  = [];
      $uniqueP = $this->dispatcher->getParam("project","string");
      $uniqueI = $this->dispatcher->getParam("invoice","string");
      $method  = $this->dispatcher->getParam("method","string");

      if($uniqueI)
      {
        $invoice = ProjectInvoices::findFirstByUnique($uniqueI);
      }

      if($method == "remove"):

      else:
        # CREATING ELEMENTS
        $element['title'] = new Text( "title" ,[
          'label' => "Invoice Title",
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
        $modal_action = "/project/{$uniqueP}/invoices/new";
        $modal_header = "Create a Invoice!";

        $element['issue']->setAttribute("active",true)->setAttribute("value",(new \DateTime())->format($this->rhyno_date));

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "modify"):
        $modal_form   = true;
        $modal_action = "/project/{$uniqueP}/invoices/update/{$uniqueI}";
        $modal_header = "Update Project invoice!";

        $element['title']->setAttribute("active",true)->setAttribute("value",$invoice->title);
        $element['issue']->setAttribute("active",true)->setAttribute("value",(new \DateTime($invoice->issue))->format($this->rhyno_date));
        $element['due']  ->setAttribute("active",true)->setAttribute("value",(new \DateTime($invoice->due))->format($this->rhyno_date));
        ($invoice->recurring == 0) ?: $element['recurring']->setAttribute("checked",true);

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "remove"):
        $modal_form   = true;
        $modal_action = "/project/{$uniqueP}/invoices/delete/{$uniqueI}";
        $modal_header = "Remove Project invoice!";

        $modal_card = [
          "content"  => "Are you sure? The selected invoice will me permanently removed from the server along with it's items."
        ];

      endif;


      foreach($element as $e)
      {
        $form->add($e);
      }
      # POPULATE ARRAY WITH TITLE AND INPUTS FOR RENDERING
      foreach($form as $f)
      {
        array_push($inputs,[ "label" => $f->getAttribute("label") , "input" => $f->render($f->getName()) , "file" => $f->getAttribute("file") , "active" => $f->getAttribute("active") , "cl" => $f->getAttribute("cl"), "switch" => $f->getAttribute("switch") ]);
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

  private function RecurringInvoices($project)
  {

    $recursions = ProjectRecursions::findByProject($project);
    $today = new \DateTime("NOW");

    foreach($recursions as $r)
    {
      $invoice = ProjectInvoices::findFirst($r->invoice);
      $items   = InvoiceItems::findByInvoice($r->invoice);

      # duplicate invoice
      $copy    = new ProjectInvoices;
        $copy->unique         = $this->uniqueCode("REC");
        $copy->project        = $invoice->project;
        $copy->status         = 1;
        $copy->title          = "Recursion from #{$invoice->unique} ";
        $copy->issue          = $today->format("Y-m-d H:i:s");
        $copy->due            = (new \DateTime("+1 month"))->format("Y-m-d H:i:s");
        $copy->recurring      = 0;
        $copy->last_recursion = $today->format("Y-m-d H:i:s");
      $copy->save();

      # duplicate invoice items
      foreach($items as $item)
      {
        $newI = new InvoiceItems;
          $newI->unique     = $this->uniqueCode("ITM");
          $newI->invoice    = $copy->_;
          $newI->title      = $item->title;
          $newI->text       = $item->text;
          $newI->amount     = $item->amount;
          $newI->price      = $item->price;
          $newI->issued     = $today->format("Y-m-d H:i:s");
        $newI->save();
      }

      # update original invoice last recursion date
      $invoice->last_recursion = $today->format("Y-m-d H:i:s");
      $invoice->save();

      # remove recursion history
      $r->delete();
    }

  }

}
