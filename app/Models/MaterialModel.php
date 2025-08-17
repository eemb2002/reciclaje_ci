<?php
namespace App\Models;
use CodeIgniter\Model;
class MaterialModel extends Model
{
    protected $table      = 'materiales'; // Nombre de la tabla
    protected $primaryKey = 'id_material';
    protected $allowedFields = ['nombre', 'descripcion'];
}
