<?php

namespace App\Models;

use CodeIgniter\Model;

class TransporteModel extends Model
{
    protected $table = 'transportes';
    protected $primaryKey = 'id_transporte';
    protected $allowedFields = ['placa', 'tipo', 'capacidad'];
}
