<?php

namespace App\Models;

use CodeIgniter\Model;

class TallaModel extends Model
{
    protected $table = 'tallas';
    protected $primaryKey = 'id';

    protected $allowedFields = ['nombre'];
}
