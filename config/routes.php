<?php
# START - Installer
$router->add("{$rhyno_url}/installer", [
  'module'     => 'Installer',
  'namespace'  => 'Installer\Controllers',
  'controller' => 'index',
  'action'     => 'index'
]);
$router->add("{$rhyno_url}/installer/application", [
  'module'     => 'Installer',
  'namespace'  => 'Installer\Controllers',
  'controller' => 'index',
  'action'     => 'application'
]);
$router->add("{$rhyno_url}/installer/account", [
  'module'     => 'Installer',
  'namespace'  => 'Installer\Controllers',
  'controller' => 'index',
  'action'     => 'account'
]);

$router->add("{$rhyno_url}/installer/save", [
  'module'     => 'Installer',
  'namespace'  => 'Installer\Controllers',
  'controller' => 'index',
  'action'     => 'save'
])->via(["POST"]);

$router->add("{$rhyno_url}/installer/createAccount", [
  'module'     => 'Installer',
  'namespace'  => 'Installer\Controllers',
  'controller' => 'account',
  'action'     => 'create'
])->via(["POST"]);

# END   - Installer

# START - LoginController
$router->add("{$rhyno_url}/login/auth", [
  'module'     => 'Api',
  'namespace'  => 'Api\Controllers',
  'controller' => 'auth',
  'action'     => 'login'
])->via(["POST"]);

$router->add("{$rhyno_url}/logout", [
  'module'     => 'Api',
  'namespace'  => 'Api\Controllers',
  'controller' => 'auth',
  'action'     => 'logout',
]);

$router->add("{$rhyno_url}/login/request/confirmation", [
  'module'     => 'Api',
  'namespace'  => 'Api\Controllers',
  'controller' => 'auth',
  'action'     => 'RequestCode'
])->via(["POST"]);

$router->add("{$rhyno_url}/login/confirmation/{hash:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'login',
  'action'     => 'confirmation'
]);

$router->add("{$rhyno_url}/login/verify/{hash:[a-zA-Z0-9\_\-\.]+}", [
  'module'     => 'Api',
  'namespace'  => 'Api\Controllers',
  'controller' => 'auth',
  'action'     => 'verifycode'
])->via(["POST"]);
# END   - LoginController

# START - AjaxRequestController
$router->add("{$rhyno_url}/currencyRates", [
  'controller' => 'ajaxrequest',
  'action'     => 'currencyRates',
]);
$router->add("{$rhyno_url}/request/stripe/publishable", [
  'controller' => 'ajaxrequest',
  'action'     => 'stripe',
]);
$router->add("{$rhyno_url}/request/project/activities/{project:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'ajaxrequest',
  'action'     => 'ProjectActivities',
]);
$router->add("{$rhyno_url}/clsnn", [
  'controller' => 'ajaxrequest',
  'action'     => 'clsnn',
]);
# START - AjaxRequestController

# START - AccountController
$router->add("{$rhyno_url}/account", [
  'controller' => 'account',
  'action'     => 'index',
]);
$router->add("{$rhyno_url}/account/update", [
  'module'     => 'Api',
  'namespace'  => 'Api\Controllers',
  'controller' => 'account',
  'action'     => 'update',
])->via(["POST"]);
# END   - AccountController

# START - FinanceController
$router->add("{$rhyno_url}/finance", [
  'controller' => 'finance',
  'action'     => 'index',
]);
$router->add("{$rhyno_url}/finance/invoices", [
  'controller' => 'finance',
  'action'     => 'invoices',
]);
$router->add("{$rhyno_url}/finance/estimates", [
  'controller' => 'finance',
  'action'     => 'estimates',
]);
$router->add("{$rhyno_url}/finance/requests", [
  'controller' => 'finance',
  'action'     => 'requests',
]);

$router->add("{$rhyno_url}/finance/invoices/create", [
  'controller' => 'finance',
  'action'     => 'modal',
  'method'     => 'create',
  'target'     => 'invoice',
]);

$router->add("{$rhyno_url}/finance/estimates/create", [
  'controller' => 'finance',
  'action'     => 'modal',
  'method'     => 'create',
  'target'     => 'estimate',
]);

$router->add("{$rhyno_url}/finance/estimates/request", [
  'controller' => 'finance',
  'action'     => 'modal',
  'method'     => 'request',
  'target'     => 'estimate',
]);

$router->add("{$rhyno_url}/finance/invoices/new", [
  'controller' => 'finance',
  'action'     => 'new',
  'target'     => 'invoice',
])->via(["POST"]);

$router->add("{$rhyno_url}/finance/estimates/new", [
  'controller' => 'finance',
  'action'     => 'new',
  'target'     => 'estimate',
])->via(["POST"]);

$router->add("{$rhyno_url}/finance/estimates/send", [
  'controller' => 'finance',
  'action'     => 'send',
])->via(["POST"]);

$router->add("{$rhyno_url}/finance/expenses", [
  'controller' => 'financeexpenses',
  'action'     => 'index',
]);
$router->add("{$rhyno_url}/finance/expenses/create", [
  'controller' => 'financeexpenses',
  'action'     => 'modal',
  'method'     => 'create'
]);
$router->add("{$rhyno_url}/finance/expenses/modify/{expense:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'financeexpenses',
  'action'     => 'modal',
  'method'     => 'modify'
]);
$router->add("{$rhyno_url}/finance/expenses/remove/{expense:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'financeexpenses',
  'action'     => 'modal',
  'method'     => 'remove'
]);
$router->add("{$rhyno_url}/finance/expenses/new", [
  'controller' => 'financeexpenses',
  'action'     => 'new',
])->via(["POST"]);
$router->add("{$rhyno_url}/finance/expenses/update/{expense:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'financeexpenses',
  'action'     => 'update',
])->via(["POST"]);
$router->add("{$rhyno_url}/finance/expenses/delete/{expense:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'financeexpenses',
  'action'     => 'delete',
])->via(["POST"]);
# END   - FinanceController

# START - NotificationController
$router->add("{$rhyno_url}/notifications", [
  'controller' => 'notifications',
  'action'     => 'index',
]);
# END   - NotificationController

# START - TasksController
$router->add("{$rhyno_url}/task/create", [
  'controller' => 'tasks',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/task/overview/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tasks',
  'action'     => 'overview',
]);

$router->add("{$rhyno_url}/task/collaborators/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tasks',
  'action'     => 'modal',
  'method'     => 'collaborators'
]);

$router->add("{$rhyno_url}/task/status/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tasks',
  'action'     => 'status',
  'method'     => 'update'
])->via(["POST"]);

$router->add("{$rhyno_url}/task/cancel/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tasks',
  'action'     => 'status',
  'method'     => 'cancel'
])->via(["POST"]);

$router->add("{$rhyno_url}/task/job/status/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tasks',
  'action'     => 'status',
  'method'     => 'job'
])->via(["POST"]);

$router->add("{$rhyno_url}/task/collaborators/update/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tasks',
  'action'     => 'collaborators',
])->via(["POST"]);

$router->add("{$rhyno_url}/task/send/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tasks',
  'action'     => 'send',
])->via(["POST"]);
# END   - TasksController
# START - TicketsController
$router->add("{$rhyno_url}/tickets/create", [
  'controller' => 'tickets',
  'action'     => 'modal',
  'method'     => 'create'
]);
$router->add("{$rhyno_url}/ticket/modify/{ticket:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tickets',
  'action'     => 'modal',
  'method'     => 'modify'
]);
$router->add("{$rhyno_url}/ticket/remove/{ticket:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tickets',
  'action'     => 'modal',
  'method'     => 'remove'
]);
$router->add("{$rhyno_url}/ticket/overview/{ticket:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tickets',
  'action'     => 'overview',
]);
$router->add("{$rhyno_url}/ticket/new", [
  'controller' => 'tickets',
  'action'     => 'new',
])->via(["POST"]);
$router->add("{$rhyno_url}/ticket/send/{ticket:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tickets',
  'action'     => 'send',
])->via(["POST"]);
$router->add("{$rhyno_url}/ticket/status/progress/{ticket:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tickets',
  'action'     => 'status',
  'method'     => 'progress'
])->via(["POST"]);
$router->add("{$rhyno_url}/ticket/status/reopen/{ticket:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tickets',
  'action'     => 'status',
  'method'     => 'reopen'
])->via(["POST"]);
$router->add("{$rhyno_url}/ticket/status/close/{ticket:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tickets',
  'action'     => 'status',
  'method'     => 'close'
])->via(["POST"]);
$router->add("{$rhyno_url}/ticket/update/{ticket:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tickets',
  'action'     => 'update',
])->via(["POST"]);
$router->add("{$rhyno_url}/ticket/delete/{ticket:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'tickets',
  'action'     => 'delete',
])->via(["POST"]);
# END   - TicketsController
# START - TicketCategoriesController
$router->add("{$rhyno_url}/ticket/categories", [
  'controller' => 'ticketcategories',
  'action'     => 'index'
]);
$router->add("{$rhyno_url}/ticket/categories/create", [
  'controller' => 'ticketcategories',
  'action'     => 'modal',
  'method'     => 'create'
]);
$router->add("{$rhyno_url}/ticket/categories/modify/{category:[0-9]+}", [
  'controller' => 'ticketcategories',
  'action'     => 'modal',
  'method'     => 'modify'
]);
$router->add("{$rhyno_url}/ticket/categories/remove/{category:[0-9]+}", [
  'controller' => 'ticketcategories',
  'action'     => 'modal',
  'method'     => 'remove'
]);
$router->add("{$rhyno_url}/ticket/categories/new", [
  'controller' => 'ticketcategories',
  'action'     => 'new',
])->via(["POST"]);
$router->add("{$rhyno_url}/ticket/categories/update/{category:[0-9]+}", [
  'controller' => 'ticketcategories',
  'action'     => 'update',
])->via(["POST"]);
$router->add("{$rhyno_url}/ticket/categories/delete/{category:[0-9]+}", [
  'controller' => 'ticketcategories',
  'action'     => 'delete',
])->via(["POST"]);
# END   - TicketCategoriesController
# START - TeamController
$router->add("{$rhyno_url}/team/create", [
  'controller' => 'team',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/team/view/{member:[0-9]+}", [
  'controller' => 'team',
  'action'     => 'modal',
  'method'     => 'view',
]);

$router->add("{$rhyno_url}/team/modify/{member:[0-9]+}", [
  'controller' => 'team',
  'action'     => 'modal',
  'method'     => 'modify',
]);

$router->add("{$rhyno_url}/team/remove/{member:[0-9]+}", [
  'controller' => 'team',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/team/new", [
  'module'     => 'Api',
  'namespace'  => 'Api\Controllers',
  'controller' => 'team',
  'action'     => 'newmember',
])->via(["POST"]);

$router->add("{$rhyno_url}/team/update/{member:[0-9]+}", [
  'controller' => 'team',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/team/delete/{member:[0-9]+}", [
  'controller' => 'team',
  'action'     => 'delete',
])->via(["POST"]);

##  TEAM DEPARMENTS
$router->add("{$rhyno_url}/department/members", [
  'controller' => 'departments',
  'action'     => 'members',
]);

$router->add("{$rhyno_url}/departments", [
  'controller' => 'departments',
  'action'     => 'index',
]);

$router->add("{$rhyno_url}/department/create", [
  'controller' => 'departments',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/department/modify/{department:[0-9]+}", [
  'controller' => 'departments',
  'action'     => 'modal',
  'method'     => 'modify',
]);

$router->add("{$rhyno_url}/department/remove/{department:[0-9]+}", [
  'controller' => 'departments',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/department/new", [
  'controller' => 'departments',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/department/update/{department:[0-9]+}", [
  'controller' => 'departments',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/department/delete/{department:[0-9]+}", [
  'controller' => 'departments',
  'action'     => 'delete',
])->via(["POST"]);
# END   - TeamController
# START - ClientsController
$router->add("{$rhyno_url}/client/create", [
  'controller' => 'clients',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/client/view/{client:[0-9]+}", [
  'controller' => 'clients',
  'action'     => 'modal',
  'method'     => 'view',
]);

$router->add("{$rhyno_url}/client/modify/{client:[0-9]+}", [
  'controller' => 'clients',
  'action'     => 'modal',
  'method'     => 'modify',
]);

$router->add("{$rhyno_url}/client/remove/{client:[0-9]+}", [
  'controller' => 'clients',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/client/new", [
  'controller' => 'clients',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/client/update/{client:[0-9]+}", [
  'controller' => 'clients',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/client/delete/{client:[0-9]+}", [
  'controller' => 'clients',
  'action'     => 'delete',
])->via(["POST"]);
# END   - ClientsController
# START - AssignmentsController
$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/assignments", [
  'controller' => 'assignments',
  'action'     => 'modal',
  'method'     => 'assign',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/assign", [
  'controller' => 'assignments',
  'action'     => 'assign',
])->via(["POST"]);
# END   - AssignmentsController
# START - ProjectsController
$router->add("{$rhyno_url}/project/create", [
  'controller' => 'projects',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/project/modify/{project:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projects',
  'action'     => 'modal',
  'method'     => 'modify',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/overview", [
  'controller' => 'projects',
  'action'     => 'overview',
]);

$router->add("{$rhyno_url}/project/remove/{project:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projects',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/project/new", [
  'controller' => 'projects',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/update/{project:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projects',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/delete/{project:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projects',
  'action'     => 'delete',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/complete/{project:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projects',
  'action'     => 'status',
  'method'     => 'complete'
])->via(["POST"]);

$router->add("{$rhyno_url}/project/incomplete/{project:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projects',
  'action'     => 'status',
  'method'     => 'incomplete'
])->via(["POST"]);

$router->add("{$rhyno_url}/project/cancel/{project:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projects',
  'action'     => 'status',
  'method'     => 'cancel'
])->via(["POST"]);

$router->add("{$rhyno_url}/project/note/{project:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projects',
  'action'     => 'notes',
])->via(["POST"]);

# END   - ProjectsController
# START - ProjectTasksController
$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/tasks", [
  'controller' => 'projecttasks',
  'action'     => 'index',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/tasks/create", [
  'controller' => 'projecttasks',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/tasks/modify/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projecttasks',
  'action'     => 'modal',
  'method'     => 'modify',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/tasks/overview/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projecttasks',
  'action'     => 'modal',
  'method'     => 'view',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/tasks/remove/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projecttasks',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/tasks/new", [
  'controller' => 'projecttasks',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/tasks/update/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projecttasks',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/tasks/delete/{task:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projecttasks',
  'action'     => 'delete',
])->via(["POST"]);

# END   - ProjectTasksController
# START - ProjectFilesController

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/files", [
  'controller' => 'projectfiles',
  'action'     => 'index',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/files/create", [
  'controller' => 'projectfiles',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/files/remove/{file:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectfiles',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/request/file/{file:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectfiles',
  'action'     => 'requestfile',
]);

$router->add("{$rhyno_url}/download/file/{file:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectfiles',
  'action'     => 'downloadfile',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/files/new", [
  'controller' => 'projectfiles',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/files/delete/{file:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectfiles',
  'action'     => 'delete',
])->via(["POST"]);

# END   - ProjectFilesController
# START - ProjectCategoriesController

$router->add("{$rhyno_url}/project/categories", [
  'controller' => 'projectcategories',
  'action'     => 'index',
]);

$router->add("{$rhyno_url}/project/categories/create", [
  'controller' => 'projectcategories',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/project/categories/modify/{category:[0-9]+}", [
  'controller' => 'projectcategories',
  'action'     => 'modal',
  'method'     => 'modify',
]);

$router->add("{$rhyno_url}/project/categories/remove/{category:[0-9]+}", [
  'controller' => 'projectcategories',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/project/categories/new", [
  'controller' => 'projectcategories',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/categories/update/{category:[0-9]+}", [
  'controller' => 'projectcategories',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/categories/delete/{category:[0-9]+}", [
  'controller' => 'projectcategories',
  'action'     => 'delete',
])->via(["POST"]);
# END   - ProjectCategoriesController

# START - ProjectEstimateRequestsController
$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/requests", [
  'controller' => 'projectestimaterequests',
  'action'     => 'index',
]);
$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/requests/overview/{request:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimaterequests',
  'action'     => 'modal',
  'method'     => 'view',
]);
$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/requests/remove/{request:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimaterequests',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/requests/update/{request:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimaterequests',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/requests/delete/{request:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimaterequests',
  'action'     => 'delete',
])->via(["POST"]);
# END   - ProjectEstimateRequestsController

# START - ProjectEstimatesController
$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates", [
  'controller' => 'projectestimates',
  'action'     => 'index',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/create", [
  'controller' => 'projectestimates',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/modify/{estimate:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimates',
  'action'     => 'modal',
  'method'     => 'modify',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/create/request", [
  'controller' => 'projectestimates',
  'action'     => 'modal',
  'method'     => 'request',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/request", [
  'controller' => 'projectestimates',
  'action'     => 'request',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/remove/{estimate:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimates',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/overview/{estimate:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimates',
  'action'     => 'overview',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/decline/{estimate:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimates',
  'action'     => 'modal',
  'method'     => 'decline',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/accept/{estimate:[a-zA-Z0-9\_\-\.]+}/submit", [
  'controller' => 'projectestimates',
  'action'     => 'submit',
  'method'     => 'accept',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/decline/{estimate:[a-zA-Z0-9\_\-\.]+}/submit", [
  'controller' => 'projectestimates',
  'action'     => 'submit',
  'method'     => 'decline',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/new", [
  'controller' => 'projectestimates',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/update/{estimate:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimates',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/delete/{estimate:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimates',
  'action'     => 'delete',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/send/{estimate:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimates',
  'action'     => 'send',
])->via(["POST"]);

# END   - ProjectEstimatesController
# START - ProjectEstimateItemsController

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/{estimate:[a-zA-Z0-9\_\-\.]+}/item/create", [
  'controller' => 'projectestimateitems',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/{estimate:[a-zA-Z0-9\_\-\.]+}/item/modify/{item:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimateitems',
  'action'     => 'modal',
  'method'     => 'modify',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/{estimate:[a-zA-Z0-9\_\-\.]+}/item/remove/{item:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimateitems',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/{estimate:[a-zA-Z0-9\_\-\.]+}/item/new", [
  'controller' => 'projectestimateitems',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/{estimate:[a-zA-Z0-9\_\-\.]+}/item/update/{item:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimateitems',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/estimates/{estimate:[a-zA-Z0-9\_\-\.]+}/item/delete/{item:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectestimateitems',
  'action'     => 'delete',
])->via(["POST"]);

# END   - ProjectEstimateItemsController
# START - ProjectInvoicesController

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices", [
  'controller' => 'projectinvoices',
  'action'     => 'index',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/create", [
  'controller' => 'projectinvoices',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/modify/{invoice:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoices',
  'action'     => 'modal',
  'method'     => 'modify',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/remove/{invoice:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoices',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/overview/{invoice:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoices',
  'action'     => 'overview',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/new", [
  'controller' => 'projectinvoices',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/update/{invoice:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoices',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/delete/{invoice:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoices',
  'action'     => 'delete',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/cancel/{invoice:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoices',
  'action'     => 'status',
  'method'     => 'cancel'
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/set/{invoice:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoices',
  'action'     => 'status',
  'method'     => 'set'
])->via(["POST"]);

# END   - ProjectInvoicesController
# START - ProjectInvoiceItemsController

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/{invoice:[a-zA-Z0-9\_\-\.]+}/item/create", [
  'controller' => 'projectinvoiceitems',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/{invoice:[a-zA-Z0-9\_\-\.]+}/item/modify/{item:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoiceitems',
  'action'     => 'modal',
  'method'     => 'modify',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/{invoice:[a-zA-Z0-9\_\-\.]+}/item/remove/{item:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoiceitems',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/{invoice:[a-zA-Z0-9\_\-\.]+}/item/new", [
  'controller' => 'projectinvoiceitems',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/{invoice:[a-zA-Z0-9\_\-\.]+}/item/update/{item:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoiceitems',
  'action'     => 'update',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/{invoice:[a-zA-Z0-9\_\-\.]+}/item/delete/{item:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectinvoiceitems',
  'action'     => 'delete',
])->via(["POST"]);

# END   - ProjectInvoiceItemsController
# START - ProjectPaymentsController

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/payments", [
  'controller' => 'projectpayments',
  'action'     => 'index',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/payments/create", [
  'controller' => 'projectpayments',
  'action'     => 'modal',
  'method'     => 'create',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/payments/remove/{payment:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectpayments',
  'action'     => 'modal',
  'method'     => 'remove',
]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/payments/new", [
  'controller' => 'projectpayments',
  'action'     => 'new',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/payments/delete/{payment:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectpayments',
  'action'     => 'delete',
])->via(["POST"]);

$router->add("{$rhyno_url}/payments/verification/paypal/{project:[a-zA-Z0-9\_\-\.]+}/{invoice:[a-zA-Z0-9\_\-\.]+}", [
  'controller' => 'projectpayments',
  'action'     => 'paypalverification',
])->via(["GET"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/{invoice:[a-zA-Z0-9\_\-\.]+}/pay/paypal", [
  'controller' => 'projectpayments',
  'action'     => 'paypal',
])->via(["POST"]);

$router->add("{$rhyno_url}/project/{project:[a-zA-Z0-9\_\-\.]+}/invoices/{invoice:[a-zA-Z0-9\_\-\.]+}/pay/stripe", [
  'controller' => 'projectpayments',
  'action'     => 'stripe',
])->via(["POST"]);
# END   - ProjectPaymentsController

# START - SettingsAdministratorsController
$router->add("{$rhyno_url}/settings/administrators", [
  'controller' => 'settingsadministrators',
  'action'     => 'index',
]);
$router->add("{$rhyno_url}/settings/administrators/manage", [
  'controller' => 'settingsadministrators',
  'action'     => 'modal',
  'method'     => 'manage',
]);
$router->add("{$rhyno_url}/settings/administrators/save", [
  'controller' => 'settingsadministrators',
  'action'     => 'save',
])->via(["POST"]);
# END   - SettingsAdministratorsController

# START - SettingsEmailController
$router->add("{$rhyno_url}/settings/email", [
  'controller' => 'settingsemail',
  'action'     => 'index',
]);
$router->add("{$rhyno_url}/settings/email/save", [
  'controller' => 'settingsemail',
  'action'     => 'save',
])->via(["POST"]);
$router->add("{$rhyno_url}/settings/email/send", [
  'controller' => 'settingsemail',
  'action'     => 'send',
])->via(["POST"]);
# END   - SettingsEmailController

# START - SettingsServerController
$router->add("{$rhyno_url}/settings/server", [
  'controller' => 'settingsserver',
  'action'     => 'index',
]);
$router->add("{$rhyno_url}/settings/server/save", [
  'controller' => 'settingsserver',
  'action'     => 'save',
])->via(["POST"]);
# END   - SettingsServerController

# START - SettingsPermissionsController
$router->add("{$rhyno_url}/settings/permissions", [
  'controller' => 'settingspermissions',
  'action'     => 'index',
]);
$router->add("{$rhyno_url}/settings/permissions/save/members", [
  'controller' => 'settingspermissions',
  'action'     => 'save',
  'method'     => 'members'
])->via(["POST"]);
$router->add("{$rhyno_url}/settings/permissions/save/clients", [
  'controller' => 'settingspermissions',
  'action'     => 'save',
  'method'     => 'clients'
])->via(["POST"]);
# END   - SettingsPermissionsController

# START - SettingsNotificationsController
$router->add("{$rhyno_url}/settings/notifications", [
  'controller' => 'settingsnotifications',
  'action'     => 'index',
]);
$router->add("{$rhyno_url}/settings/notifications/save/members", [
  'controller' => 'settingsnotifications',
  'action'     => 'save',
  'method'     => 'members'
])->via(["POST"]);
$router->add("{$rhyno_url}/settings/notifications/save/clients", [
  'controller' => 'settingsnotifications',
  'action'     => 'save',
  'method'     => 'clients'
])->via(["POST"]);
# END   - SettingsNotificationsController

# START - SettingsNotificationsController
$router->add("{$rhyno_url}/settings/payments", [
  'controller' => 'settingspayments',
  'action'     => 'index',
]);
$router->add("{$rhyno_url}/settings/payments/paypal/save", [
  'controller' => 'settingspayments',
  'action'     => 'save',
  'method'     => 'paypal'
])->via(["POST"]);
$router->add("{$rhyno_url}/settings/payments/stripe/save", [
  'controller' => 'settingspayments',
  'action'     => 'save',
  'method'     => 'stripe'
])->via(["POST"]);
$router->add("{$rhyno_url}/settings/payments/taxes/save", [
  'controller' => 'settingspayments',
  'action'     => 'save',
  'method'     => 'taxes'
])->via(["POST"]);
# END   - SettingsNotificationsController
