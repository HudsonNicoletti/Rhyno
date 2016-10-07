<?php

namespace Manager\Controllers;

use Manager\Models\Users            as Users,
    Manager\Models\Clients          as Clients,
    Manager\Models\Projects         as Projects,
    Manager\Models\Tickets          as Tickets,
    Manager\Models\TicketCategories as TicketCategories,
    Manager\Models\TicketResponses  as TicketResponses;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Hidden;

class TicketsController extends ControllerBase
{
  public function IndexAction()
  {
    switch($this->rhyno_user->permission)
    {
      case $this->permissions->admin:
        $this->view->pick("tickets/admin/index");
      break;
      case $this->permissions->team:
        if($this->configuration->team_crud->tickets_page)
        {
          $this->view->pick("tickets/team/index");
          $this->view->crud = $this->configuration->team_crud;
        }
        else
        {
          $this->permissionHandler("admin");
        }
      break;
      case $this->permissions->client:
        if($this->configuration->client_crud->tickets_page)
        {
          $this->view->pick("tickets/client/index");
          $this->view->crud = $this->configuration->client_crud;
        }
        else
        {
          $this->permissionHandler("team");
        }
      break;
    }

    if($this->rhyno_user->permission >= $this->permissions->team):
      $tickets = Tickets::query()
      ->columns([
        'Manager\Models\Tickets._',
        'Manager\Models\Tickets.unique',
        'Manager\Models\Tickets.title',
        'Manager\Models\Tickets.updated',
        'Manager\Models\Tickets.status',
        'Manager\Models\TicketCategories.category',
        'Manager\Models\Clients.name',
        'Manager\Models\Clients.image',
        'Manager\Models\Clients.company',
      ])
      ->innerJoin('Manager\Models\TicketCategories', 'Manager\Models\Tickets.category = Manager\Models\TicketCategories._')
      ->innerJoin('Manager\Models\Clients', 'Manager\Models\Clients.uid = Manager\Models\Tickets.uid')
      ->execute();

      $this->view->tickets = $tickets;

    elseif($this->rhyno_user->permission <= $this->permissions->client):
      $tickets = Tickets::query()
      ->columns([
        'Manager\Models\Tickets._',
        'Manager\Models\Tickets.unique',
        'Manager\Models\Tickets.title',
        'Manager\Models\Tickets.updated',
        'Manager\Models\Tickets.status',
        'Manager\Models\TicketCategories.category',
      ])
      ->innerJoin('Manager\Models\TicketCategories', 'Manager\Models\Tickets.category = Manager\Models\TicketCategories._')
      ->where("Manager\Models\Tickets.uid = :client:")
      ->bind([
        "client" => $this->rhyno_user->_
      ])
      ->execute();

      $this->view->tickets = $tickets;
    endif;
  }

  public function OverviewAction()
  {
    switch($this->rhyno_user->permission)
    {
      case $this->permissions->admin:
        $this->view->pick("tickets/admin/overview");
      break;
      case $this->permissions->team:
        if($this->configuration->team_crud->tickets_page)
        {
          $this->view->pick("tickets/team/overview");
          $this->view->crud = $this->configuration->team_crud;
        }
        else
        {
          $this->permissionHandler("admin");
        }
      break;
      case $this->permissions->client:
        if($this->configuration->client_crud->tickets_page)
        {
          $this->view->pick("tickets/client/overview");
          $this->view->crud = $this->configuration->client_crud;
        }
        else
        {
          $this->permissionHandler("team");
        }
      break;
    }

    $this->assets->addCss("assets/manager/css/pages/profile.css")
                 ->addCss("assets/manager/css/pages/dashboard.css")
                 ->addJs("assets/manager/addons/slimscroll/jquery.slimscroll.js");

    $unique = $this->dispatcher->getParam("ticket","string");

    $ticket = Tickets::query()
    ->columns([
      'Manager\Models\Tickets._',
      'Manager\Models\Tickets.unique',
      'Manager\Models\Tickets.title',
      'Manager\Models\Tickets.updated',
      'Manager\Models\Tickets.created',
      'Manager\Models\Tickets.status',
      'Manager\Models\TicketCategories.category',
      'Manager\Models\Clients.name',
      'Manager\Models\Clients.image',
      'Manager\Models\Clients.company',
      'Manager\Models\Clients.role',
      'Manager\Models\Clients.domain',
      'Manager\Models\Clients.phone',
      'Manager\Models\Clients.vat',
      'Manager\Models\Clients.address',
      'Manager\Models\Clients.zip',
      'Manager\Models\Clients.city',
      'Manager\Models\Clients.state',
      'Manager\Models\Clients.country',
      'Manager\Models\Users.email',
    ])
    ->innerJoin('Manager\Models\TicketCategories', 'Manager\Models\Tickets.category = Manager\Models\TicketCategories._')
    ->innerJoin('Manager\Models\Clients', 'Manager\Models\Clients.uid = Manager\Models\Tickets.uid')
    ->innerJoin('Manager\Models\Users', 'Manager\Models\Tickets.uid = Manager\Models\Users._')
    ->where("Manager\Models\Tickets.unique = :unique:")
    ->bind([
      "unique" => $unique
    ])
    ->execute();

    $responses = TicketResponses::query()
    ->columns([
      'Manager\Models\TicketResponses._',
      'Manager\Models\TicketResponses.text',
      'Manager\Models\TicketResponses.date',
      'Manager\Models\TicketResponses.uid as user',
      'COALESCE(Manager\Models\Clients.name, Manager\Models\Team.name) as name',
      'COALESCE(Manager\Models\Clients.image, Manager\Models\Team.image) as image',
    ])
    ->leftJoin('Manager\Models\Clients', 'Manager\Models\Clients.uid = Manager\Models\TicketResponses.uid')
    ->leftJoin('Manager\Models\Team', 'Manager\Models\Team.uid = Manager\Models\TicketResponses.uid')
    ->where("Manager\Models\TicketResponses.ticket = :ticket:")
    ->bind([
      "ticket" => $ticket[0]->_
    ])
    ->orderBy("Manager\Models\TicketResponses.date ASC")
    ->execute();

    $form = new Form;
    $form->add(new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken(),
    ]));

    $this->view->me = $this->rhyno_user->_;
    $this->view->form = $form;
    $this->view->ticket = $ticket[0];
    $this->view->responses = $responses;
  }

  public function SendAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->dispatcher->getParam("ticket","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No ticket was assigned.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):
      $unique  = $this->dispatcher->getParam("ticket","string");
      $ticket  = Tickets::findFirstByUnique($unique);
      $user    = $this->session->get($this->rhyno_token);
      $message = $this->request->getPost("text","string");

      $response = new TicketResponses;
        $response->ticket   = $ticket->_;
        $response->uid      = $user;
        $response->text     = $message;
        $response->date     = (new \DateTime())->format("Y-m-d H:i:s");
      $response->save();

      $ticket->updated = (new \DateTime())->format("Y-m-d H:i:s");
      $ticket->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Message Sent!";
      $this->flags['redirect']   = "/ticket/overview/{$unique}";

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

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->dispatcher->getParam("ticket","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No ticket was assigned.";

    elseif(!$this->dispatcher->getParam("method","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No method was assigned.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):
      $unique  = $this->dispatcher->getParam("ticket","string");
      $user    = $this->session->get($this->rhyno_token);

      $ticket = Tickets::findFirstByUnique($unique);
        switch ($this->dispatcher->getParam("method","string"))
        {
          case 'reopen':   $ticket->status = 2; break;
          case 'progress': $ticket->status = 3; break;
          case 'close':    $ticket->status = 4; break;
        }
        $ticket->updated = (new \DateTime())->format("Y-m-d H:i:s");
      $ticket->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Ticket Status Updated!";
      $this->flags['redirect']   = "/ticket/overview/{$unique}";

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

  public function NewAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->request->getPost("title","string")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please type a ticket title.";

    elseif(!$this->request->getPost("category","int")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please select a category.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $user = $this->session->get($this->rhyno_token);;

      $ticket = new Tickets;
        $ticket->unique   = $this->uniqueCode("SUP");
        $ticket->uid      = $user;
        $ticket->title    = $this->request->getPost("title","string");
        $ticket->category = $this->request->getPost("category","int");
        $ticket->updated  = (new \DateTime())->format("Y-m-d H:i:s");
        $ticket->created  = (new \DateTime())->format("Y-m-d H:i:s");
        $ticket->status   = 1;
      if($ticket->save() && $this->request->getPost("text","string"))
      {
        $response = new TicketResponses;
          $response->ticket   = $ticket->_;
          $response->uid      = $user;
          $response->text     = $this->request->getPost("text","string");
          $response->date     = (new \DateTime())->format("Y-m-d H:i:s");
        $response->save();
      }

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Ticket successfully created!";
      $this->flags['redirect']   = "/tickets";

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
      $client = Clients::findFirstByUid($this->session->get($this->rhyno_token));
      $method = $this->dispatcher->getParam("method","string");

      $element['title'] = new Text("title",[
        'label' => "Ticket Title"
      ]);

      $element['text'] = new Textarea("text",[
        'class' => "materialize-textarea",
        'label' => "Ticket Message"
      ]);

      $element['category'] = new Select("category",TicketCategories::find(["order"=>"category"]),[
        'using' => ["_","category"],
        'label' => "Category"
      ]);

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken(),
      ]);

      # IF REQUEST IS TO CREATE JUST POPULATE WITH DEFAULT ELEMENTS
      if( $method == "create" ):
        $modal_form   = true;
        $modal_action = "/tickets/new";
        $modal_header = "Create new Ticket!";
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
