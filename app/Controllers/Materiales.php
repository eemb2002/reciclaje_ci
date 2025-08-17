<?php

namespace App\Controllers;

use App\Models\MaterialModel;

class Materiales extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    public function index()
    {
        $model = new MaterialModel();
        $data = [
            'materiales' => $model->findAll(),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol')
        ];
        return view('materiales/index', $data);
    }

    public function create()
    {
        $data = [
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol'),
            'title'    => 'Nuevo Material'
        ];
        return view('materiales/create', $data);
    }

    public function store()
    {
        $model = new MaterialModel();
        $model->save([
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
        ]);
        return redirect()->to('/materiales');
    }

    public function edit($id)
    {
        $model = new MaterialModel();
        $data = [
            'material' => $model->find($id),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol')
        ];
        return view('materiales/edit', $data);
    }

    public function update($id)
    {
        $model = new MaterialModel();
        $model->update($id, [
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
        ]);
        return redirect()->to('/materiales');
    }

    public function delete($id)
    {
        $model = new MaterialModel();
        $model->delete($id);
        return redirect()->to('/materiales');
    }
}

