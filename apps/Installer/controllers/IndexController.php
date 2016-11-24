<?php

namespace Installer\Controllers;

use Mustache_Engine as Mustache;

use Phalcon\Forms\Form,
    Phalcon\Forms\Element\Text,
    Phalcon\Forms\Element\Textarea,
    Phalcon\Forms\Element\Password,
    Phalcon\Forms\Element\Select,
    Phalcon\Forms\Element\Hidden;

class IndexController extends ControllerBase
{
  public function IndexAction()
  {
    $form = new Form();

    $currencies = [
      "AUD" => "AUD",
      "BGN" => "BGN",
      "BRL" => "BRL",
      "CAD" => "CAD",
      "CHF" => "CHF",
      "CNY" => "CNY",
      "CZK" => "CZK",
      "DKK" => "DKK",
      "EUR" => "EUR",
      "GBP" => "GBP",
      "HKD" => "HKD",
      "HRK" => "HRK",
      "HUF" => "HUF",
      "IDR" => "IDR",
      "ILS" => "ILS",
      "INR" => "INR",
      "JPY" => "JPY",
      "KRW" => "KRW",
      "MXN" => "MXN",
      "MYR" => "MYR",
      "NOK" => "NOK",
      "NZD" => "NZD",
      "PHP" => "PHP",
      "PLN" => "PLN",
      "RON" => "RON",
      "RUB" => "RUB",
      "SEK" => "SEK",
      "SGD" => "SGD",
      "USD" => "USD"
    ];

    $element['security'] = new Hidden( "security" ,[
      'name'  => $this->security->getTokenKey(),
      'value' => $this->security->getToken()
    ]);

    $element['db_host'] = new Text( "db_host" ,[
      'required' => true,
      'value'    => $this->configuration->database->host
    ]);

    $element['db_user'] = new Text( "db_user" ,[
      'required' => true,
      'value'    => $this->configuration->database->username
    ]);

    $element['db_pass'] = new Text( "db_pass" ,[
      'required' => true,
      'value'    => $this->configuration->database->password
    ]);

    $element['db_database'] = new Text( "db_database" ,[
      'required' => true,
      'value'    => $this->configuration->database->dbname
    ]);

    $element['mail_host'] = new Text( "mail_host" ,[
      'required' => true,
      'value'    => $this->configuration->mail->host
    ]);

    $element['mail_user'] = new Text( "mail_user" ,[
      'required' => true,
      'value'    => $this->configuration->mail->username
    ]);

    $element['mail_port'] = new Text( "mail_port" ,[
      'required' => true,
      'value'    => $this->configuration->mail->port
    ]);

    $element['mail_type'] = new Select( "mail_type" , ["tls"=>"TLS","ssl"=>"SSL"] ,[
      'value' => $this->configuration->mail->security,
      'class' => "validate",
    ]);

    $element['mail_pass'] = new Text( "mail_pass" ,[
      'required' => true,
      'value'    => $this->configuration->mail->password
    ]);

    $element['mail_email'] = new Text( "mail_email" ,[
      'required' => true,
      'value'    => $this->configuration->mail->email
    ]);

    $element['mail_name'] = new Text( "mail_name" ,[
      'required' => true,
      'value'    => $this->configuration->mail->name
    ]);

    $element['app_base'] = new Text( "app_base" ,[
      'required' => true,
      'value'    => $this->configuration->database->host
    ]);

    $element['app_base'] = new Text( "app_base" ,[
      'required' => true,
      'value'    => $this->configuration->app->baseUri
    ]);

    $element['app_base'] = new Text( "app_base" ,[
      'required' => true,
      'value'    => $this->configuration->app->baseUri
    ]);

    $element['app_title'] = new Text( "app_title" ,[
      'required' => true,
      'value'    => $this->configuration->app->title
    ]);

    $element['app_token'] = new Text( "app_token" ,[
      'required' => true,
      'value'    => $this->configuration->app->token
    ]);

    $element['app_currency'] = new Select( "app_currency" , $currencies ,[
      'class' => "validate",
      'value' => $this->configuration->app->currency
    ]);

    $element['app_date'] = new Select( "app_date" ,[
      "d-m-Y" => "dd-mm-yyyy",
      "m-d-Y" => "mm-dd-yyyy",
    ],[
      'class' => "validate",
      'value' => $this->configuration->app->date_format
    ]);

    $element['app_datetime'] = new Select( "app_datetime" ,[
      "d-m-Y H:i:s" => "dd-mm-yyyy Hour:min:sec",
      "m-d-Y H:i:s" => "mm-dd-yyyy Hour:min:sec",
    ],[
      'class' => "validate",
      'value' => $this->configuration->app->datetime_format
    ]);

    foreach ($element as $e)
    {
      $form->add($e);
    }

    $title    = explode(" ",$this->configuration->app->title);
    $title_2 = "";
    foreach($title as $i => $t)
    {
      if($i != 0)
      {
        $title_2 .= $t." ";
      }
    }
    $this->view->form = $form;
    $this->view->title_1 = $title[0];
    $this->view->title_2 = $title_2;

    $step = false;
    ($this->configuration->database->host) ? $step = true : $step = $step;
    ($this->configuration->database->username) ? $step = true : $step = $step;
    ($this->configuration->database->dbname) ? $step = true : $step = $step;
    $this->view->step = $step;
  }

  public function SaveAction()
  {

  }

}
