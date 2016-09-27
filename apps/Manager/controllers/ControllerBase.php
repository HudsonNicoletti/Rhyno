<?php

namespace Manager\Controllers;

use Mustache_Engine as Mustache;

use Manager\Models\Logs            as Logs,
    Manager\Models\Team            as Team,
    Manager\Models\Users           as Users,
    Manager\Models\Clients         as Clients,
    Manager\Models\Currencies      as Currencies,
    Manager\Models\Projects        as Projects,
    Manager\Models\ProjectInvoices as ProjectInvoices,
    Manager\Models\InvoicePayments as InvoicePayments,
    Manager\Models\InvoiceItems    as InvoiceItems;

use Phalcon\Mvc\Controller;

class ControllerBase extends Controller
{
  protected $rhyno_token;
  protected $rhyno_id;
  protected $rhyno_date;
  protected $rhyno_datetime;
  protected $rhyno_user;
  protected $rhyno_user_info;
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
    $this->rhyno_token    = $this->configuration->app->token;
    $this->rhyno_id       = $this->session->get($this->rhyno_token);
    $this->rhyno_date     = $this->configuration->app->date_format;
    $this->rhyno_datetime = $this->configuration->app->datetime_format;

    if($this->session->has($this->rhyno_token))
    {
      if($this->router->getControllerName() == 'login'):
        return $this->response->redirect("/index");
      endif;

      $id   = $this->session->get($this->rhyno_token);
      $user = Users::findFirst($id);

      # SET User data
      $this->rhyno_user = $user;

      $info = ( $this->rhyno_user->permission <= $this->permissions->client ) ? Clients::findFirstByUid($this->rhyno_user->_) : Team::findFirstByUid($this->rhyno_user->_);

      # set team or client info
      $this->rhyno_user_info = $info;

      $cont = $this->dispatcher->getControllerName();
      # Define as TeamController
      $team = ["team","departments"];
      $proj = ["projects","projectcategories","projectfiles","projectinvoices","projectestimates"];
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

    $this->view->pagetitle = $this->configuration->app->title;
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

    return $prefix.str_shuffle(substr(md5(round(time().uniqid())), 0, $limit));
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
      $log->user        = $this->session->get($this->rhyno_token);
      $log->project     = $project;
      $log->action      = $action;
      $log->date        = (new \DateTime())->format("Y-m-d H:i:s");
      $log->description = $desc;
    return ($log->save() ? true : false);
  }

  protected function VerifyInvoices($unique)
  {
    $status  = 1;
    $project = Projects::findFirstByUnique($unique);
    // 1 Pending
    // 2 Partially Paid
    // 3 Paid
    // 4 Overdue
    // 5 Canceled
    #  SELECT ALL INVOICES AND IGNORE Canceled AND Paid
    $invoices = ProjectInvoices::query()
    ->columns([
      'Manager\Models\ProjectInvoices._',
      'Manager\Models\ProjectInvoices.status',
      'Manager\Models\ProjectInvoices.issue',
      'Manager\Models\ProjectInvoices.due',
      "(SELECT SUM(Manager\Models\InvoiceItems.price * Manager\Models\InvoiceItems.amount) FROM Manager\Models\InvoiceItems WHERE Manager\Models\InvoiceItems.invoice = Manager\Models\ProjectInvoices._) as total",
      "(SELECT SUM(Manager\Models\InvoicePayments.amount) FROM Manager\Models\InvoicePayments where Manager\Models\InvoicePayments.invoice = Manager\Models\ProjectInvoices._) as paid",
    ])
    ->where("project = :project: AND status != :canceled:")
    ->bind([
      "project"  => $project->_,
      "canceled" => 5,
    ])
    ->execute();

    $today = new \DateTime();

    if($invoices):

      foreach($invoices as $i)
      {
        $due = new \DateTime($i->due);
        ($i->paid == null) ? $status = 1 : $status = $status;
        ($i->paid != null && $i->paid < $i->total) ? $status = 2 : $status = $status;
        ($i->paid != null && $i->paid >= $i->total) ? $status = 3 : $status = $status;
        ($i->paid == null && $today >= $due || $i->paid != null && $i->paid < $i->total && $today >= $due) ? $status = 4 : $status = $status;

        $inv = ProjectInvoices::findFirst($i->_);
        $inv->status = $status;
        $inv->save();
      }

      return true;
    else:
      return false;
    endif;

  }

  protected function permissionHandler($permission)
  {
    switch ($permission)
    {
      case 'client': ($this->rhyno_user->permission >= $this->permissions->client) ? true : $this->response->redirect("error/forbidden"); break;
      case 'team':   ($this->rhyno_user->permission >= $this->permissions->team)   ? true : $this->response->redirect("error/forbidden"); break;
      case 'admin':  ($this->rhyno_user->permission >= $this->permissions->admin)  ? true : $this->response->redirect("error/forbidden"); break;
    }
  }

  protected function CurrencyConverter($value, $currency)
  {
    settype($value, "float");
    $c = $this->CurrencyRateCheck();

    if(!array_key_exists($currency,$c->rates))
    {
      return (object) [
        "values"  => (object)[
          "original"   => $value,
          "converted"  => $value,
        ],
        "codes"  => (object)[
          "original"   => $this->configuration->app->currency,
          "converted"  => $this->configuration->app->currency,
        ]
      ];
    }
    else
    {
      return (object) [
        "values"  => (object)[
          "original"   => $value,
          "converted"  => ($c->rates[$currency] * $value),
        ],
        "codes"  => (object)[
          "original"   => $this->configuration->app->currency,
          "converted"  => $currency,
        ]
      ];
    }
  }

  protected function CurrencyRateCheck()
  {
    $json      = (object) json_decode(file_get_contents($_SERVER['DOCUMENT_ROOT']."/config/rates.json"),true);
    $today     = new \DateTime("now");
    $json_date = new \DateTime($json->date);

    if(!$json->base ||$json_date < $today)
    {
      $api = "http://api.fixer.io/latest?base={$this->configuration->app->currency}";

      $ch = curl_init();
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_URL,$api);
      $result = curl_exec($ch);
      curl_close($ch);

      file_put_contents($_SERVER['DOCUMENT_ROOT']."/config/rates.json", $result);
      $json = (object) json_decode(file_get_contents($_SERVER['DOCUMENT_ROOT']."/config/rates.json"),true);
    }

    return $json;
  }
}
