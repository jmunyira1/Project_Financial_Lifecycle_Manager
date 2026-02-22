<?php
namespace App\Controllers;

use App\Core\BaseController;


use App\Models\JobCost;
use App\Models\Job;

class JobCostController extends BaseController
{
    // Show add cost form
    

    // Handle storing cost
    public function store($job_id)
    {
        $job = Job::find($job_id);
        if (!$job) {
            http_response_code(404);
            echo "Job not found.";
            return;
        }

        JobCost::insert([
            'job_id'     => $job_id,
            'title'      => $_POST['title'],
            'amount'     => $_POST['amount'],
            'incurred_on'=> $_POST['incurred_on'] ?: date('Y-m-d'),
            'notes'      => $_POST['notes']
        ]);

        $this->redirect('/jobs/' . $job_id);
        exit;
    }
}
