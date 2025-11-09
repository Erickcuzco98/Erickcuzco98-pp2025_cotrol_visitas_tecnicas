<?php

namespace App\Controllers;
use App\Models\VisitasModel;
use CodeIgniter\Controller;

class Tecnico extends Controller
{
    /** ✅ Panel principal del técnico */
    public function index()
    {
        return view('tecnico/dashboard');
    }

    /** ✅ Mostrar visitas asignadas con buscador y vista elegante */
    public function visitas()
    {
        $visitasModel = new VisitasModel();
        $busqueda = trim($this->request->getGet('buscar'));

        if ($busqueda !== '') {
            $data['visitas'] = $visitasModel
                ->groupStart()
                    ->like('cliente', $busqueda)
                    ->orLike('direccion', $busqueda)
                    ->orLike('descripcion', $busqueda)
                ->groupEnd()
                ->orderBy('fecha_visita', 'ASC')
                ->findAll();
        } else {
            $data['visitas'] = $visitasModel->orderBy('fecha_visita', 'ASC')->findAll();
        }

        $data['busqueda'] = $busqueda;
        return view('tecnico/visitas', $data);
    }

    /** ✅ Cambiar estado de visita */
    public function actualizarEstado($id)
    {
        $visitasModel = new VisitasModel();
        $nuevoEstado = $this->request->getPost('estado');

        if ($visitasModel->find($id)) {
            $visitasModel->update($id, ['estado' => $nuevoEstado]);
            return redirect()->to(base_url('tecnico/visitas'))->with('msg', '✅ Estado actualizado correctamente');
        }

        return redirect()->to(base_url('tecnico/visitas'))->with('error', '❌ No se encontró la visita.');
    }

    /** ✅ Perfil del técnico */
    public function perfil()
    {
        // Recuperar información desde la sesión
        $session = session();
        $data = [
            'nombre' => $session->get('nombre'),
            'email'  => $session->get('email'),
            'rol'    => $session->get('rol')
        ];

        return view('tecnico/perfil', $data);
    }

    /** ✅ Reportes del técnico */
    public function reportes()
    {
        return view('tecnico/reportes');
    }

    /** ✅ Soporte técnico */
    public function soporte()
    {
        return view('tecnico/soporte');
    }
}