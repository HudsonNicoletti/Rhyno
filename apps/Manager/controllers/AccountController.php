<?php

namespace Manager\Controllers;

use Manager\Controllers\RhynoException;

use Manager\Models\Users       as Users,
    Manager\Models\Clients     as Clients,
    Manager\Models\Currencies  as Currencies,
    Manager\Models\Team        as Team;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\File,
    Phalcon\Forms\Element\Hidden;

class AccountController extends ControllerBase
{
  public function IndexAction()
  {
    $this->assets->addCss("assets/manager/css/pages/profile.css");
    $form = new Form;

    $element['currency'] = new Select( "currency" , Currencies::find(["order"=>"code asc"]) ,[
      'using' => ['_','code'],
      'class' => "validate",
    ]);

    $element['security'] = new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken(),
    ]);

    # SELECT VIEW
    if($this->rhyno_user->permission >= $this->permissions->team):

      $member = Team::query()
      ->columns([
        "Manager\Models\Team.name",
        "Manager\Models\Team.image",
        "Manager\Models\Team.phone",
        "Manager\Models\Users.email",
        "Manager\Models\Users.username",
      ])
      ->innerJoin("Manager\Models\Users","Manager\Models\Team.uid = Manager\Models\Users._")
      ->where("Manager\Models\Team.uid = :user:")
      ->bind([
        "user" => $this->rhyno_user->_
      ])
      ->execute();

      $this->view->member = $member[0];
      $this->view->pick("account/member");

    elseif($this->rhyno_user->permission <= $this->permissions->client):

      $client = Clients::query()
      ->columns([
        'Manager\Models\Clients._',
        'Manager\Models\Clients.name',
        'Manager\Models\Clients.phone',
        'Manager\Models\Clients.domain',
        'Manager\Models\Clients.image',
        'Manager\Models\Clients.company',
        'Manager\Models\Clients.role',
        'Manager\Models\Clients.address',
        'Manager\Models\Clients.country',
        'Manager\Models\Clients.zip',
        'Manager\Models\Clients.currency',
        'Manager\Models\Clients.city',
        'Manager\Models\Clients.state',
        'Manager\Models\Clients.vat',
        'Manager\Models\Users.username',
        'Manager\Models\Users.email',
      ])
      ->innerJoin('Manager\Models\Users', 'Manager\Models\Users._ = Manager\Models\Clients.uid')
      ->where("Manager\Models\Clients.uid = :user: ")
      ->bind([
        "user" => $this->rhyno_user->_
      ])
      ->execute();

      $element['currency']->setAttribute("value",$client[0]->currency);

      $this->view->client = $client[0];
      $this->view->pick("account/client");
    endif;

    foreach($element as $e){ $form->add($e); }
    $this->view->form = $form;
  }

}
