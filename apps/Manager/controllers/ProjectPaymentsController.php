<?php

namespace Manager\Controllers;

use Manager\Models\Projects          as Projects,
    Manager\Models\ProjectActivities as ProjectActivities,
    Manager\Models\ProjectInvoices   as ProjectInvoices,
    Manager\Models\InvoicePayments   as InvoicePayments;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class ProjectPaymentsController extends ControllerBase
{
  public function IndexAction()
  {
    $unique = $this->dispatcher->getParam("project","string");

    $project  = Projects::findFirstByUnique($unique);
    $payments = InvoicePayments::query()
    ->columns([
      "Manager\Models\InvoicePayments._",
      "Manager\Models\InvoicePayments.unique",
      "Manager\Models\InvoicePayments.invoice as invoiceid",
      "Manager\Models\ProjectInvoices.unique as invoice",
      "Manager\Models\ProjectInvoices.title",
      "Manager\Models\InvoicePayments.method",
      "Manager\Models\InvoicePayments.amount",
      "Manager\Models\InvoicePayments.date",
    ])
    ->innerJoin("Manager\Models\ProjectInvoices","Manager\Models\ProjectInvoices._ = Manager\Models\InvoicePayments.invoice")
    ->where("Manager\Models\InvoicePayments.project = :project:")
    ->bind([
      "project" => $project->_
    ])
    ->orderBy("date ASC")
    ->execute();

    $this->view->project  = $project;
    $this->view->payments = $payments;
    $this->view->pick("projects/payments");
  }

  public function NewAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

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

      $unique   = $this->dispatcher->getParam("project","string");
      $project  = Projects::findFirstByUnique($unique);
      $user     = $this->session->get($this->rhyno_token);

      $pay = new InvoicePayments;
        $pay->unique  = $this->uniqueCode("PAY");
        $pay->invoice = $this->request->getPost("invoice","int");
        $pay->project = $project->_;
        $pay->amount  = $this->request->getPost("value","int");
        $pay->method  = $this->request->getPost("method","int");
        $pay->date    = (new \DateTime($this->request->getPost("date","string")))->format("Y-m-d H:i:s");
      $pay->save();

      $act = new ProjectActivities;
        $act->project = $project->_;
        $act->text    = "Added a new Payment.";
        $act->user    = $user;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Payment successfully added!";
      $this->flags['redirect']   = "/project/payments/{$unique}";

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

    elseif(!$this->dispatcher->getParam("payment","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No Payment Assigned";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $unique = $this->dispatcher->getParam("payment","string");
      $pay    = InvoicePayments::findFirstByUnique($unique);
      $pay->delete();

      $invoice = ProjectInvoices::findFirst($pay->invoice);
      $project = Projects::findFirst($invoice->project);

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Payment successfully removed!";
      $this->flags['redirect']   = "/project/payments/{$project->unique}";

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
      $uniqueY  = $this->dispatcher->getParam("payment","string");
      $method   = $this->dispatcher->getParam("method","string");
      $project  = Projects::findFirstByUnique($uniqueP);

      if($method == "remove"):

      else:
        # CREATING ELEMENTS
        $element['invoice'] = new Select( "invoice" , ProjectInvoices::findByProject($project->_) ,[
          'using' => ["_","title"],
          'label' => "Invoice",
        ]);
        $element['method'] = new Select( "method" ,[
          1 => "Cash",
          2 => "PayPal",
          3 => "Stripe"
        ],[
          'label' => "Payment Method",
        ]);
        $element['date'] = new Text( "date" ,[
          'label' => "Payment Date",
          'class' => "datepicker"
        ]);
        $element['value'] = new Text( "value" ,[
          'label'             => "Value",
          'data-mask'         => "000.000.000.000.000,00",
          'data-mask-reverse' => true,
        ]);
      endif;

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken(),
      ]);

      # IF REQUEST IS TO CREATE JUST POPULATE WITH DEFAULT ELEMENTS
      if( $method == "create" ):
        $modal_form   = true;
        $modal_action = "/project/payments/new/{$uniqueP}";
        $modal_header = "Add a Payment!";
      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "remove"):
        $modal_form   = true;
        $modal_action = "/project/payments/delete/{$uniqueY}";
        $modal_header = "Remove Payment!";

        $modal_card = [
          "content"  => "Are you sure? The selected payment will me permanently removed from the server."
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
