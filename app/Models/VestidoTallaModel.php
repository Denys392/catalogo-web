<?php

namespace App\Models;

use CodeIgniter\Model;

class VestidoTallaModel extends Model
{
    protected $table = 'vestido_tallas';
    protected $primaryKey = null;
    protected $useAutoIncrement = false;

    protected $allowedFields = [
        'vestido_id',
        'talla_id'
    ];
}
