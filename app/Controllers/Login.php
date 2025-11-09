<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use CodeIgniter\Controller;

class Login extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function authenticate()
    {
        $session = session();
        $usuarioModel = new UsuariosModel();

        $email = trim($this->request->getPost('email'));
        $password = trim($this->request->getPost('password'));
        $rol = strtolower(trim($this->request->getPost('rol')));

        // Buscar usuario por email
        $usuario = $usuarioModel->where('email', $email)->first();

        if (!$usuario) {
            $session->setFlashdata('error', '❌ Usuario no encontrado');
            return redirect()->to('/login');
        }

        // Validar contraseña (texto plano)
        if ($usuario['password'] !== $password) {
            $session->setFlashdata('error', '⚠️ Contraseña incorrecta');
            return redirect()->to('/login');
        }

        // Validar rol
        if (strtolower($usuario['rol']) !== $rol) {
            $session->setFlashdata('error', '⚠️ El rol seleccionado no coincide con tu cuenta');
            return redirect()->to('/login');
        }

        // Guardar sesión
        $sessionData = [
            'id'         => $usuario['id'],
            'nombre'     => $usuario['nombre'],
            'email'      => $usuario['email'],
            'rol'        => strtolower($usuario['rol']),
            'isLoggedIn' => true
        ];
        $session->set($sessionData);

        // Redirección según rol
        switch ($sessionData['rol']) {
            case 'administrador':
                return redirect()->to(base_url('admin'));
            case 'tecnico':
                return redirect()->to(base_url('tecnico'));
            default:
                $session->setFlashdata('error', 'Rol no válido');
                return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
