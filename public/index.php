<?php

use Phalcon\Mvc\Application;

try {

  #   Include Composer
  require __DIR__ . '/../libraries/autoload.php';

  #   Include services
  require __DIR__ . '/../config/services.php';

  #   Handle the request
  $application = new Application($di);

  #   Include modules
  require __DIR__ . '/../config/modules.php';

  echo $application->handle()->getContent();

}
catch (Exception $e) {

  if( $cf->debug->active )
  {
    echo $e->getMessage();

    Rollbar::init(['access_token' => 'bb79274247d0433999c1c0234c06007e','environment'=>'local']);
    Rollbar::report_exception($e);
  }
  else
  {
    header("Location: /error/internal");
  }

}
