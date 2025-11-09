<?php

namespace App\Controllers;

use App\Models\VisitasModel;
use CodeIgniter\Controller;

class Visitas extends Controller
{
    public function index()
    {
        $session = session();
        if ($session->get('rol') !== 'tecnico') {
            return redirect()->to('/login');
        }

        $model = new VisitasModel();
        $data['visitas'] = $model->where('tecnico_id', $session->get('id'))->findAll();

        return view('tecnico/visitas_listar', $data);
    }

    public function create()
    {
        return view('tecnico/visitas_form');
    }

    public function store()
    {
        $session = session();
        $model = new VisitasModel();
        $model->insert([
            'tecnico_id' => $session->get('id'),
            'cliente' => $this->request->getPost('cliente'),
            'direccion' => $this->request->getPost('direccion'),
            'descripcion' => $this->request->getPost('descripcion'),
            'fecha_visita' => $this->request->getPost('fecha_visita'),
        ]);

        return redirect()->to('/visitas')->with('success', 'Visita registrada correctamente');
    }

    public function delete($id)
    {
        $model = new VisitasModel();
        $model->delete($id);
        return redirect()->to('/visitas')->with('success', 'Visita eliminada');
    }
}
