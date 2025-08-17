<?php

namespace App\Controllers;

use App\Models\RecoleccionModel;
use App\Models\ClienteModel;
use App\Models\ProveedorModel;
use App\Models\MaterialModel;

class Recolecciones extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    public function index()
    {
        $model = new RecoleccionModel();
        $data = [
            'recolecciones' => $model->findAll(),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol'),
            'title' => 'Gestión de Recolecciones'
        ];
        return view('recolecciones/index', $data);
    }

    public function create()
    {
        $data = [
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol'),
            'title' => 'Nueva Recolección'
        ];
        return view('recolecciones/create', $data);
    }

    public function store()
    {
        $model = new RecoleccionModel();
        $model->save([
            'id_cliente' => $this->request->getPost('id_cliente'),
            'id_proveedor' => $this->request->getPost('id_proveedor'),
            'id_empleado' => $this->request->getPost('id_empleado'),
            'id_material' => $this->request->getPost('id_material'),
            'id_centro' => $this->request->getPost('id_centro'),
            'id_transporte' => $this->request->getPost('id_transporte'),
            'fecha' => $this->request->getPost('fecha'),
            'cantidad' => $this->request->getPost('cantidad'),
        ]);
        return redirect()->to('/recolecciones');
    }

     public function edit($id)
    {
        $model = new RecoleccionModel();
        $data = [
            'recoleccion' => $model->find($id),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol')
        ];
        return view('recolecciones/edit', $data);
    }

    public function update($id)
    {
        $model = new RecoleccionModel();
        $model->update($id, [
            'id_cliente' => $this->request->getPost('id_cliente'),
            'id_proveedor' => $this->request->getPost('id_proveedor'),
            'id_empleado' => $this->request->getPost('id_empleado'),
            'id_material' => $this->request->getPost('id_material'),
            'id_centro' => $this->request->getPost('id_centro'),
            'id_transporte' => $this->request->getPost('id_transporte'),
            'fecha' => $this->request->getPost('fecha'),
            'cantidad' => $this->request->getPost('cantidad'),
        ]);
        return redirect()->to('/recolecciones');
    }

    public function delete($id)
    {
        $model = new RecoleccionModel();
        $model->delete($id);
        return redirect()->to('/recolecciones');
    }
}
