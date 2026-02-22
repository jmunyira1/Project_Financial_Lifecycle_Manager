<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Client;
use App\Models\Job;

class ClientController extends BaseController
{
    public function index()
    {
        $_SESSION['pageTitle'] = 'Clients';
        $clients = Client::all();
        $this->view('clients/index', compact('clients'));
    }

    public function store()
    {
        Client::insert($_POST);
        $this->redirect('/clients');
    }

    public function edit($id)
    {
        $_SESSION['pageTitle'] = 'Edit Client';
        $client = Client::find($id);
        $this->view('clients/edit', compact('client'));
    }

    public function update($id)
    {
        Client::updateById($id, $_POST);
        $this->redirect('/clients');
    }

    public function delete($id)
    {
        Client::deleteById($id);
        $this->redirect('/clients');
    }
    public function show($id)
    {
        $_SESSION['pageTitle'] = 'Client Details';
        $client = Client::find($id);

        if (!$client) {
            header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
            echo "Client not found.";
            return;
        }

        $jobs = Job::findByClientId($id); // fetch client jobs

        $this->view('clients/show', compact('client', 'jobs'));
    }
}
