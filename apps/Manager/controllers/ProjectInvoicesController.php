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
  private $uniqueP;
  private $uniqueI;
  private $rmethod;
  private $project;
  private $invoice;
  private $items;

  public function onConstruct()
  {
    # set all variables before layout
    $this->uniqueP = $this->dispatcher->getParam("project","string");
    $this->uniqueI = $this->dispatcher->getParam("invoice","string");
    $this->rmethod = $this->dispatcher->getParam("method","string");

    $this->project = Projects::findFirstByUnique($this->uniqueP);
    $this->invoice = ProjectInvoices::findFirstByUnique($this->uniqueI);
    $this->items   = InvoiceItems::findByInvoice($this->invoice->_);

    # check recursions
    $this->RecurringInvoices();
    # check invoice status
    $this->VerifyInvoices();
  }

  public function IndexAction()
  {
    switch($this->rhyno_user->permission)
    {
      case $this->permissions->admin:
        $this->view->pick("projects/admin/invoices");
      break;
      case $this->permissions->team:
        if($this->configuration->team_crud->projectinvoices_page)
        {
          $this->view->pick("projects/team/invoices");
          $this->view->crud = $this->configuration->team_crud;
        }
        else
        {
          $this->permissionHandler("admin");
        }
      break;
      case $this->permissions->client:
        $this->view->pick("projects/client/invoices");
        $this->view->crud = $this->configuration->client_crud;
        $this->view->currency = Currencies::findFirst($this->rhyno_user_info->currency);
      break;
    }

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
      'Manager\Models\InvoicePayments.date as paydate',
      "(SELECT SUM(Manager\Models\InvoiceItems.amount) FROM Manager\Models\InvoiceItems WHERE Manager\Models\InvoiceItems.invoice = Manager\Models\ProjectInvoices._) as items",
      "(SELECT SUM(Manager\Models\InvoiceItems.price * Manager\Models\InvoiceItems.amount) FROM Manager\Models\InvoiceItems WHERE Manager\Models\InvoiceItems.invoice = Manager\Models\ProjectInvoices._) as value",
      "(SELECT SUM(Manager\Models\InvoicePayments.amount) FROM Manager\Models\InvoicePayments where Manager\Models\InvoicePayments.invoice = Manager\Models\ProjectInvoices._) as paid",
    ])
    ->leftJoin("Manager\Models\InvoicePayments","Manager\Models\InvoicePayments.invoice = Manager\Models\ProjectInvoices._")
    ->where("Manager\Models\ProjectInvoices.project = :project:")
    ->bind([
      "project" => $this->project->_
    ])
    ->orderBy("Manager\Models\ProjectInvoices.status=1 desc,
               Manager\Models\ProjectInvoices.status=4 desc,
               Manager\Models\ProjectInvoices.status=3 desc,
               Manager\Models\ProjectInvoices.status=2 desc,
               Manager\Models\ProjectInvoices.status=5 desc")
    ->execute();

    $this->view->project  = $this->project;
    $this->view->invoices = $invoices;
  }

  public function OverviewAction()
  {
    $this->assets->addCss("assets/manager/css/pages/profile.css")
                 ->addJs("assets/manager/js/stripe.checkout.js");

    switch($this->rhyno_user->permission)
    {
      case $this->permissions->admin:
        $this->view->pick("projects/admin/invoice-overview");
      break;
      case $this->permissions->team:
        $this->view->pick("projects/team/invoice-overview");
        $this->view->crud = $this->configuration->team_crud;
      break;
      case $this->permissions->client:
        $this->view->pick("projects/client/invoice-overview");
        $this->view->crud = $this->configuration->client_crud;
        $this->view->currency = Currencies::findFirst($this->rhyno_user_info->currency);
      break;
    }

    $form    = new Form;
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
      'Manager\Models\InvoicePayments.date as paydate',
      "(SELECT SUM(Manager\Models\InvoiceItems.price * Manager\Models\InvoiceItems.amount) FROM Manager\Models\InvoiceItems WHERE Manager\Models\InvoiceItems.invoice = Manager\Models\ProjectInvoices._) as total",
      "(SELECT SUM(Manager\Models\InvoicePayments.amount) FROM Manager\Models\InvoicePayments where Manager\Models\InvoicePayments.invoice = Manager\Models\ProjectInvoices._) as paid",
    ])
    ->leftJoin("Manager\Models\InvoicePayments","Manager\Models\InvoicePayments.invoice = Manager\Models\ProjectInvoices._")
    ->where("Manager\Models\ProjectInvoices.unique = :invoice:")
    ->bind([
      "invoice" => $this->uniqueI
    ])
    ->execute();

    $element['security'] = new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken(),
    ]);
    foreach($element as $e)
    {
      $form->add($e);
    }

    $this->view->project  = $this->project;
    $this->view->invoice  = $invoice[0];
    $this->view->items    = $this->items;
    $this->view->form     = $form;
    $this->view->stripe   = $this->configuration->stripe->publishable;
    $this->view->tax      = $this->calcTax($invoice[0]->total,$invoice[0]->due,$invoice[0]->paydate);
    $this->view->payments = (object)["paypal"=>$this->configuration->paypal->active,"stripe"=>$this->configuration->stripe->active];

  }

  public function NewAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->uniqueP):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$this->project):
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
        $inv->unique         = $this->uniqueCode("INV");
        $inv->project        = $this->project->_;
        $inv->status         = 1;
        $inv->title          = $title;
        $inv->issue          = (new \DateTime($this->request->getPost("issue","string")))->format("Y-m-d H:i:s");
        $inv->due            = (new \DateTime($this->request->getPost("due","string")))->format("Y-m-d H:i:s");
        $inv->last_recursion = (new \DateTime($this->request->getPost("issue","string")))->format("Y-m-d H:i:s");
        $inv->recurring      = ($this->request->getPost("recurring") == true ? 1 : 0);
      $inv->save();

      $act = new ProjectActivities;
        $act->project = $this->project->_;
        $act->text    = "Created a new invoice, '{$title}' to the project.";
        $act->user    = $this->rhyno_user->_;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project invoice successfully created!";
      $this->flags['redirect']   = "/project/{$this->uniqueP}/invoices";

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

    elseif(!$this->uniqueP || !$this->uniqueI):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$this->project || !$this->invoice):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$this->invoice->project == $this->project->_):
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

      $this->invoice->title           = $this->request->getPost("title","string");
      $this->invoice->issue           = (new \DateTime($this->request->getPost("issue","string")))->format("Y-m-d H:i:s");
      $this->invoice->due             = (new \DateTime($this->request->getPost("due","string")))->format("Y-m-d H:i:s");
      $this->invoice->recurring       = ($this->request->getPost("recurring") == true ? 1 : 0);
      $this->invoice->last_recursion  = ($this->request->getPost("recurring") == true ? (new \DateTime("now"))->format("Y-m-d H:i:s") : $this->invoice->last_recursion);
      $this->invoice->save();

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

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->uniqueP || !$this->uniqueI):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$this->project || !$this->invoice):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$this->invoice->project == $this->project->_):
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
      $this->items->delete();
      $this->invoice->delete();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project invoice successfully removed!";
      $this->flags['redirect']   = "/project/{$this->uniqueP}/invoices";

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

  public function StatusAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost() || !$this->request->isAjax()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->uniqueP || !$this->uniqueI):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Wrong number of parameters.";

    elseif(!$this->project || !$this->invoice):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Could not locate in databse.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      switch ($this->rmethod)
      {
        case 'cancel': $this->invoice->status = 5; break;
        case 'set':    $this->invoice->status = 1; break;
      }

      $this->invoice->save();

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

      if($this->rmethod  == "remove"):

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
      if( $this->rmethod  == "create" ):
        $modal_form   = true;
        $modal_action = "/project/{$this->uniqueP}/invoices/new";
        $modal_header = "Create a Invoice!";

        $element['issue']->setAttribute("active",true)->setAttribute("value",(new \DateTime())->format($this->rhyno_date));

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($this->rmethod  == "modify"):
        $modal_form   = true;
        $modal_action = "/project/{$this->uniqueP}/invoices/update/{$this->uniqueI}";
        $modal_header = "Update Project invoice!";

        $element['title']->setAttribute("active",true)->setAttribute("value",$this->invoice->title);
        $element['issue']->setAttribute("active",true)->setAttribute("value",(new \DateTime($this->invoice->issue))->format($this->rhyno_date));
        $element['due']  ->setAttribute("active",true)->setAttribute("value",(new \DateTime($this->invoice->due))->format($this->rhyno_date));
        ($this->invoice->recurring == 0) ?: $element['recurring']->setAttribute("checked",true);

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($this->rmethod == "remove"):
        $modal_form   = true;
        $modal_action = "/project/{$this->uniqueP}/invoices/delete/{$this->uniqueI}";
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

  private function RecurringInvoices()
  {

    $recursions = ProjectRecursions::findByProject($this->project->_);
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

  private function VerifyInvoices()
  {
    $status  = 1;
    // 1 Pending
    // 2 Partially Paid
    // 3 Paid
    // 4 Overdue
    // 5 Canceled
    #  SELECT ALL INVOICES AND IGNORE Canceled AND Paid
    $invoices = ProjectInvoices::query()
    ->columns([
      'Manager\Models\ProjectInvoices._',
      'Manager\Models\ProjectInvoices.status',
      'Manager\Models\ProjectInvoices.issue',
      'Manager\Models\ProjectInvoices.due',
      "(SELECT SUM(Manager\Models\InvoiceItems.price * Manager\Models\InvoiceItems.amount) FROM Manager\Models\InvoiceItems WHERE Manager\Models\InvoiceItems.invoice = Manager\Models\ProjectInvoices._) as total",
      "(SELECT SUM(Manager\Models\InvoicePayments.amount) FROM Manager\Models\InvoicePayments where Manager\Models\InvoicePayments.invoice = Manager\Models\ProjectInvoices._) as paid",
    ])
    ->where("project = :project: AND status != :canceled:")
    ->bind([
      "project"  => $this->project->_,
      "canceled" => 5,
    ])
    ->execute();

    $today = new \DateTime("now");

    if($invoices):
      foreach($invoices as $i)
      {
        $due = new \DateTime($i->due);
        ($i->paid == null) ? $status = 1 : $status = $status;
        ($i->paid != null && $i->paid < $i->total) ? $status = 2 : $status = $status;
        ($i->paid != null && $i->paid >= $i->total) ? $status = 3 : $status = $status;
        ($i->paid == null && $today >= $due || $i->paid != null && $i->paid < $i->total && $today >= $due) ? $status = 4 : $status = $status;

        $inv = ProjectInvoices::findFirst($i->_);
        $inv->status = $status;
        $inv->save();
      }
    endif;
  }
}
