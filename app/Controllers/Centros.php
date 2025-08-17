<?php

namespace App\Controllers;

use App\Models\CentroModel;

class Centros extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    public function index()
    {
        $model = new CentroModel();
        $data = [
            'centros' => $model->findAll(),
            'username' => $this->session->get('username'),
            'rol' => $this->session->get('rol')
        ];
        return view('centros/index', $data);
    }

    public function create()
    {
        $data = [
            'username' => $this->session->get('username'),
            'rol' => $this->session->get('rol')
        ];
        return view('centros/create', $data);
    }

    public function store()
    {
        $model = new CentroModel();
        $model->save([
            'nombre' => $this->request->getPost('nombre'),
            'direccion' => $this->request->getPost('direccion'),
        ]);
        return redirect()->to('/centros');
    }

    public function edit($id)
    {
        $model = new CentroModel();
        $data = [
            'centro' => $model->find($id),
            'username' => $this->session->get('username'),
            'rol' => $this->session->get('rol')
        ];
        return view('centros/edit', $data);
    }

    public function update($id)
    {
        $model = new CentroModel();
        $model->update($id, [
            'nombre' => $this->request->getPost('nombre'),
            'direccion' => $this->request->getPost('direccion'),
        ]);
        return redirect()->to('/centros');
    }

    public function delete($id)
    {
        $model = new CentroModel();
        $model->delete($id);
        return redirect()->to('/centros');
    }
}
