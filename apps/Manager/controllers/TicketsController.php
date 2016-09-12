<?php

namespace Manager\Controllers;

use Manager\Models\Users            as Users,
    Manager\Models\Tickets          as Tickets,
    Manager\Models\TicketCategories as TicketCategories,
    Manager\Models\TicketResponses  as TicketResponses;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Hidden;

class TicketsController extends ControllerBase
{
  public function IndexAction()
  {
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
  }

  public function OverviewAction()
  {
    $this->assets->addCss("assets/manager/css/pages/profile.css")
                 ->addCss("assets/manager/css/pages/dashboard.css")
                 ->addJs("assets/manager/addons/slimscroll/jquery.slimscroll.js");

    $unique = $this->dispatcher->getParam("ticket","string");
    $user = $this->session->get($this->rhyno_token);

    $form = new Form;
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
    ->execute();

    $form->add(new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken(),
    ]));

    $this->view->me = $user;
    $this->view->form = $form;
    $this->view->ticket = $ticket[0];
    $this->view->responses = $responses;
    $this->view->pick("tickets/overview");
  }

  public function SendAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->dispatcher->getParam("ticket","int")):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "No ticket was assigned.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):
      $id      = $this->dispatcher->getParam("ticket","int");
      $ticket  = Tickets::findFirst($id);
      $user    = $this->session->get($this->rhyno_token);
      $message = $this->request->getPost("text","string");

      $response = new TicketResponses;
        $response->ticket   = $id;
        $response->uid      = $user;
        $response->text     = $message;
        $response->date     = (new \DateTime())->format("Y-m-d H:i:s");
      $response->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Message Sent!";
      $this->flags['redirect']   = "/ticket/overview/{$ticket->unique}";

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

    elseif(!$this->dispatcher->getParam("ticket","int")):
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
      $id      = $this->dispatcher->getParam("ticket","int");
      $user    = $this->session->get($this->rhyno_token);

      $ticket = Tickets::findFirst($id);
        switch ($this->dispatcher->getParam("method","string"))
        {
          case 'reopen':   $ticket->status = 2; break;
          case 'progress': $ticket->status = 3; break;
          case 'close':    $ticket->status = 4; break;
        }
      $ticket->save();

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Ticket Status Updated!";
      $this->flags['redirect']   = "/ticket/overview/{$ticket->unique}";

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
}
