<?php

namespace Manager\Controllers;

use Phalcon\Exception;

class RhynoException extends \Phalcon\Exception
{
  public static function InvalidCsrfToken()
  {
    throw new Exception("Invalid CSRF Token", 6);
  }

  public static function InvalidEmailAddress()
  {
    throw new Exception("Invalid E-Mail Address", 1);
  }

  public static function WrongNumberOfParams()
  {
    throw new Exception("Wrong numbe of parameters", 1);
  }

  public static function InvalidRequestMethod()
  {
    throw new Exception("Invalid Request Method", 1);
  }

  public static function RegisteredEmailAddress()
  {
    throw new Exception("E-Mail already in use, please use a different e-mail address.", 1);
  }

  public static function RegisteredUsername()
  {
    throw new Exception("Username already in use, please use a different username.", 1);
  }

  public static function EmptyInput($field)
  {
    if(is_array($field))
    {
      $fl = "";
      foreach ($field as $f){ $fl .= " {$f},"; }
      $fl = rtrim($fl,",");
      $message = "The {$fl} fields can't be left empty. Please fill out the fields to continue.";
    }
    else
    {
      $message = "The {$field} field can't be left empty. Please fill out the field to continue.";
    }
    throw new Exception($message, 1);
  }

  public static function Unreachable()
  {
    throw new Exception("Server was unable to reach the resquest in the database.", 1);
  }

  public static function UploadError($level)
  {
    switch ($level)
    {
      case 1 : $e = "The file exceeded the max file size accepted!"; break;
      case 2 : $e = "The file exceeded the max file size accepted!"; break;
      case 3 : $e = "The file was only partially uploaded!"; break;
      case 4 : $e = "Unable to upload file!"; break;
      case 6 : $e = "Missing temporary folder!"; break;
      case 7 : $e = "Failed to write file to disk!"; break;
      case 8 : $e = "A PHP extension conflicted and stopped the file upload."; break;
      default : $e = "Unable to upload file!"; break;
    }
    throw new Exception($e, 1);
  }

}
