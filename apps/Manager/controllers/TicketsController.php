<?php

namespace Manager\Controllers;

use Manager\Controllers\RhynoException;

use Manager\Models\Users            as Users,
    Manager\Models\Team             as Team,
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
  private $unique;
  private $rmethod;
  private $ticket;

  private $team_ticket_created_email;
  private $team_ticket_created_inner;
  private $team_ticket_response_email;
  private $team_ticket_response_inner;
  private $team_ticket_status_email;
  private $team_ticket_status_inner;
  private $client_ticket_response_email;
  private $client_ticket_response_inner;
  private $client_ticket_status_email;
  private $client_ticket_status_inner;

  public function onConstruct()
  {
    $this->unique = $this->dispatcher->getParam("ticket","string");
    $this->rmethod = $this->dispatcher->getParam("method","string");
    $this->ticket = Tickets::findFirstByUnique($this->unique);

    $this->team_ticket_created_email    = $this->configuration->team_notification->ticket_created_email;
    $this->team_ticket_created_inner    = $this->configuration->team_notification->ticket_created_inner;
    $this->team_ticket_response_email   = $this->configuration->team_notification->ticket_response_email;
    $this->team_ticket_response_inner   = $this->configuration->team_notification->ticket_response_inner;
    $this->team_ticket_status_email     = $this->configuration->team_notification->ticket_status_email;
    $this->team_ticket_status_inner     = $this->configuration->team_notification->ticket_status_inner;
    $this->client_ticket_response_email = $this->configuration->client_notification->ticket_response_email;
    $this->client_ticket_response_inner = $this->configuration->client_notification->ticket_response_inner;
    $this->client_ticket_status_email   = $this->configuration->client_notification->ticket_status_email;
    $this->client_ticket_status_inner   = $this->configuration->client_notification->ticket_status_inner;
  }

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
      ->orderBy("status=1 DESC,status=2 DESC,status=3 DESC,status=4 DESC,updated ASC")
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
      ->orderBy("status=1 DESC,status=2 DESC,status=3 DESC,status=4 DESC,updated ASC")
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

    if(!$this->request->isPost() || !$this->request->isAjax()):
      $this->flags['status'] = true ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->unique):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No ticket was assigned.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      $message = $this->request->getPost("text","string");

      $response = new TicketResponses;
        $response->ticket   = $this->ticket->_;
        $response->uid      = $this->rhyno_user->_;
        $response->text     = $message;
        $response->date     = (new \DateTime())->format("Y-m-d H:i:s");
      $response->save();

      $this->ticket->updated = (new \DateTime())->format("Y-m-d H:i:s");
      $this->ticket->save();

      if($this->rhyno_user->_ == $this->ticket->uid)
      {
        if($this->team_ticket_status_inner || $this->team_ticket_status_email)
        {
          foreach(Team::find() as $m)
          {
            ($this->team_ticket_response_inner) ? $this->NewNotification([
              "receiver" => $m->uid,
              "text"     => "A response has been made to the ticket #{$this->unique}!",
              "href"     => "{$this->rhyno_url}/ticket/overview/{$this->unique}"
            ]) : null ;

            ($this->team_ticket_response_email) ? $this->NewEmailNotification([
              "receiver" => $m->uid,
              "title"    => "A response has been made to the ticket #{$this->unique}!",
              "text"     => "You are receiving this notification because a response has been made to the ticket #{$this->unique}!",
              "href"     => "{$this->rhyno_url}/ticket/overview/{$this->unique}",
            ]) : null ;
          }
        }
      }
      else
      {
        if($this->client_ticket_response_inner || $this->client_ticket_response_email)
        {
          ($this->client_ticket_response_inner) ? $this->NewNotification([
            "receiver" => $this->ticket->uid,
            "text"     => "A response has been made to the ticket #{$this->unique}!",
            "href"     => "{$this->rhyno_url}/ticket/overview/{$this->unique}"
          ]) : null ;

          ($this->client_ticket_response_email) ? $this->NewEmailNotification([
            "receiver" => $this->ticket->uid,
            "title"    => "A response has been made to the ticket #{$this->unique}!",
            "text"     => "You are receiving this notification because a response has been made to the ticket #{$this->unique}!",
            "href"     => "{$this->rhyno_url}/ticket/overview/{$this->unique}",
          ]) : null ;
        }
      }

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Message Sent!";
      $this->flags['redirect']   = "{$this->rhyno_url}/ticket/overview/{$this->unique}";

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

    elseif(!$this->unique):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No ticket was assigned.";

    elseif(!$this->rmethod):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No method was assigned.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      switch ($this->rmethod)
      {
        case 'reopen':   $this->ticket->status = 2; $status = "reopened"; break;
        case 'progress': $this->ticket->status = 3; $status = "in progress"; break;
        case 'close':    $this->ticket->status = 4; $status = "closed"; break;
      }
      $this->ticket->updated = (new \DateTime())->format("Y-m-d H:i:s");
      $this->ticket->save();

      if($this->team_ticket_status_inner || $this->team_ticket_status_email)
      {
        foreach(Team::find() as $m)
        {
          ($this->team_ticket_status_inner) ? $this->NewNotification([
            "receiver" => $m->uid,
            "text"     => "Status of the ticket #{$this->unique} has been set to {$status}!",
            "href"     => "{$this->rhyno_url}/ticket/overview/{$this->unique}"
          ]) : null ;

          ($this->team_ticket_status_email) ? $this->NewEmailNotification([
            "receiver" => $m->uid,
            "title"    => "Status of the ticket #{$this->unique} has been updated!",
            "text"     => "You are receiving this notification because the ticket #{$this->unique} status has been set to {$status}!",
            "href"     => "{$this->rhyno_url}/ticket/overview/{$this->unique}",
          ]) : null ;
        }
      }
      if($this->client_ticket_status_inner || $this->client_ticket_status_email)
      {
        ($this->client_ticket_status_inner) ? $this->NewNotification([
          "receiver" => $this->ticket->uid,
          "text"     => "Status of the ticket #{$this->unique} has been set to {$status}!",
          "href"     => "{$this->rhyno_url}/ticket/overview/{$this->unique}"
        ]) : null ;

        ($this->client_ticket_status_email) ? $this->NewEmailNotification([
          "receiver" => $this->ticket->uid,
          "title"    => "Status of the ticket #{$this->unique} has been updated!",
          "text"     => "You are receiving this notification because the ticket #{$this->unique} status has been set to {$status}!",
          "href"     => "{$this->rhyno_url}/ticket/overview/{$this->unique}",
        ]) : null ;
      }

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Ticket Status Updated!";
      $this->flags['redirect']   = "{$this->rhyno_url}/ticket/overview/{$this->unique}";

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

    if(!$this->request->isPost() || !$this->request->isAjax()):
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

      $ticket = new Tickets;
        $ticket->unique   = $this->uniqueCode("SUP");
        $ticket->uid      = $this->rhyno_user->_;
        $ticket->title    = $this->request->getPost("title","string");
        $ticket->category = $this->request->getPost("category","int");
        $ticket->updated  = (new \DateTime())->format("Y-m-d H:i:s");
        $ticket->created  = (new \DateTime())->format("Y-m-d H:i:s");
        $ticket->status   = 1;
      if($ticket->save() && $this->request->getPost("text","string"))
      {
        $response = new TicketResponses;
          $response->ticket   = $ticket->_;
          $response->uid      = $this->rhyno_user->_;
          $response->text     = $this->request->getPost("text","string");
          $response->date     = (new \DateTime())->format("Y-m-d H:i:s");
        $response->save();
      }

      if($this->team_ticket_status_inner || $this->team_ticket_status_email)
      {
        foreach(Team::find() as $m)
        {
          ($this->team_ticket_status_inner) ? $this->NewNotification([
            "receiver" => $m->uid,
            "text"     => "New ticket created! #{$ticket->unique}",
            "href"     => "{$this->rhyno_url}/ticket/overview/{$ticket->unique}"
          ]) : null ;

          ($this->team_ticket_status_email) ? $this->NewEmailNotification([
            "receiver" => $m->uid,
            "title"    => "New ticket created! #{$ticket->unique}",
            "text"     => "You are receiving this notification because a new ticket was created #{$ticket->unique}!",
            "href"     => "{$this->rhyno_url}/ticket/overview/{$ticket->unique}",
          ]) : null ;
        }
      }

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Ticket successfully created!";
      $this->flags['redirect']   = "{$this->rhyno_url}/tickets";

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

    if(!$this->request->isPost() || !$this->request->isAjax()):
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

      $this->ticket->title    = $this->request->getPost("title","string");
      $this->ticket->category = $this->request->getPost("category","int");
      $this->ticket->updated  = (new \DateTime())->format("Y-m-d H:i:s");
      $this->ticket->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Ticket successfully updated!";
      $this->flags['redirect']   =  $this->request->getHTTPReferer();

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

    if(!$this->request->isPost() || !$this->request->isAjax()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->unique):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Please type a ticket title.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      TicketResponses::findByTicket($this->ticket->_)->delete();
      $this->ticket->delete();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Ticket successfully removed!";
      $this->flags['redirect']   = "{$this->rhyno_url}/tickets";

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

      if($this->rmethod == "cretae"):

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

      elseif($this->rmethod == "modify"):
        $element['title'] = new Text("title",[
          'label' => "Ticket Title"
        ]);

        $element['category'] = new Select("category",TicketCategories::find(["order"=>"category"]),[
          'using' => ["_","category"],
          'label' => "Category"
        ]);
      endif;

      $element['security'] = new Hidden( "security" ,[
        'name'  => $this->security->getTokenKey(),
        'value' => $this->security->getToken(),
      ]);

      # IF REQUEST IS TO CREATE JUST POPULATE WITH DEFAULT ELEMENTS
      if( $this->rmethod == "create" ):
        $modal_form   = true;
        $modal_action = "{$this->rhyno_url}/ticket/new";
        $modal_header = "Create new Ticket!";

      elseif( $this->rmethod == "modify" ):
        $modal_form   = true;
        $modal_action = "{$this->rhyno_url}/ticket/update/{$this->unique}";
        $modal_header = "Update Ticket Information!";

        $element['title']->setAttribute("active",true)->setAttribute("value",$this->ticket->title);
        $element['category']->setAttribute("active",false)->setAttribute("value",$this->ticket->category);

      elseif( $this->rmethod == "remove" ):
        $modal_form   = true;
        $modal_action = "{$this->rhyno_url}/ticket/delete/{$this->unique}";
        $modal_header = "Remove Ticket";

        $modal_card = [ "content" => "Are you sure you want to delete this ticket?" ];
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
      $body = (new Mustache)->render(file_get_contents(__DIR__."/../../../templates/modal.tpl"),[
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
