<?php

namespace Api\Controllers;

use Phalcon\Mvc\Controller;

use Mustache_Engine as Mustache,
    abeautifulsite\SimpleImage as SimpleImage;

use Api\Models\Team               as Team,
    Api\Models\Users              as Users,
    Api\Models\Tasks              as Tasks,
    Api\Models\TaskCollaborators  as TaskCollaborators,
    Api\Models\Clients            as Clients,
    Api\Models\Currencies         as Currencies,
    Api\Models\Notifications      as Notifications,
    Api\Models\Projects           as Projects,
    Api\Models\ProjectInvoices    as ProjectInvoices,
    Api\Models\ProjectRecursions  as ProjectRecursions,
    Api\Models\InvoicePayments    as InvoicePayments,
    Api\Models\InvoiceItems       as InvoiceItems;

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

  public function initialize()
  {
    #    SETS SESSION TOKENS GLOBALY ACCESSABLE
    $this->rhyno_url      = rtrim($this->url->getStatic(),'/');
    $this->rhyno_token    = $this->configuration->app->token;
    $this->rhyno_id       = $this->session->get($this->rhyno_token);
    $this->rhyno_date     = $this->configuration->app->date_format;
    $this->rhyno_datetime = $this->configuration->app->datetime_format;

    $user = Users::findFirst($this->rhyno_id);
    # SET User data
    $this->rhyno_user = $user;

    $info = ( $this->rhyno_user->permission <= $this->permissions->client ) ? Clients::findFirstByUid($this->rhyno_user->_) : Team::findFirstByUid($this->rhyno_user->_);

    # set team or client info
    $this->rhyno_user_info = $info;
  }

  protected function isEmail($e)
  {
    return preg_match("/^[_\.0-9a-zA-Z-]+@([0-9a-zA-Z][0-9a-zA-Z-]+\.)+[a-zA-Z]{2,6}$/i", $e );
  }

  protected function uniqueCode($prefix = null, $limit = 10)
  {
    $limit = ($prefix ? $limit - strlen($prefix) : $limit);

    return $prefix.str_shuffle(substr(md5(round(time().uniqid())), 0, $limit));
  }

  protected function ResizeImage($src,$dest=false,$params=["w"=>128,"h"=>128])
  {
    $image = new SimpleImage($src);
    $image->adaptive_resize($params['w'], $params['h']);
    (!$dest) ? $image->save() : $image->save($dest);
  }
}
