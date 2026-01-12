<?php

namespace App\Models;

use CodeIgniter\Model;

class VestidoModel extends Model
{
    protected $table = 'vestidos';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nombre',
        'descripcion',
        'categoria_id',
        'estado',
        'created_at'
    ];

    protected $useTimestamps = false;
}