<?php

namespace App\Controllers;

use App\Models\TecnicosModel;
use CodeIgniter\Controller;

class Tecnicos extends Controller
{
    protected $tecnicoModel;
    protected $helpers = ['url', 'form'];

    public function __construct()
    {
        $this->tecnicoModel = new TecnicosModel();
    }

    /** ✅ Listar técnicos con búsqueda */
    public function index()
    {
        $busqueda = $this->request->getGet('buscar');

        if ($busqueda) {
            $data['tecnicos'] = $this->tecnicoModel
                ->like('nombre', $busqueda)
                ->orLike('especialidad', $busqueda)
                ->orLike('email', $busqueda)
                ->orderBy('id', 'ASC')
                ->findAll();
        } else {
            $data['tecnicos'] = $this->tecnicoModel->orderBy('id', 'ASC')->findAll();
        }

        $data['busqueda'] = $busqueda;

        // 🔧 Corregida ruta de la vista
        return view('admin/tecnicos/index', $data);
    }

    /** ✅ Formulario de creación */
    public function crear()
    {
        return view('admin/tecnicos/nuevo');
    }

    /** ✅ Guardar nuevo técnico */
    public function guardar()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'nombre' => 'required|min_length[3]',
            'especialidad' => 'required|min_length[3]',
            'telefono' => 'required|min_length[8]',
            'email' => 'required|valid_email'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', '❌ Error al guardar el técnico. Revisa los campos.');
        }

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'especialidad' => $this->request->getPost('especialidad'),
            'telefono' => $this->request->getPost('telefono'),
            'email' => $this->request->getPost('email'),
            'fecha_registro' => date('Y-m-d H:i:s')
        ];

        $this->tecnicoModel->insert($data);
        return redirect()->to(base_url('admin/tecnicos'))->with('msg', '✅ Técnico agregado correctamente');
    }

    /** ✅ Formulario de edición */
    public function editar($id)
    {
        $data['tecnico'] = $this->tecnicoModel->find($id);

        if (!$data['tecnico']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Técnico no encontrado con ID $id");
        }

        // 🔧 Corregida ruta de la vista
        return view('admin/tecnicos/editar', $data);
    }

    /** ✅ Actualizar técnico */
    public function actualizar($id)
    {
        $validation = \Config\Services::validation();

        $rules = [
            'nombre' => 'required|min_length[3]',
            'especialidad' => 'required|min_length[3]',
            'telefono' => 'required|min_length[8]',
            'email' => 'required|valid_email'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', '❌ Error al actualizar el técnico. Revisa los campos.');
        }

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'especialidad' => $this->request->getPost('especialidad'),
            'telefono' => $this->request->getPost('telefono'),
            'email' => $this->request->getPost('email')
        ];

        $this->tecnicoModel->update($id, $data);
        return redirect()->to(base_url('admin/tecnicos'))->with('msg', '🛠️ Técnico actualizado correctamente');
    }

    /** ✅ Eliminar técnico */
    public function eliminar($id)
    {
        if ($this->tecnicoModel->find($id)) {
            $this->tecnicoModel->delete($id);
            return redirect()->to(base_url('admin/tecnicos'))->with('msg', '🗑️ Técnico eliminado correctamente');
        }

        return redirect()->to(base_url('admin/tecnicos'))->with('error', '❌ Técnico no encontrado');
    }
}