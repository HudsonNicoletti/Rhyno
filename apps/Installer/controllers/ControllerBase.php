<?php

namespace Installer\Controllers;

use Mustache_Engine as Mustache;

use Phalcon\Mvc\Controller;

class ControllerBase extends Controller
{
  protected $rhyno_url;
  protected $rhyno_token;
  protected $rhyno_date;
  protected $rhyno_datetime;
  protected $flags = [
    "status"    =>  true,
    "toast"     =>  "default",
    "title"     =>  null,
    "redirect"  =>  false,
    "time"      =>  2200
  ];

  public function Initialize()
  {
    $this->assets
         ->addCss('assets/manager/addons/Materialize/dist/css/materialize.css')
         ->addCss('assets/manager/addons/font-awesome/css/font-awesome.css')
         ->addCss('assets/manager/addons/code-prettify/src/prettify.css')
         ->addCss('assets/manager/css/admin.css')
         ->addCss('assets/manager/css/custom.css')
         ->addCss('assets/manager/css/themes/light.css')
         ->addCss('assets/manager/css/themes/main/materialize-red.css')
         ->addCss('assets/manager/css/themes/alternative/red.css')
         ->addCss("assets/manager/addons/Materialize/extras/noUiSlider/nouislider.css");

    $this->assets
         ->addJs('assets/manager/addons/jquery/dist/jquery.js')
         ->addJs('assets/manager/addons/Materialize/dist/js/materialize.js')
         ->addJs('assets/manager/addons/code-prettify/src/prettify.js')
         ->addJs('assets/manager/js/main.js');

   #    SETS SESSION TOKENS GLOBALY ACCESSABLE
   $this->rhyno_url      = rtrim($this->url->getStatic(),'/');
   $this->rhyno_token    = $this->configuration->app->token;

   $this->rhyno_date     = $this->configuration->app->date_format;
   $this->rhyno_datetime = $this->configuration->app->datetime_format;

   $this->view->logo      = $this->configuration->app->logo;
   $this->view->pagetitle = $this->configuration->app->title;
   $this->view->staticUrl = $this->rhyno_url;
  }
}
