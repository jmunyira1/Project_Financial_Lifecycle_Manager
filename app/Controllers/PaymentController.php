<?php

namespace App\Controllers;

use App\Core\BaseController;

use App\Models\Payment;

class PaymentController extends BaseController
{
    public function create($job_id)
    {
        $this->view('payments/create', compact('job_id'));
    }

    public function store($job_id)
    {
        Payment::insert([
            'job_id' => $job_id,
            'amount' => $_POST['amount'],
            'type' => $_POST['type'],
            'payment_date' => $_POST['payment_date'],
            'character1' => $_POST['character'],
        ]);

        $this->redirect("/jobs/$job_id");
    }
}
