<?php

namespace App\Controllers;

use App\Core\BaseController;

use App\Models\Deliverable;

class DeliverableController extends BaseController
{
    public function store($job_id)
    {
        Deliverable::insert([
            'job_id' => $job_id,
            'name' => $_POST['name'],
            'quantity' => $_POST['quantity'],
            'unit_price' => $_POST['unit_price']
        ]);

        $this->redirect("/jobs/$job_id");
    }

    public function update($id)
    {
        Deliverable::updateById($id, [
            'name' => $_POST['name'],
            'quantity' => $_POST['quantity'],
            'unit_price' => $_POST['unit_price']
        ]);
        $this->redirect("/jobs/" . $_POST['job_id']);
        exit;
    }
}
