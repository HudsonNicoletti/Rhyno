<?php

namespace Api\Models;

class Logs extends \Phalcon\Mvc\Model
{

    public function getSource()
    {
        return "logs";
    }

}
