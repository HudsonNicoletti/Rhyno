<?php

namespace Manager\Controllers;

use Manager\Models\Projects          as Projects,
    Manager\Models\ProjectInvoices   as ProjectInvoices,
    Manager\Models\ProjectActivities as ProjectActivities,
    Manager\Models\InvoicePayments   as InvoicePayments,
    Manager\Models\InvoiceItems      as InvoiceItems;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class ProjectInvoiceItemsController extends ControllerBase
{
  public function NewAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->dispatcher->getParam("invoice","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No project was assigned.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $unique   = $this->dispatcher->getParam("invoice","string");
      $user     = $this->session->get($this->rhyno_token);
      $title    = $this->request->getPost("title","string");
      $invoice  = ProjectInvoices::findFirstByUnique($unique);

      $itm = new InvoiceItems;
        $itm->invoice = $invoice->_;
        $itm->title   = $title;
        $itm->text    = $this->request->getPost("text","string");
        $itm->amount  = $this->request->getPost("amount","int");
        $itm->price   = $this->request->getPost("price","int");
        $itm->issued  = (new \DateTime())->format("Y-m-d H:i:s");
      $itm->save();

      $act = new ProjectActivities;
        $act->project = $invoice->project;
        $act->text    = "Created a new invoice item, '{$title}' to the project invoce '#{$unique}'.";
        $act->user    = $user;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Invoice item successfully created!";
      $this->flags['redirect']   = "/project/invoices/overview/{$unique}";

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

    elseif(!$this->dispatcher->getParam("item","int")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No invoice was assigned.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $item     = $this->dispatcher->getParam("item","int");
      $user     = $this->session->get($this->rhyno_token);
      $title    = $this->request->getPost("title","string");

      $itm = InvoiceItems::findFirst($item);
        $itm->title   = $title;
        $itm->text    = $this->request->getPost("text","string");
        $itm->amount  = $this->request->getPost("amount","int");
        $itm->price   = $this->request->getPost("price","int");
      $itm->save();

      $invoice  = ProjectInvoices::findFirst($itm->invoice);

      $act = new ProjectActivities;
        $act->project = $invoice->project;
        $act->text    = "Updated a invoice item, '{$title}' to the project invoce '#{$invoice->unique}'.";
        $act->user    = $user;
        $act->date    = (new \DateTime())->format("Y-m-d H:i:s");
      $act->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Project invoice successfully updated!";
      $this->flags['redirect']   = "/project/invoices/overview/{$invoice->unique}";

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

    elseif(!$this->dispatcher->getParam("item","int")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No Invoice Assigned";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $itm = InvoiceItems::findFirst($this->dispatcher->getParam("item","int"));
      $invoice = ProjectInvoices::findFirst($itm->invoice);
      $itm->delete();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Invoice item successfully removed!";
      $this->flags['redirect']   = "/project/invoices/overview/{$invoice->unique}";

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
      $uniqueI = $this->dispatcher->getParam("invoice","string");
      $itm     = $this->dispatcher->getParam("item","int");
      $method  = $this->dispatcher->getParam("method","string");

      if($itm)
      {
        $item = InvoiceItems::findFirst($itm);
      }

      if($method == "remove"):

      else:
        # CREATING ELEMENTS
        $element['title'] = new Text( "title" ,[
          'label' => "Invoice Title",
        ]);
        $element['text'] = new Textarea( "text" ,[
          'label' => "Description",
          'class' => "materialize-textarea"
        ]);
        $element['amount'] = new Text( "amount" ,[
          'label' => "Amount / Hours",
        ]);
        $element['price'] = new Text( "price" ,[
          'label'             => "Unit Price",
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
        $modal_action = "/project/invoices/item/new/{$uniqueI}";
        $modal_header = "Create a invoice item!";

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "modify"):
        $modal_form   = true;
        $modal_action = "/project/invoices/item/update/{$itm}";
        $modal_header = "Update Project invoice item!";

        $element['title']->setAttribute("active",true)->setAttribute("value",$item->title);
        $element['text']->setAttribute("active",true)->setAttribute("value",$item->text);
        $element['amount']->setAttribute("active",true)->setAttribute("value",$item->amount);
        $element['price']->setAttribute("active",true)->setAttribute("value",$item->price);

      # IF REQUEST IS TO DELETE POPULATE WITH VALJUE TO ELEMENT
      elseif ($method == "remove"):
        $modal_form   = true;
        $modal_action = "/project/invoices/item/delete/{$itm}";
        $modal_header = "Remove Project invoice item!";

        $modal_card = [
          "content"  => "Are you sure? The selected invoice item will me permanently removed from the invoice."
        ];

      endif;


      foreach($element as $e){$form->add($e);}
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
