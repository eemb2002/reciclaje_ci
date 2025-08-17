<?php

namespace App\Models;

use CodeIgniter\Model;

class RecoleccionModel extends Model
{
    protected $table = 'recolecciones';
    protected $primaryKey = 'id_recoleccion';
    protected $allowedFields = [
        'id_cliente', 'id_proveedor', 'id_empleado',
        'id_material', 'id_centro', 'id_transporte',
        'fecha', 'cantidad'
    ];
}
