<?php


namespace App\Controllers; 

use App\Models\ClienteModel;

class Clientes extends BaseController
{
    protected $session;

    
    public function __construct()
    {
        $this->session = session();
    }

    public function index()
    {
        $model = new ClienteModel();

        $data = [
            'clientes' => $model->findAll(),
            'username' => $this->session->get('usuario'),
            'rol'      => $this->session->get('rol'),
            'title'    => 'Gestión de Clientes'
        ];

        return view('clientes/index', $data);
    }

    public function create()
    {
        $data = [
            'username' => $this->session->get('usuario'),
            'rol'      => $this->session->get('rol'),
            'title'    => 'Nuevo Cliente'
        ];

        return view('clientes/create', $data);
    }

    public function store()
    {
        $model = new ClienteModel();
        $model->save([
            'nombre'    => $this->request->getPost('nombre'),
            'direccion' => $this->request->getPost('direccion'),
            'telefono'  => $this->request->getPost('telefono'),
        ]);

        return redirect()->to('/clientes');
    }

    public function edit($id)
    {
        $model = new ClienteModel();

        $data = [
            'cliente'  => $model->find($id),
            'username' => $this->session->get('usuario'),
            'rol'      => $this->session->get('rol'),
            'title'    => 'Editar Cliente'
        ];

        return view('clientes/edit', $data);
    }

    public function update($id)
    {
        $model = new ClienteModel();
        $model->update($id, [
            'nombre'    => $this->request->getPost('nombre'),
            'direccion' => $this->request->getPost('direccion'),
            'telefono'  => $this->request->getPost('telefono'),
        ]);

        return redirect()->to('/clientes');
    }

    public function delete($id)
    {
        $model = new ClienteModel();
        $model->delete($id);

        return redirect()->to('/clientes');
    }
}
