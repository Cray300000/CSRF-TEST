<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class FormController extends BaseController
{
    public function index()
    {
        return view('form');
    }

    public function submit()
{
    // CSRF is validated automatically by the filter
    // If we reach here, CSRF passed
    $user_input = $this->request->getPost('user_input');
    return view('form', ['user_input' => $user_input]);
}
}