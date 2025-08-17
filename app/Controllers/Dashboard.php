<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'username' => session()->get('usuario'),
            'rol' => session()->get('rol')
        ];
        return view('dashboard', $data);
    }
}
