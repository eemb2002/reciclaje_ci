<?php
namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        helper(['form']);
        return view('auth/login');
    }

    public function doLogin()
    {
        $session = session();
        $model = new UserModel();
        
        $username = $this->request->getPost('usuario');
        $password = $this->request->getPost('password');

        $user = $model->where('usuario', $username)->first();

        if($user && password_verify($password, $user['password'])){
            $session->set([
                'id_usuario' => $user['id_usuario'],
                'usuario'   => $user['usuario'],
                'rol'        => $user['rol'],
                'logged_in'  => true
            ]);
            return redirect()->to('/dashboard');
        } else {
            return redirect()->back()->with('error', 'Usuario o contraseña incorrectos');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
