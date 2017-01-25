<?php

namespace Api\Models;

class RequestCodes extends \Phalcon\Mvc\Model
{

    public function getSource()
    {
        return "request_codes";
    }

}
