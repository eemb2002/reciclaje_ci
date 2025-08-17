<?php

namespace App\Controllers;

use App\Models\EmpleadoModel;

class Empleados extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    public function index()
    {
        $model = new EmpleadoModel();
        $data = [
            'empleados' => $model->findAll(),
            'username' => $this->session->get('username'),
            'rol' => $this->session->get('rol')
        ];
        return view('empleados/index', $data);
    }

    public function create()
    {
        $data = [
            'username' => $this->session->get('username'),
            'rol' => $this->session->get('rol')
        ];
        return view('empleados/create', $data);
    }

    public function store()
    {
        $model = new EmpleadoModel();
        $model->save([
            'nombre' => $this->request->getPost('nombre'),
            'cargo' => $this->request->getPost('cargo'),
        ]);
        return redirect()->to('/empleados');
    }

    public function edit($id)
    {
        $model = new EmpleadoModel();
        $data = [
            'empleado' => $model->find($id),
            'username' => $this->session->get('username'),
            'rol' => $this->session->get('rol')
        ];
        return view('empleados/edit', $data);
    }

    public function update($id)
    {
        $model = new EmpleadoModel();
        $model->update($id, [
            'nombre' => $this->request->getPost('nombre'),
            'cargo' => $this->request->getPost('cargo'),
        ]);
        return redirect()->to('/empleados');
    }

    public function delete($id)
    {
        $model = new EmpleadoModel();
        $model->delete($id);
        return redirect()->to('/empleados');
    }
}
