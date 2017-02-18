<?php

namespace Api\Misc;

use abeautifulsite\SimpleImage as SimpleImage;

class ApiFunctions
{
  /*
  * @param  string  $input String to verify if it is a valid e-mail address
  * @return boolean True|False if the parameter is a valid e-mail address
  */
  public function isEmail(string $input)
  {
   return preg_match("/^[_\.0-9a-zA-Z-]+@([0-9a-zA-Z][0-9a-zA-Z-]+\.)+[a-zA-Z]{2,6}$/i", $input );
  }

  /*
  * @param  array   $parameters parameters for unique cone generation
  * @return string  unique code generated
  */
  public function uniqueCode(array $parameters=["prefix"=>false,"suffix"=>false,"limit"=>16])
  {
    $parameters['limit'] = $parameters['limit'] - ($parameters['prefix'] ? strlen($parameters['prefix']) : 0) - ($parameters['suffix'] ? strlen($parameters['suffix']) : 0);
    return $parameters['prefix'].str_shuffle(substr(md5(round(time().uniqid())), 0, $parameters['limit'])).$parameters['suffix'];
  }

  /*
  * @uses   abeautifulsite\SimpleImage image manipulation library
  * @param  string  $src image source
  * @param  string  $parameters gets image destination , width and height
  * @return boolean saved or not
  */
  public function ResizeImage(string $src, array $parameters=["dest"=>false, "width"=>10, "height"=>10])
  {
    $image = new SimpleImage($src);
    $image->adaptive_resize($parameters['width'], $parameters['height']);
    (!$parameters["dest"]) ? $save = $image->save() : $save = $image->save($parameters["dest"]);
    return ($save) ? true : false;
  }
}
