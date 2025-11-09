<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Admin extends Controller
{
    public function index()
    {
        $session = session();

        if (!$session->get('isLoggedIn') || $session->get('rol') !== 'administrador') {
            return redirect()->to('/login');
        }

        return view('admin/dashboard');
    }

    // 🔹 Gestión de Usuarios
    public function usuarios()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('rol') !== 'administrador') {
            return redirect()->to('/login');
        }

        return view('admin/usuarios');
    }

    // 🔹 Gestión de Técnicos
    public function tecnicos()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('rol') !== 'administrador') {
            return redirect()->to('/login');
        }

        return view('admin/tecnicos');
    }

    // 🔹 Reportes
    public function reportes()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('rol') !== 'administrador') {
            return redirect()->to('/login');
        }

        return view('admin/reportes');
    }

    // 🔹 Configuración del sistema
    public function configuracion()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || $session->get('rol') !== 'administrador') {
            return redirect()->to('/login');
        }

        return view('admin/configuracion');
    }
}
