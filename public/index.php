<?php
use Phalcon\Mvc\Application;

error_reporting(E_ALL);
(new Phalcon\Debug)->listen();

try
{

  /*
  * Verify if PhalconPHP is installed
  * @throws Exception if Phalcon is not installed
  */
  if(!class_exists('Phalcon\DI\FactoryDefault')):
    throw new \Exception("Phalcon not installed, please install recent version of Phalcon. For more information please visit http://www.phalconphp.com");


  /*
  * Verify dependecies
  * @throws Exception if Composer Dependencies are not installed
  */
  elseif(!file_exists(__DIR__ . '/../libraries/vendor/autoload.php')):
    throw new \Exception("Composer Dependencies Not Installed");
  endif;

  #   Require Composer
  require __DIR__ . '/../libraries/vendor/autoload.php';

  #   Include services
  require __DIR__ . '/../config/services.php';

  #   Handle the request
  $application = new Application($di);

  #   Include modules
  require __DIR__ . '/../config/modules.php';

  echo $application->handle()->getContent();

}
catch (\Exception $e)
{
  echo $e->getMessage();
}
