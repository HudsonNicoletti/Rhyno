<?php
namespace Api\Misc;

use \Phalcon\Exception;

use Api\Misc\ApiFunctions as ApiFunctions;

use Mustache_Engine as Mustache;

class ApiExceptions extends \Phalcon\Exception
{
  public static function InvalidCsrfToken()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->InvalidCsrfToken);
  }

  public static function CouldNotRegister()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->CouldNotRegister);
  }

  public static function CouldNotSave()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->CouldNotSave);
  }

  public static function CouldNotRemove()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->CouldNotRemove);
  }

  public static function CouldNotUnlink()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->CouldNotUnlink);
  }

  public static function InvalidEmailAddress()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->InvalidEmailAddress);
  }

  public static function WrongNumberOfParams()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->WrongNumberOfParams);
  }

  public static function InvalidRequestMethod()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->InvalidRequestMethod);
  }

  public static function RegisteredEmailAddress()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->RegisteredEmailAddress);
  }

  public static function RegisteredUsername()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->RegisteredUsername);
  }

  /*
  * @param array $fields
  * @throws Exception Required fields
  *
  * @example EmptyInput([ (!$name ? $this->translate->global->labels->name : null ) ])
  */
  public static function EmptyInput(array $fields)
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;

    $field_template   = "{{#fields}} {{.}},{{/fields}}";
    $empty_fields  = (new Mustache)->render( $field_template , [
      'fields' => array_filter($fields),
    ]);
    $empty_fields = rtrim($empty_fields,",");

    $rendered_translation  = (new Mustache)->render( $translate->api->exception->EmptyInput , [
      'empty_fields' => $empty_fields,
    ]);

    throw new Exception($rendered_translation);
  }

  public static function Unreachable()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->Unreachable);
  }

  public static function AccessDenied()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->AccessDenied);
  }

  public static function PasswordDenied($type)
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->PasswordDenied);
  }

  public static function SecurityCodeDenied($type)
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->SecurityCodeDenied);
  }

  public static function Unknown()
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->Unknown);
  }

  public static function DoesNotMatch(string $first_field, string $second_field)
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;

    $rendered_translation  = (new Mustache)->render( $translate->api->exception->DoesNotMatch , [
      'confirmation' => $first_field,
      'required'     => $second_field
    ]);

    throw new Exception($rendered_translation);
  }

  public static function UploadError($level = 0)
  {
    $translate = (new ApiFunctions)->LanguageSetup()->translate;
    throw new Exception($translate->api->exception->UploadError[$level ?? "default"]);
  }

}
