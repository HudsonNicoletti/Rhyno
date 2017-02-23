<?php

namespace Test;

require("../apps/Api/misc/ApiFunctions.php");

use Api\Misc\ApiFunctions as Functions;

/**
 * Class UnitTest
 */
class UnitTest extends \UnitTestCase
{
  public function test()
  {
    $f = new Functions;

    $a = $f->StripSpaces([
      "name" => null
    ]);

    var_dump($a->name);
  }
}
