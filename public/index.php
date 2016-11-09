<?php

use Phalcon\Mvc\Application;

function throwException() {
  throw new \Exception("Couldn't require file.");
}

try {

  (file_exists(__DIR__ . '/../libraries/autoload.php')) ? require __DIR__ . '/../libraries/autoload.php' : $error = true;

  #   Include services
  require __DIR__ . '/../config/services.php';

  #   Handle the request
  $application = new Application($di);

  #   Include modules
  require __DIR__ . '/../config/modules.php';

  echo $application->handle()->getContent();

  ($error) ? throwException() : null;

}
catch (\Exception $e) {

  $uri = rtrim($cf->application->baseUri,'/');

  // var_dump($application);exit;
  //
  if($cf->debug->active && !$cf->debug->installer)
  {
    echo $e->getMessage();
  }
  elseif($cf->debug->active && $cf->debug->installer)
  {
    @header("Location: {$uri}/installer");
  }
  else
  {
    header("Location: {$uri}/error/internal");
  }

}
