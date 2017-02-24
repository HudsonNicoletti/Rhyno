<?php

namespace Test;

require("../apps/Api/misc/ApiFunctions.php");
require("../apps/Api/misc/ApiExceptions.php");

use Api\Misc\ApiFunctions as Functions;
use Api\Misc\ApiExceptions as ApiExceptions;

/**
 * Class UnitTest
 */
class UnitTest extends \UnitTestCase
{
  public function test()
  {
      $ApiFunctions = new Functions;

    $ApiFunctions->CheckForFalse([
      ["InvalidRequestMethod" => false],
    ]);
  }
}
