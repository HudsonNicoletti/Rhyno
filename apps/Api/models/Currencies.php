<?php

namespace Api\Models;

class Currencies extends \Phalcon\Mvc\Model
{

    public function getSource()
    {
        return "currencies";
    }

}
