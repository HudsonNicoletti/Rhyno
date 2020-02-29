<?php

namespace Manager\Models;

class ExpenseCategories extends \Phalcon\Mvc\Model
{

  public function initialize()
  {
      $this->setSource("expense_categories");
    }

}
