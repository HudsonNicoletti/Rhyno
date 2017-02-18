<?php
use Phalcon\Mvc\Application;

(new Phalcon\Debug)->listen();

try
{

  if(!file_exists(__DIR__ . '/../libraries/vendor/autoload.php')):
    throw new \Exception("Composer Dependencies Not Installed", 1);
  endif;

  #   Require Composerr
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
