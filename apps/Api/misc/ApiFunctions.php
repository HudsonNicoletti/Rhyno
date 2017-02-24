<?php
namespace Api\Misc;

use abeautifulsite\SimpleImage as SimpleImage;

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
    $ApiExceptions = new ApiExceptions;
    $fields = [];
    foreach ($inputs as $key => $value)
    {
      if(!$value)
      {
        array_push($fields, $key );
      }
    }
    return (count($fields) > 0) ? $ApiExceptions->EmptyInput($fields) : true;
  }

  /*
  * @param  array  $inputs gets inputs
  * @return boolean  if none is null
  * @throws EmptyInput if any is null
  * @example $ApiFunctions->CheckForNull([ $this->rhyno_translate->global->labels->username => $this->request->getPost("username","string") ]);
  */
  public function CheckForFalse(array $fields)
  {
    $ApiExceptions = new ApiExceptions;
    foreach ($fields as $criteria)
    {
      foreach ($criteria as $exception => $clause)
      {
        if(!$clause || $clause == null || $clause == undefined|| $clause == ""  || $clause == false || $clause === false )
        {
          return $ApiExceptions->$exception."()"; break;
        }
      }
    }

    return  true;
  }


}
