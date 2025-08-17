<?php

namespace App\Controllers;

use App\Models\PagoModel;
use App\Models\RecoleccionModel;

class Pagos extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    public function index()
{
    $db = \Config\Database::connect();
    $builder = $db->table('pagos pa')
        ->select('pa.id_pago, pa.monto, pa.metodo_pago, pa.fecha,
                  r.fecha AS fecha_recoleccion,
                  c.nombre AS cliente_nombre,
                  p.nombre AS proveedor_nombre,
                  m.nombre AS material_nombre')
        ->join('recolecciones r', 'r.id_recoleccion = pa.id_recoleccion', 'left')
        ->join('clientes c', 'c.id_cliente = r.id_cliente', 'left')
        ->join('proveedores p', 'p.id_proveedor = r.id_proveedor', 'left')
        ->join('materiales m', 'm.id_material = r.id_material', 'left');

    $data['pagos'] = $builder->get()->getResultArray();
    $data['username'] = $this->session->get('usuario');
    $data['rol'] = $this->session->get('rol');

    return view('pagos/index', $data);
}

    public function create()
    {
        $recoleccionModel = new RecoleccionModel();
        $data = [
            'recolecciones' => $recoleccionModel->findAll(),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol'),
            'title' => 'Nuevo Pago'
        ];
        return view('pagos/create', $data);
    }

    public function store()
    {
        $model = new PagoModel();
        $model->save([
            'id_recoleccion' => $this->request->getPost('id_recoleccion'),
            'monto' => $this->request->getPost('monto'),
            'metodo_pago' => $this->request->getPost('metodo_pago'),
            'fecha' => $this->request->getPost('fecha'),
        ]);
        return redirect()->to('/pagos');
    }

    public function edit($id)
    {
        $model = new PagoModel();
        $recoleccionModel = new RecoleccionModel();
        $data = [
            'pago' => $model->find($id),
            'recolecciones' => $recoleccionModel->findAll(),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol'),
            'title' => 'Editar Pago'
        ];
        return view('pagos/edit', $data);
    }

    public function update($id)
    {
        $model = new PagoModel();
        $model->update($id, [
            'id_recoleccion' => $this->request->getPost('id_recoleccion'),
            'monto' => $this->request->getPost('monto'),
            'metodo_pago' => $this->request->getPost('metodo_pago'),
            'fecha' => $this->request->getPost('fecha'),
        ]);
        return redirect()->to('/pagos');
    }

    public function delete($id)
    {
        $model = new PagoModel();
        $model->delete($id);
        return redirect()->to('/pagos');
    }
}
