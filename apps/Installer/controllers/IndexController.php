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

    $currencies = ["code"=>"AUD","code"=>"BGN","code"=>"BRL","code"=>"CAD","code"=>"CHF","code"=>"CNY","code"=>"CZK","code"=>"DKK","code"=>"EUR","code"=>"GBP","code"=>"HKD","code"=>"HRK","code"=>"HUF","code"=>"IDR","code"=>"ILS","code"=>"INR","code"=>"JPY","code"=>"KRW","code"=>"MXN","code"=>"MYR","code"=>"NOK","code"=>"NZD","code"=>"PHP","code"=>"PLN","code"=>"RON","code"=>"RUB","code"=>"SEK","code"=>"SGD","code"=>"USD"];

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
      'using' => ['code','code'],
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
  }
}
