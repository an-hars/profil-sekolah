<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string

    {
         $data = [
        'pageTitle' => 'Homepage Universitas'
    ];
        return view('homepage', $data);
    }
}
