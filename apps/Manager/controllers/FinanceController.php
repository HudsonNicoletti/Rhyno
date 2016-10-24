<?php

namespace Manager\Controllers;

use Manager\Models\InvoicePayments as InvoicePayments,
    Manager\Models\Expenses as Expenses;

class FinanceController extends ControllerBase
{
  public function IndexAction()
  {
    $this->permissionHandler("admin");
    $income   = ["jan" => 0,"feb" => 0,"mar" => 0,"apr" => 0,"may" => 0,"jun" => 0,"jul" => 0,"agu" => 0,"sep" => 0,"oct" => 0,"nov" => 0,"dec" => 0];
    $expenses = ["jan" => 0,"feb" => 0,"mar" => 0,"apr" => 0,"may" => 0,"jun" => 0,"jul" => 0,"agu" => 0,"sep" => 0,"oct" => 0,"nov" => 0,"dec" => 0];

    $in = InvoicePayments::find([
      'conditions' => 'date BETWEEN :start: AND :end:',
      'bind' => [
        "start" => (new \DateTime("first day of January"))->format("Y-m-d H:i:s"),
        "end"   => (new \DateTime("last day of December"))->format("Y-m-d H:i:s")
      ]
    ]);
    $ex = Expenses::find([
      'conditions' => 'date BETWEEN :start: AND :end:',
      'bind' => [
        "start" => (new \DateTime("first day of January"))->format("Y-m-d H:i:s"),
        "end"   => (new \DateTime("last day of December"))->format("Y-m-d H:i:s")
      ]
    ]);
    foreach ($in as $i)
    {
      $d = strtolower((new \DateTime($i->date))->format("M"));
      $income[$d] = $income[$d] + ($i->amount / 100);
    }
    foreach ($ex as $e)
    {
      $d = strtolower((new \DateTime($e->date))->format("M"));
      $expenses[$d] = $expenses[$d] + ($e->amount / 100);
    }

    $this->view->income   = (object) $income;
    $this->view->expenses = (object) $expenses;
    $this->view->pick("finance/admin/index");
  }
}
