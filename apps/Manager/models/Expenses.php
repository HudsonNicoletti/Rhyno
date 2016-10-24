<?php

namespace Manager\Models;

class Expenses extends \Phalcon\Mvc\Model
{

    public function getSource()
    {
        return "expenses";
    }

}
