<?php

namespace App\Controllers;

use App\Model\Friend;

class HomeController extends AppController
{
    public function index()
    {
        $this->view['friends'] = Friend::getAll();
    }

    public function add()
    {
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                echo "on est sur du get";
                break;

            case 'POST':
                Friend::add($_POST);
                header("Location: ./index", true, 302);
                exit;
                break;
        }
    }
}
