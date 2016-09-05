<?php

namespace Manager\Controllers;

use Mustache_Engine as Mustache;

use Manager\Models\Logs     as Logs,
    Manager\Models\Team     as Team,
    Manager\Models\Users    as Users,
    Manager\Models\Clients  as Clients;

use Phalcon\Mvc\Controller;

class ControllerBase extends Controller
{
  protected $rhino_token;
  protected $rhino_id;
  protected $rhino_date;
  protected $rhino_datetime;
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
         ->addJs("assets/manager/addons/Materialize/extras/noUiSlider/nouislider.js")
         ->addJs("assets/manager/addons/amcharts3/amcharts/amcharts.js")
         ->addJs("assets/manager/addons/amcharts3/amcharts/themes/light.js")
         ->addJs("assets/manager/addons/amcharts3/amcharts/pie.js")
         ->addJs('assets/manager/js/main.js');

    #    SETS SESSION TOKENS GLOBALY ACCESSABLE
    $this->rhino_token = $this->configuration->app->token;
    $this->rhino_id    = $this->session->get($this->rhino_token);
    $this->rhino_date  = $this->configuration->app->date_format;
    $this->rhino_datetime  = $this->configuration->app->datetime_format;

    if($this->session->has($this->rhino_token))
    {
      if($this->router->getControllerName() == 'login'):
        return $this->response->redirect("/index");
      endif;

      $id   = $this->session->get($this->rhino_token);
      $user = Users::findFirst($id);
      $info = ( $user->permission == $this->permissions->client ? Clients::findFirstByUid($id) : Team::findFirstByUid($id) );
      $cont = $this->dispatcher->getControllerName();

      # Define as TeamController
      $team = ["team","departments"];
      $proj = ["projects","projectcategories","projectfiles","projectinvoices"];
      $sett = ["settings","settingsadministrators","settingspermissions","settingsnotifications","settingspayments","settingsemail","settingsserver"];
      $fina = ["finance","estimates","invoices"];

      if($user->permission >= $this->permissions->admin)
      {
        $nav = [
          ["active"=> ($cont === "index"),          "href" => "/",         "label" => "Dashboard"],
          ["active"=> ($cont === "tasks"),          "href" => "/tasks",    "label" => "My Tasks" ],
          ["active"=> ($cont === "tickets"),        "href" => "/tickets",  "label" => "Tickets"  ],
          ["active"=> (in_array($cont,$team,true)), "href" => "/team",     "label" => "Team"     ],
          ["active"=> ($cont === "clients"),        "href" => "/clients",  "label" => "Clients"  ],
          ["active"=> (in_array($cont,$proj,true)), "href" => "/projects", "label" => "Projects" ],
          ["active"=> (in_array($cont,$fina,true)), "href" => "/finance",  "label" => "Finance"  ],
          ["active"=> (in_array($cont,$sett,true)), "href" => "/settings", "label" => "Settings" ],
        ];
      }
      elseif($user->permission == $this->permissions->team)
      {
        $nav = [
          ["active"=> ($cont === "index"),          "href" => "/",         "label" => "Dashboard"],
          ["active"=> ($cont === "tasks"),          "href" => "/tasks",    "label" => "My Tasks" ],
          ["active"=> ($cont === "tickets"),        "href" => "/tickets",  "label" => "Tickets"  ],
          ["active"=> ($cont === "clients"),        "href" => "/clients",  "label" => "Clients"  ],
          ["active"=> (in_array($cont,$proj,true)), "href" => "/projects", "label" => "Projects" ],
        ];
      }
      elseif($user->permission <= $this->permissions->client)
      {
        $nav = [
          ["active"=> ($cont === "index"),          "href" => "/",         "label" => "Dashboard"  ],
          ["active"=> ($cont === "tickets"),        "href" => "/tickets",  "label" => "Tickets"    ],
          ["active"=> ($cont === "projects"),       "href" => "/projects", "label" => "My Projects"],
          ["active"=> (in_array($cont,$fina,true)), "href" => "/finance",  "label" => "Finance"    ],
        ];
      }

      $this->view->user = $user;
      $this->view->info = $info;
      $this->view->date_format = $this->configuration->app->date_format;
      $this->view->navigation  = (new Mustache)->render(file_get_contents($_SERVER['DOCUMENT_ROOT']."/templates/navigation.tpl"),[ 'nav' => $nav ]);
    }
    else
    {
      if($this->router->getControllerName() != 'login'):
        return $this->response->redirect("/login");
      endif;
    }
  }

  protected function URLGenerator($str)
  {
    setlocale(LC_ALL, 'en_US.UTF8');
    $clean = iconv('UTF-8', 'ASCII//TRANSLIT', $str);
    $clean = preg_replace("/[^a-zA-Z0-9\/_| -]/", '', $clean);
    $clean = strtolower(trim($clean, '-'));
    $clean = preg_replace("/[\/_| -]+/", '-', $clean);

    return $clean;
  }

  protected function isEmail($str)
  {
    return preg_match("/^[_\.0-9a-zA-Z-]+@([0-9a-zA-Z][0-9a-zA-Z-]+\.)+[a-zA-Z]{2,6}$/i", $str );
  }

  protected function uniqueCode($prefix = null, $limit = 10)
  {
    $limit = ($prefix ? $limit - strlen($prefix) : $limit);
    return $prefix.str_shuffle(substr(round(time().uniqid()), 0, $limit));
  }

  protected function payMethod(string $method)
  {
    switch($method)
    {
      case 'cash':   return 1 ; break;
      case 'paypal': return 2 ; break;
      case 'stripe': return 3 ; break;
      default: return 1 ; break;
    }
  }

  protected function logManager($action,$desc,$project = null)
  {
    $log = new Logs;
      $log->user        = $this->session->get($this->rhino_token);
      $log->project     = $project;
      $log->action      = $action;
      $log->date        = (new \DateTime())->format("Y-m-d H:i:s");
      $log->description = $desc;
    return ($log->save() ? true : false);
  }
}
