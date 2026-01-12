<?php

namespace App\Models;

use CodeIgniter\Model;

class VestidoColorModel extends Model
{
    protected $table = 'vestido_colores';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'vestido_id',
        'color_id'
    ];
}
