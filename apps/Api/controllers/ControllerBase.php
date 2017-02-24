<?php

namespace Api\Controllers;

use Phalcon\Mvc\Controller;

use Api\Misc\ApiFunctions as ApiFunctions;

use Api\Models\Users        as Users,
    Api\Models\Team         as Team,
    Api\Models\Clients      as Clients;

class ControllerBase extends Controller
{
  protected $rhyno_url,
            $rhyno_token,
            $rhyno_id,
            $rhyno_date,
            $rhyno_datetime,
            $rhyno_user,
            $rhyno_user_info,
            $rhyno_language,
            $rhyno_translate,
            $flags = [
              "data" => false
            ];

  public function initialize()
  {
    $ApiFunctions = new ApiFunctions;

    $LanguageSetup = $ApiFunctions->LanguageSetup();                      # setup language
    $this->rhyno_langauge  = $LanguageSetup->language;                    # set global
    $this->rhyno_translate = $LanguageSetup->translate;                   # set global

    $this->rhyno_url      = rtrim($this->url->getStatic(),'/');           # system base url
    $this->rhyno_token    = $this->configuration->app->token;             # system session token
    $this->rhyno_id       = $this->session->get($this->rhyno_token);      # system user id
    $this->rhyno_date     = $this->configuration->app->date_format;       # system date format
    $this->rhyno_datetime = $this->configuration->app->datetime_format;   # system date/time format


    $this->rhyno_user      = Users::findFirst($this->rhyno_id);                # gets and sets user info
    $this->rhyno_user_info = ( $this->rhyno_user->permission <= $this->permissions->client ) ? Clients::findFirstByUid($this->rhyno_user->_) : Team::findFirstByUid($this->rhyno_user->_);

  }
}
