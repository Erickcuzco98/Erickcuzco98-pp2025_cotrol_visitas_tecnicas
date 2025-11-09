<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // Verificar sesión activa
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('/login'));
        }

        // Redirigir según el rol
        $rol = session()->get('usuario_rol');

        switch ($rol) {
            case 'administrador':
                return view('admin_dashboard');
            case 'técnico':
                return view('tecnico_dashboard');
            default:
                session()->setFlashdata('error', 'Rol no autorizado.');
                return redirect()->to(base_url('/login'));
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('/login'));
    }
}