<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use CodeIgniter\Controller;

class Encriptar extends Controller
{
    public function index()
    {
        $usuarioModel = new UsuariosModel();
        $usuarios = $usuarioModel->findAll();

        foreach ($usuarios as $user) {
            if (password_get_info($user['password'])['algo'] === 0) { // si no está cifrada
                $hash = password_hash($user['password'], PASSWORD_DEFAULT);
                $usuarioModel->update($user['id'], ['password' => $hash]);
                echo "Contraseña cifrada para usuario: {$user['email']}<br>";
            }
        }
    }
}
