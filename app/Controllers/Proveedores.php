<?php

namespace App\Controllers;

use App\Models\ProveedorModel;

class Proveedores extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    public function index()
    {
        $model = new ProveedorModel();
        $data = [
            'proveedores' => $model->findAll(),
            'username' => $this->session->get('username'),
            'rol' => $this->session->get('rol')
        ];
        return view('proveedores/index', $data);
    }

    public function create()
    {
        $data = [
            'username' => $this->session->get('username'),
            'rol' => $this->session->get('rol')
        ];
        return view('proveedores/create', $data);
    }

    public function store()
    {
        $model = new ProveedorModel();
        $model->save([
            'nombre' => $this->request->getPost('nombre'),
            'tipo_residuo' => $this->request->getPost('tipo_residuo'),
            'telefono' => $this->request->getPost('telefono'),
        ]);
        return redirect()->to('/proveedores');
    }

    public function edit($id)
    {
        $model = new ProveedorModel();
        $data = [
            'proveedor' => $model->find($id),
            'username' => $this->session->get('username'),
            'rol' => $this->session->get('rol')
        ];
        return view('proveedores/edit', $data);
    }

    public function update($id)
    {
        $model = new ProveedorModel();
        $model->update($id, [
            'nombre' => $this->request->getPost('nombre'),
            'tipo_residuo' => $this->request->getPost('tipo_residuo'),
            'telefono' => $this->request->getPost('telefono'),
        ]);
        return redirect()->to('/proveedores');
    }

    public function delete($id)
    {
        $model = new ProveedorModel();
        $model->delete($id);
        return redirect()->to('/proveedores');
    }
}
