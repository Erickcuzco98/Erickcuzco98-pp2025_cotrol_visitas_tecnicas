<?php
namespace App\Models;
use CodeIgniter\Model;

class VisitasModel extends Model
{
    protected $table = 'visitas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'tecnico_id',
        'cliente',
        'direccion',
        'descripcion',
        'fecha_visita',
        'estado'
    ];
}
