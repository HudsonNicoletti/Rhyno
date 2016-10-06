<?php

namespace Manager\Controllers;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Check,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Hidden;

class SettingsPermissionsController extends ControllerBase
{
  public function IndexAction()
  {
    $form = new Form;

    $element['members_page'] = new Check("members_page",[
      "value"   => $this->configuration->team_crud->members_page,
      "checked" => ($this->configuration->team_crud->members_page ?: null),
      "data-disabler" => "members"
    ]);
    $element['members_create'] = new Check("members_create",[
      "value"   => $this->configuration->team_crud->members_create,
      "checked" => ($this->configuration->team_crud->members_create ?: null),
      "data-disable" => "members"
    ]);
    $element['members_update'] = new Check("members_update",[
      "value"   => $this->configuration->team_crud->members_update,
      "checked" => ($this->configuration->team_crud->members_update ?: null),
      "data-disable" => "members"
    ]);
    $element['members_delete'] = new Check("members_delete",[
      "value" => $this->configuration->team_crud->members_delete,
      "checked" => ($this->configuration->team_crud->members_delete ?: null),
      "data-disable" => "members"
    ]);
    $element['tickets_page'] = new Check("tickets_page",[
      "value"   => $this->configuration->team_crud->tickets_page,
      "checked" => ($this->configuration->team_crud->tickets_page ?: null),
      "data-disabler" => "tickets"
    ]);
    $element['tickets_create'] = new Check("tickets_create",[
      "value"   => $this->configuration->team_crud->tickets_create,
      "checked" => ($this->configuration->team_crud->tickets_create ?: null),
      "data-disable" => "tickets"
    ]);
    $element['tickets_update'] = new Check("tickets_update",[
      "value"   => $this->configuration->team_crud->tickets_update,
      "checked" => ($this->configuration->team_crud->tickets_update ?: null),
      "data-disable" => "tickets"
    ]);
    $element['tickets_delete'] = new Check("tickets_delete",[
      "value"   => $this->configuration->team_crud->tickets_delete,
      "checked" => ($this->configuration->team_crud->tickets_delete ?: null),
      "data-disable" => "tickets"
    ]);
    $element['clients_page'] = new Check("clients_page",[
      "value"   => $this->configuration->team_crud->clients_page,
      "checked" => ($this->configuration->team_crud->clients_page ?: null),
      "data-disabler" => "clients"
    ]);
    $element['clients_create'] = new Check("clients_create",[
      "value"   => $this->configuration->team_crud->clients_create,
      "checked" => ($this->configuration->team_crud->clients_create ?: null),
      "data-disable" => "clients"
    ]);
    $element['clients_update'] = new Check("clients_update",[
      "value"   => $this->configuration->team_crud->clients_update,
      "checked" => ($this->configuration->team_crud->clients_update ?: null),
      "data-disable" => "clients"
    ]);
    $element['clients_delete'] = new Check("clients_delete",[
      "value"   => $this->configuration->team_crud->clients_delete,
      "checked" => ($this->configuration->team_crud->clients_delete ?: null),
      "data-disable" => "clients"
    ]);
    $element['projects_page'] = new Check("projects_page",[
      "value"   => $this->configuration->team_crud->projects_page,
      "checked" => ($this->configuration->team_crud->projects_page ?: null),
      "data-disabler" => "projects"
    ]);
    $element['projects_create'] = new Check("projects_create",[
      "value"   => $this->configuration->team_crud->projects_create,
      "checked" => ($this->configuration->team_crud->projects_create ?: null),
      "data-disable" => "projects"
    ]);
    $element['projects_update'] = new Check("projects_update",[
      "value"   => $this->configuration->team_crud->projects_update,
      "checked" => ($this->configuration->team_crud->projects_update ?: null),
      "data-disable" => "projects"
    ]);
    $element['projects_delete'] = new Check("projects_delete",[
      "value"   => $this->configuration->team_crud->projects_delete,
      "checked" => ($this->configuration->team_crud->projects_delete ?: null),
      "data-disable" => "projects"
    ]);
    $element['projecttasks_page'] = new Check("projecttasks_page",[
      "value"   => $this->configuration->team_crud->projecttasks_page,
      "checked" => ($this->configuration->team_crud->projecttasks_page ?: null),
      "data-disabler" => "projecttasks"
    ]);
    $element['projecttasks_create'] = new Check("projecttasks_create",[
      "value"   => $this->configuration->team_crud->projecttasks_create,
      "checked" => ($this->configuration->team_crud->projecttasks_create ?: null),
      "data-disable" => "projecttasks"
    ]);
    $element['projecttasks_update'] = new Check("projecttasks_update",[
      "value"   => $this->configuration->team_crud->projecttasks_update,
      "checked" => ($this->configuration->team_crud->projecttasks_update ?: null),
      "data-disable" => "projecttasks"
    ]);
    $element['projecttasks_delete'] = new Check("projecttasks_delete",[
      "value"   => $this->configuration->team_crud->projecttasks_delete,
      "checked" => ($this->configuration->team_crud->projecttasks_delete ?: null),
      "data-disable" => "projecttasks"
    ]);
    $element['projectfiles_page'] = new Check("projectfiles_page",[
      "value"   => $this->configuration->team_crud->projectfiles_page,
      "checked" => ($this->configuration->team_crud->projectfiles_page ?: null),
      "data-disabler" => "projectfiles"
    ]);
    $element['projectfiles_create']     = new Check("projectfiles_create",[
      "value" => $this->configuration->team_crud->projectfiles_create,
      "checked" => ($this->configuration->team_crud->projectfiles_create ?: null),
      "data-disable" => "projectfiles"
    ]);
    $element['projectfiles_delete']     = new Check("projectfiles_delete",[
      "value" => $this->configuration->team_crud->projectfiles_delete,
      "checked" => ($this->configuration->team_crud->projectfiles_delete ?: null),
      "data-disable" => "projectfiles"
    ]);
    $element['projectrequests_page']    = new Check("projectrequests_page",[
      "value" => $this->configuration->team_crud->projectrequests_page,
      "checked" => ($this->configuration->team_crud->projectrequests_page ?: null),
      "data-disabler" => "projectrequests"
    ]);
    $element['projectrequests_delete']  = new Check("projectrequests_delete",[
      "value" => $this->configuration->team_crud->projectrequests_delete,
      "checked" => ($this->configuration->team_crud->projectrequests_delete ?: null),
      "data-disable" => "projectrequests"
    ]);
    $element['projectestimates_page']   = new Check("projectestimates_page",[
      "value" => $this->configuration->team_crud->projectestimates_page,
      "checked" => ($this->configuration->team_crud->projectestimates_page ?: null),
      "data-disabler" => "projectestimates"
    ]);
    $element['projectestimates_send']   = new Check("projectestimates_send",[
      "value" => $this->configuration->team_crud->projectestimates_send,
      "checked" => ($this->configuration->team_crud->projectestimates_send ?: null),
      "data-disable" => "projectestimates"
    ]);
    $element['projectestimates_create'] = new Check("projectestimates_create",[
      "value" => $this->configuration->team_crud->projectestimates_create,
      "checked" => ($this->configuration->team_crud->projectestimates_create ?: null),
      "data-disable" => "projectestimates"
    ]);
    $element['projectestimates_update'] = new Check("projectestimates_update",[
      "value" => $this->configuration->team_crud->projectestimates_update,
      "checked" => ($this->configuration->team_crud->projectestimates_update ?: null),
      "data-disable" => "projectestimates"
    ]);
    $element['projectestimates_delete'] = new Check("projectestimates_delete",[
      "value" => $this->configuration->team_crud->projectestimates_delete,
      "checked" => ($this->configuration->team_crud->projectestimates_delete ?: null),
      "data-disable" => "projectestimates"
    ]);
    $element['projectinvoices_page']    = new Check("projectinvoices_page",[
      "value" => $this->configuration->team_crud->projectinvoices_page,
      "checked" => ($this->configuration->team_crud->projectinvoices_page ?: null),
      "data-disabler" => "projectinvoices"
    ]);
    $element['projectinvoices_create']  = new Check("projectinvoices_create",[
      "value" => $this->configuration->team_crud->projectinvoices_create,
      "checked" => ($this->configuration->team_crud->projectinvoices_create ?: null),
      "data-disable" => "projectinvoices"
    ]);
    $element['projectinvoices_update']  = new Check("projectinvoices_update",[
      "value" => $this->configuration->team_crud->projectinvoices_update,
      "checked" => ($this->configuration->team_crud->projectinvoices_update ?: null),
      "data-disable" => "projectinvoices"
    ]);
    $element['projectinvoices_delete']  = new Check("projectinvoices_delete",[
      "value" => $this->configuration->team_crud->projectinvoices_delete,
      "checked" => ($this->configuration->team_crud->projectinvoices_delete ?: null),
      "data-disable" => "projectinvoices"
    ]);
    $element['projectpayments_page'] = new Check("projectpayments_page",[
      "value" => $this->configuration->team_crud->projectpayments_page,
      "checked" => ($this->configuration->team_crud->projectpayments_page ?: null),
      "data-disabler" => "projectpayments"
    ]);
    $element['projectpayments_create']  = new Check("projectpayments_create",[
      "value" => $this->configuration->team_crud->projectpayments_create,
      "checked" => ($this->configuration->team_crud->projectpayments_create ?: null),
      "data-disable" => "projectpayments"
    ]);
    $element['projectpayments_delete']  = new Check("projectpayments_delete",[
      "value" => $this->configuration->team_crud->projectpayments_delete,
      "checked" => ($this->configuration->team_crud->projectpayments_delete ?: null),
      "data-disable" => "projectpayments"
    ]);

    $element['security'] = new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken()
    ]);

    foreach($element as $e){ $form->add($e); }

    $this->view->form = $form;
    $this->view->pick("settings/permissions");
  }

  public function SaveAction()
  {
    $this->response->setContentType("application/json");

    if(!$this->request->isPost() || !$this->request->isAjax()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid Method.";

    elseif(!$this->security->checkToken()):
      $this->flags['status'] = false ;
      $this->flags['toast']  = "error";
      $this->flags['title']  = "Invalid CSRF Token.";
    endif;

    if($this->flags['status']):

      if($this->dispatcher->getParam("method","string") == "members"):
        $parameters = [
          "members_page"             => ($this->request->getPost("members_page")            == 1 ? "true" : "false" ),
          "members_create"           => ($this->request->getPost("members_create")          == 1 ? "true" : "false" ),
          "members_update"           => ($this->request->getPost("members_update")          == 1 ? "true" : "false" ),
          "members_delete"           => ($this->request->getPost("members_delete")          == 1 ? "true" : "false" ),
          "tickets_page"             => ($this->request->getPost("tickets_page")            == 1 ? "true" : "false" ),
          "tickets_create"           => ($this->request->getPost("tickets_create")          == 1 ? "true" : "false" ),
          "tickets_update"           => ($this->request->getPost("tickets_update")          == 1 ? "true" : "false" ),
          "tickets_delete"           => ($this->request->getPost("tickets_delete")          == 1 ? "true" : "false" ),
          "clients_page"             => ($this->request->getPost("clients_page")            == 1 ? "true" : "false" ),
          "clients_create"           => ($this->request->getPost("clients_create")          == 1 ? "true" : "false" ),
          "clients_update"           => ($this->request->getPost("clients_update")          == 1 ? "true" : "false" ),
          "clients_delete"           => ($this->request->getPost("clients_delete")          == 1 ? "true" : "false" ),
          "projects_page"            => ($this->request->getPost("projects_page")           == 1 ? "true" : "false" ),
          "projects_create"          => ($this->request->getPost("projects_create")         == 1 ? "true" : "false" ),
          "projects_update"          => ($this->request->getPost("projects_update")         == 1 ? "true" : "false" ),
          "projects_delete"          => ($this->request->getPost("projects_delete")         == 1 ? "true" : "false" ),
          "projecttasks_page"        => ($this->request->getPost("projecttasks_page")       == 1 ? "true" : "false" ),
          "projecttasks_create"      => ($this->request->getPost("projecttasks_create")     == 1 ? "true" : "false" ),
          "projecttasks_update"      => ($this->request->getPost("projecttasks_update")     == 1 ? "true" : "false" ),
          "projecttasks_delete"      => ($this->request->getPost("projecttasks_delete")     == 1 ? "true" : "false" ),
          "projectfiles_page"        => ($this->request->getPost("projectfiles_page")       == 1 ? "true" : "false" ),
          "projectfiles_create"      => ($this->request->getPost("projectfiles_create")     == 1 ? "true" : "false" ),
          "projectfiles_delete"      => ($this->request->getPost("projectfiles_delete")     == 1 ? "true" : "false" ),
          "projectrequests_page"     => ($this->request->getPost("projectrequests_page")    == 1 ? "true" : "false" ),
          "projectrequests_delete"   => ($this->request->getPost("projectrequests_delete")  == 1 ? "true" : "false" ),
          "projectestimates_page"    => ($this->request->getPost("projectestimates_page")   == 1 ? "true" : "false" ),
          "projectestimates_send"    => ($this->request->getPost("projectestimates_send")   == 1 ? "true" : "false" ),
          "projectestimates_create"  => ($this->request->getPost("projectestimates_create") == 1 ? "true" : "false" ),
          "projectestimates_update"  => ($this->request->getPost("projectestimates_update") == 1 ? "true" : "false" ),
          "projectestimates_delete"  => ($this->request->getPost("projectestimates_delete") == 1 ? "true" : "false" ),
          "projectinvoices_page"     => ($this->request->getPost("projectinvoices_page")    == 1 ? "true" : "false" ),
          "projectinvoices_create"   => ($this->request->getPost("projectinvoices_create")  == 1 ? "true" : "false" ),
          "projectinvoices_update"   => ($this->request->getPost("projectinvoices_update")  == 1 ? "true" : "false" ),
          "projectinvoices_delete"   => ($this->request->getPost("projectinvoices_delete")  == 1 ? "true" : "false" ),
          "projectpayments_page"     => ($this->request->getPost("projectpayments_page")    == 1 ? "true" : "false" ),
          "projectpayments_create"   => ($this->request->getPost("projectpayments_create")  == 1 ? "true" : "false" ),
          "projectpayments_delete"   => ($this->request->getPost("projectpayments_delete")  == 1 ? "true" : "false" ),
        ];
      elseif($this->dispatcher->getParam("method","string") == "clients"):
        $parameters = [
          "clienttickets_page"      => ($this->request->getPost("clienttickets_page")   == 1 ? "true" : "false" ),
          "clienttickets_create"    => ($this->request->getPost("clienttickets_create") == 1 ? "true" : "false" ),
          "clienttickets_update"    => ($this->request->getPost("clienttickets_update") == 1 ? "true" : "false" ),
          "clienttickets_delete"    => ($this->request->getPost("clienttickets_delete") == 1 ? "true" : "false" ),
        ];
      endif;

      $this->UpdateConfigFile($parameters);

      $this->flags['toast']      = "success";
      $this->flags['title']      = "Permissions Updated!";
      $this->flags['redirect']   = "/settings/permissions";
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
