<?php //src/Controller/PersonsController.php

namespace App\Controller;

use App\Controller\AppController;

class PersonsController extends AppController
{
    public function index()
    {
        $persons = $this->Persons->find('all');
        $this->set(compact('persons'));
    }

    public function view($id = null)
    {
        $person = $this->Persons->get($id);
        $this->set(compact('person'));
    }
}
