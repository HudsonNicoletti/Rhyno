<?php

namespace Manager\Controllers;

use Manager\Models\InvoicePayments as InvoicePayments,
    Manager\Models\ProjectInvoices as ProjectInvoices,
    Manager\Models\Currencies as Currencies,
    Manager\Models\Expenses as Expenses;

class FinanceController extends ControllerBase
{
  public function IndexAction()
  {

    $income   = ["jan" => 0,"feb" => 0,"mar" => 0,"apr" => 0,"may" => 0,"jun" => 0,"jul" => 0,"agu" => 0,"sep" => 0,"oct" => 0,"nov" => 0,"dec" => 0];
    $expenses = ["jan" => 0,"feb" => 0,"mar" => 0,"apr" => 0,"may" => 0,"jun" => 0,"jul" => 0,"agu" => 0,"sep" => 0,"oct" => 0,"nov" => 0,"dec" => 0];

    switch ($this->rhyno_user->permission)
    {
      case $this->permissions->admin:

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
      break;
      case $this->permissions->team:
        $this->permissionHandler("admin");
      break;
      case $this->permissions->client:

      $invoices = ProjectInvoices::query()
      ->columns([
        'Manager\Models\ProjectInvoices.unique',
        'Manager\Models\ProjectInvoices.title',
        'Manager\Models\ProjectInvoices.status',
        'Manager\Models\ProjectInvoices.due',
        '(SELECT SUM(Manager\Models\InvoiceItems.price * Manager\Models\InvoiceItems.amount) FROM Manager\Models\InvoiceItems WHERE Manager\Models\InvoiceItems.invoice = Manager\Models\ProjectInvoices._) as value',
        'Manager\Models\Projects.title   as project',
        'Manager\Models\Projects.unique  as uniqueP',
      ])
      ->innerJoin("Manager\Models\Projects","Manager\Models\Projects._ = Manager\Models\ProjectInvoices.project")
      ->where("Manager\Models\Projects.client = :client:")
      ->orderBy("Manager\Models\ProjectInvoices.status=1 desc,
                 Manager\Models\ProjectInvoices.status=4 desc,
                 Manager\Models\ProjectInvoices.status=3 desc,
                 Manager\Models\ProjectInvoices.status=2 desc,
                 Manager\Models\ProjectInvoices.status=5 desc")
      ->bind([
        "client" => $this->rhyno_user_info->_
      ])
      ->execute();

      $this->view->invoices = $invoices;
      $this->view->currency = Currencies::findFirst($this->rhyno_user_info->currency);
      $this->view->pick("finance/client/invoices");
      break;
    }
  }
}
