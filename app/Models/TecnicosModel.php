<?php

namespace App\Models;

use CodeIgniter\Model;

class TecnicosModel extends Model
{
    protected $table = 'tecnicos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nombre', 'especialidad', 'telefono', 'email', 'fecha_registro'];
}
