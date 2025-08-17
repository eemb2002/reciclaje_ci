<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\EmpleadoModel;

class Usuarios extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    public function index()
    {
        $model = new UserModel();
        $data = [
            'usuarios' => $model->select('usuarios.*, empleados.nombre AS empleado_nombre')
                                ->join('empleados', 'empleados.id_empleado = usuarios.id_empleado', 'left')
                                ->findAll(),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol'),
            'title' => 'Gestión de Usuarios'
        ];

        return view('usuarios/index', $data);
    }

    public function create()
    {
        $empleadoModel = new EmpleadoModel();
        $data = [
            'empleados' => $empleadoModel->findAll(),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol'),
            'title' => 'Nuevo Usuario'
        ];
        return view('usuarios/create', $data);
    }

    public function store()
    {
        $model = new UserModel();
        $model->save([
            'usuario' => $this->request->getPost('usuario'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'rol' => $this->request->getPost('rol'),
            'id_empleado' => $this->request->getPost('id_empleado')
        ]);

        return redirect()->to('/usuarios');
    }

    public function edit($id)
    {
        $model = new UserModel();
        $empleadoModel = new EmpleadoModel();
        $data = [
            'usuario' => $model->find($id),
            'empleados' => $empleadoModel->findAll(),
            'username' => $this->session->get('usuario'),
            'rol' => $this->session->get('rol'),
            'title' => 'Editar Usuario'
        ];
        return view('usuarios/edit', $data);
    }

    public function update($id)
    {
        $model = new UserModel();
        $data = [
            'usuario' => $this->request->getPost('usuario'),
            'rol' => $this->request->getPost('rol'),
            'id_empleado' => $this->request->getPost('id_empleado')
        ];
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        $model->update($id, $data);
        return redirect()->to('/usuarios');
    }

    public function delete($id)
    {
        $model = new UserModel();
        $model->delete($id);
        return redirect()->to('/usuarios');
    }
}
