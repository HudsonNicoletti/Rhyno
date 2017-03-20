<?php
namespace Api\Misc;

use Mustache_Engine as Mustache,
    abeautifulsite\SimpleImage as SimpleImage;

use Api\Misc\ApiExceptions as ApiExceptions;

class ApiFunctions
{
  /*
  * @uses \Phalcon\DI::getDefault() Gets all the FactorySettings
  * @param  string  $lang forcing to pick language
  * @return boolean True|False if the language cookie has been set
  */
  public function setLanguage(string $lang = null)
  {
    $di      = \Phalcon\DI::getDefault();
    $cookies = $di["cookies"];
    $request = $di["request"];

    $language = $lang ?? substr($request->getBestLanguage(),0,2);
    $cookies->set("system_language",$language);

    return $cookies->has("system_language");
  }

  /*
  * @param  string  $input String to verify if it is a valid e-mail address
  * @return boolean True|False if the parameter is a valid e-mail address
  */
  public function isEmail(string $input)
  {
   return (preg_match("/^[_\.0-9a-zA-Z-]+@([0-9a-zA-Z][0-9a-zA-Z-]+\.)+[a-zA-Z]{2,6}$/i", $input )) ? true : false;
  }

  /*
  * @uses \Phalcon\DI::getDefault() Gets all the FactorySettings
  * @return object current language and json specific to language
  */
  public function LanguageSetup()
  {
    $di      = \Phalcon\DI::getDefault();
    $cookies = $di["cookies"];
    $app     = $di['app'];

    # verify language cookie
    if(!$cookies->has("system_language"))
    {
      $this->setLanguage();
    }

    # sets language
    $language = $cookies->get("system_language")->getValue();

    # fallback if file does not exist
    $file_language = (!file_exists(__DIR__."/../../../config/lang/{$language}.json") ? $app->data->defaultLanguage : $language);
    $file          = file_get_contents(__DIR__."/../../../config/lang/{$file_language}.json");

    return (object)[
      "language"  => $file_language,
      "translate" => json_decode($file)
    ];
  }

  /*
  * @param  array   $parameters parameters for unique cone generation
  * @return string  unique code generated
  */
  public function uniqueCode(array $parameters=["prefix"=>false,"suffix"=>false,"limit"=>16])
  {
    $parameters['limit'] = $parameters['limit'] - ($parameters['prefix'] ? strlen($parameters['prefix']) : 0) - ($parameters['suffix'] ? strlen($parameters['suffix']) : 0);
    return $parameters['prefix'].str_shuffle(substr(sha1("".round(time().uniqid())), 0, $parameters['limit'])).$parameters['suffix'];
  }

  /*
  * @uses   abeautifulsite\SimpleImage image manipulation library
  * @param  string  $src image source
  * @param  string  $parameters gets image destination , width and height
  * @return boolean saved or not
  */
  public function ResizeImage(string $src, array $parameters=["dest"=>false, "width"=>128, "height"=>128])
  {
    $image = new SimpleImage($src);
    $image->adaptive_resize($parameters['width'], $parameters['height']);
    (!$parameters["dest"]) ? $save = $image->save() : $save = $image->save($parameters["dest"]);
    return ($save) ? true : false;
  }

  /*
  * @param  array  $inputs gets string to remove spaces
  * @return string  striped spaces
  */
  public function StripSpaces(array $inputs)
  {
    $results = [];
    foreach ($inputs as $key => $value)
    {
      $results[$key] = preg_replace('/\s+/', '', $value );
    }
    return (object) $results;
  }

  /*
  * @param  array  $inputs gets inputs
  * @return boolean  if none is null
  * @throws EmptyInput if any is null
  * @example $ApiFunctions->CheckForNull([ $this->rhyno_translate->global->labels->username => $this->request->getPost("username","string") ]);
  */
  public function CheckForNull(array $inputs)
  {
    $fields = [];
    foreach ($inputs as $key => $value)
    {
      if(!$value)
      {
        array_push($fields, $key );
      }
    }
    return (count($fields) > 0) ? $ApiExceptions::EmptyInput($fields) : true;
  }

  /*
  * @param  string  $date gets date to output
  * @param  boolean  $time gets date_time to output
  * @return \DateTime
  */
  public function getDate($date = "now" , $time = false)
  {
    $di      = \Phalcon\DI::getDefault();
    $app     = $di['app'];

    $date_format = (!$time) ? $app->data->date_format : $app->data->datetime_format;

    return \DateTime::createFromFormat($date_format, $date);
  }


  /*
  * @param  string  $date gets date to output
  * @param  boolean  $time gets date_time to output
  * @return \DateTime
  */
  public function HandleSession()
  {
    $di       = \Phalcon\DI::getDefault();
    $app      = $di['app'];
    $session  = $di['session'];
    $router   = $di['router'];
    $response = $di['response'];

    $current_controller = $router->getControllerName();

    if($session->has($app->data->token))
    {
      (!$current_controller === 'login') ?: $response->redirect("/index",true);
    }
    else
    {
      (!$current_controller != 'login') ?: $response->redirect("/login",true);
    }

    return $session->get($app->data->token) ?? false ;
  }
  /*
  * @param  string  $date gets date to output
  * @param  boolean  $time gets date_time to output
  * @return \DateTime
  */
  public function HandleNavigation(int $permissionLevel)
  {
    $di       = \Phalcon\DI::getDefault();
    $app      = $di['app'];
    $session  = $di['session'];
    $router   = $di['router'];
    $response = $di['response'];

    $cont = $this->dispatcher->getControllerName();
      # Define as TeamController
      $team = ["team","departments"];
      $proj = ["projects","projectcategories","projectfiles","projectrequests","projectinvoices","projectestimates","projectpayments"];
      $sett = ["settings","settingsadministrators","settingspermissions","settingsnotifications","settingspayments","settingsemail","settingsserver"];
      $fina = ["finance","financeexpenses"];

    switch ($permissionLevel)
    {
      case $app->permissions->admin:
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
      break;
      case $app->permissions->team:

      break;
      case $app->permissions->client:

      break;
    }
  }

  /*
  * @param  array  $headers gets email headers
  * @return boolean  if e-mail sent
  * @throws EmailSendError if e-mail not sent
  *
  * @example $ApiFunctions->sendEmail([
  *  "to"    =>  [ "name"  => $name,
  *                "email" => $email ],
  *  "subject" => "Password Rest Confirmation",
  *  "body"    => $body,
  *  ]);
  */
  public function sendEmail(array $headers)
  {
    $di      = \Phalcon\DI::getDefault();
    $mail    = $di['mail'];
    $app     = $di['app'];

    $from = $headers['from'];
    $to   = $headers['to'];

    if(!$from)
    {
      $from = [ "name" =>  $app->mail->name ,"email" => $app->mail->email ];
    }

    # send email
    $mail->From       = $from['email'];
    $mail->FromName   = $from['name'];

    $mail->addAddress($to['email'],  $to['name']);
    $mail->Subject = $headers['subject'];

    $mail->AddEmbeddedImage("assets/manager/images/{$app->data->logo}", 'logo');
    $mail->Body = $headers['body'];

    if(!$mail->send())
    {
      return ApiException::EmailSendError($to['email']);
    }
    else {
      return true;
    }
    $mail->ClearAddresses();
  }

}
