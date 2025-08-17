<?php

namespace App\Controllers;

use App\Models\TransporteModel;

class Transportes extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }
    public function index()
    {
        $model = new TransporteModel();
        $data = [
            'transportes' => $model->findAll(),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol')
        ];
        return view('transportes/index', $data);
    }

    public function create()
    {
        $data = [
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol')
        ];
        return view('transportes/create', $data);
    }

    public function store()
    {
        $model = new TransporteModel();
        $model->save([
            'placa'     => $this->request->getPost('placa'),
            'tipo'      => $this->request->getPost('tipo'),
            'capacidad' => $this->request->getPost('capacidad'),
        ]);

        return redirect()->to('/transportes');
    }

    public function edit($id)
    {
        $model = new TransporteModel();
        $data = [
            'transporte' => $model->find($id),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol')
        ];
        return view('transportes/edit', $data);
    }

    public function update($id)
    {
        $model = new TransporteModel();
        $model->update($id, [
            'placa'     => $this->request->getPost('placa'),
            'tipo'      => $this->request->getPost('tipo'),
            'capacidad' => $this->request->getPost('capacidad'),
        ]);

        return redirect()->to('/transportes');
    }

    public function delete($id)
    {
        $model = new TransporteModel();
        $model->delete($id);

        return redirect()->to('/transportes');
    }
}
