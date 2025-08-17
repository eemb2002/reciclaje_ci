<?php

namespace App\Models;

use CodeIgniter\Model;

class CentroModel extends Model
{
    protected $table = 'centros_acopio';
    protected $primaryKey = 'id_centro';
    protected $allowedFields = ['nombre', 'direccion'];
}
