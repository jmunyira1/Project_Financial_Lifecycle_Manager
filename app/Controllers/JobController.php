<?php

namespace App\Controllers;

use App\Core\BaseController;

use App\Models\Job;
use App\Models\Client;
use App\Models\JobCost;
use App\Models\Payment;
use App\Models\Deliverable;

class JobController extends BaseController
{
    public function index()
    {
        $jobs = Job::all();
        $this->view('jobs/index', compact('jobs'));
    }

    public function create()
    {
        $clients = Client::all();
        $this->view('jobs/create', compact('clients'));
    }

    public function store()
    {
        Job::insert([
            'client_id' => $_POST['client_id'],
            'title' => $_POST['title'],
            'description' => $_POST['description'],
            'due_date' => $_POST['due_date'],
            'status' => $_POST['status'] ?? 'pending'
        ]);

        $this->redirect('/jobs');
    }

    public function show($id)
    {
        $job = Job::find($id);


        $client = Client::find($job['client_id']);
        $costs = JobCost::where('job_id', $id); 
        $payments = Payment::where('job_id', $id);
        $deliverables = Deliverable::where('job_id', $id);
        $totalDeliverablesValue = 0;
        foreach ($deliverables as $d) {
            $totalDeliverablesValue += $d['total_price'];
        }

        $totalCost = array_sum(array_column($costs, 'amount'));
        $totalPaid = array_sum(array_column($payments, 'amount'));
        $profit = $job['amount'] - $totalCost;
        $balance = $job['amount'] - $totalPaid;

        $this->view('jobs/show', compact('job', 'costs', 'payments', 'totalCost', 'totalPaid', 'profit', 'balance', 'client', 'deliverables', 'totalDeliverablesValue'));
    }
}
