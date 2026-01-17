<?php

namespace App\Models;

use CodeIgniter\Model;

class RolModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nombre', 'descripcion'];
    
    /**
     * Obtener todos los roles
     */
    public function getRoles(): array
    {
        return $this->findAll();
    }
    
    /**
     * Obtener un rol por ID
     */
    public function getRol(int $id): ?array
    {
        return $this->find($id);
    }
    
    /**
     * Obtener permisos de un rol
     */
    public function getPermisosRol(int $rolId): array
    {
        $db = \Config\Database::connect();
        
        return $db->table('rol_permisos rp')
            ->select('p.id, p.clave, p.descripcion')
            ->join('permisos p', 'p.id = rp.permiso_id')
            ->where('rp.rol_id', $rolId)
            ->get()
            ->getResultArray();
    }
}