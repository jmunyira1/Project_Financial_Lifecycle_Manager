<?php

$router->map('GET', '/', function ($router) {
  $_SESSION['pageTitle'] = 'Dashboard';
  require_once BASE_PATH . '/app/views/home.php';
}, 'home');

$router->map('GET', '/clients', 'ClientController#index', 'clients');
$router->map('POST', '/clients/store', 'ClientController#store', 'clients.store');
$router->map('GET', '/clients/[i:id]/edit', 'ClientController#edit', 'clients.edit');
$router->map('POST', '/clients/[i:id]/update', 'ClientController#update', 'clients.update');
$router->map('GET', '/clients/[i:id]', 'ClientController#show', 'clients.show');


// JOB ROUTES
$router->map('GET', '/jobs', 'JobController#index', 'jobs');
$router->map('GET', '/jobs/create', 'JobController#create', 'jobs.create');
$router->map('POST', '/jobs/store', 'JobController#store', 'jobs.store');
$router->map('GET', '/jobs/[i:id]', 'JobController#show', 'jobs.show');

// PAYMENT ROUTES
$router->map('POST', '/jobs/[i:job_id]/payments/store', 'PaymentController#store', 'payments.store');

// JOB COST ROUTES
$router->map('GET', '/jobs/[i:job_id]/costs/add', 'JobCostController#create', 'job_costs.create');
$router->map('POST', '/jobs/[i:job_id]/costs/store', 'JobCostController#store', 'job_costs.store');

//Deliverables ROUTES
$router->map('POST', '/jobs/[i:job_id]/deliverables/store', 'DeliverableController#store', 'deliverables.store');
$router->map('POST', '/deliverables/[i:id]/update', 'DeliverableController#update', 'deliverables.update');

//INVOICE ROUTES
$router->map('GET', '/invoices/[i:job_id]', 'DocumentController#invoice', 'invoice');
$router->map('GET', '/quotations/[i:job_id]', 'DocumentController#quotation', 'quotation');
$router->map('GET', '/receipts/[i:job_id]', 'DocumentController#receipt', 'receipt');
