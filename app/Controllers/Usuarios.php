<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use CodeIgniter\Controller;

class Usuarios extends Controller
{
    protected $usuarioModel;
    protected $helpers = ['url', 'form'];

    public function __construct()
    {
        $this->usuarioModel = new UsuariosModel();
    }

    /**
     * Mostrar lista de usuarios (orden ascendente del 1 al último)
     */
    public function index()
    {
        $data['usuarios'] = $this->usuarioModel->orderBy('id', 'ASC')->findAll();
        return view('admin/usuarios/index', $data);
    }

    /**
     * Formulario para crear un nuevo usuario
     */
    public function crear()
    {
        return view('admin/usuarios/nuevo');
    }

    /**
     * Guardar nuevo usuario en la base de datos
     */
    public function guardar()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'nombre'   => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[usuarios.email]',
            'password' => 'required|min_length[4]',
            'rol'      => 'required'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nombre'   => $this->request->getPost('nombre'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'), // según tu BD en texto plano
            'rol'      => $this->request->getPost('rol'),
            'fecha_registro' => date('Y-m-d H:i:s')
        ];

        try {
            $this->usuarioModel->insert($data);
            return redirect()->to(base_url('usuarios'))->with('msg', '✅ Usuario agregado correctamente');
        } catch (\Exception $e) {
            log_message('error', 'Error al guardar usuario: ' . $e->getMessage());
            return redirect()->back()->with('errors', ['db' => 'Error al guardar el usuario.']);
        }
    }

    /**
     * Formulario para editar usuario existente
     */
    public function editar($id)
    {
        $data['usuario'] = $this->usuarioModel->find($id);

        if (!$data['usuario']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Usuario no encontrado con ID $id");
        }

        return view('admin/usuarios/editar', $data);
    }

    /**
     * Actualizar usuario existente
     */
    public function actualizar($id)
    {
        $usuarioExistente = $this->usuarioModel->find($id);
        if (!$usuarioExistente) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Usuario no encontrado con ID $id");
        }

        $emailIngresado = $this->request->getPost('email');
        $reglaEmail = 'required|valid_email';
        if ($emailIngresado !== $usuarioExistente['email']) {
            $reglaEmail .= '|is_unique[usuarios.email]';
        }

        $rules = [
            'nombre'   => 'required|min_length[3]',
            'email'    => $reglaEmail,
            'password' => 'required|min_length[4]',
            'rol'      => 'required'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nombre'   => $this->request->getPost('nombre'),
            'email'    => $emailIngresado,
            'password' => $this->request->getPost('password'),
            'rol'      => $this->request->getPost('rol'),
        ];

        $this->usuarioModel->update($id, $data);
        return redirect()->to(base_url('usuarios'))->with('msg', '✅ Usuario actualizado correctamente');
    }

    /**
     * Eliminar usuario
     */
    public function eliminar($id)
    {
        if ($this->usuarioModel->find($id)) {
            $this->usuarioModel->delete($id);
            return redirect()->to(base_url('usuarios'))->with('msg', '🗑️ Usuario eliminado correctamente');
        }

        return redirect()->to(base_url('usuarios'))->with('error', '❌ Usuario no encontrado');
    }
}
