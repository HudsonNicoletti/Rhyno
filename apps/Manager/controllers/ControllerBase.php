<?php

namespace Manager\Controllers;

use Api\Misc\ApiFunctions          as ApiFunctions;

use Manager\Models\Team            as Team,
    Manager\Models\Users           as Users,
    Manager\Models\Clients         as Clients;

use Phalcon\Mvc\Controller;

class ControllerBase extends Controller
{
  protected $rhyno_url;
  protected $rhyno_token;
  protected $rhyno_id;
  protected $rhyno_date;
  protected $rhyno_datetime;
  protected $rhyno_user;
  protected $rhyno_user_info;
  protected $flags = [
    "data" => false
  ];

  public function Initialize()
  {
    $this->assets
         ->addCss('assets/manager/styles/main.css');

    $this->assets
         ->addJs('assets/manager/js/jquery.min.js')
         ->addJs('assets/manager/js/materialize.min.js')
         ->addJs('assets/manager/js/main.js');

    $ApiFunctions = new ApiFunctions;

    #    SETS SESSION TOKENS GLOBALY ACCESSABLE
    $this->rhyno_url      = $this->url->getStatic();
    $this->rhyno_token    = $this->app->data->token;
    $this->rhyno_id       = $this->session->get($this->rhyno_token);
    $this->rhyno_date     = $this->app->data->date_format;
    $this->rhyno_datetime = $this->app->data->datetime_format;

    $current_session = $ApiFunctions->HandleSession();

    if($current_session)
    {
      # SET User data
      $user = Users::findFirst($current_session);
      $this->rhyno_user = $user;

      # set team or client info
      switch ($this->rhyno_user->permission)
      {
        case $this->permissions->client:
          $info = Clients::findFirstByUid($this->rhyno_user->_);
        break;
        case $this->permissions->team:
          $info = Team::findFirstByUid($this->rhyno_user->_);
        break;
        case $this->permissions->admin:
          $info = Team::findFirstByUid($this->rhyno_user->_);
        break;
      }
      $this->rhyno_user_info = $info;

      # handle navigation
      $this->view->nav = $ApiFunctions->HandleNavigation($this->rhyno_user->permission);
    }

    $this->view->date_format  = $this->app->data->date_format;
    $this->view->logo         = $this->app->data->logo;
    $this->view->pagetitle    = $this->app->data->title;
    $this->view->staticUrl    = $this->rhyno_url;
  }

}
