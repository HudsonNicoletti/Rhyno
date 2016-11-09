<?php

namespace Installer;

use Phalcon\Loader;
use Phalcon\Mvc\View;
use Phalcon\Config\Adapter\Ini;

class Module
{

  public function registerAutoloaders()
  {
    $loader = new Loader();

    $loader->registerNamespaces([
      'Installer\Controllers'  => __DIR__ . '/controllers/',
      'Installer\Models'       => __DIR__ . '/models/'
    ]);

    $loader->register();
  }

  public function registerServices($di)
  {
    $config = new Ini( __DIR__. "/../../config/config.ini");

    $di['view'] = function() {
      $view = new View();
      $view->setViewsDir(__DIR__ . '/views/');

      return $view;
    };
  }

}
