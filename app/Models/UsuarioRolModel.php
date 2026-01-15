<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioRolModel extends Model
{
    protected $table = 'usuario_roles';
    protected $primaryKey = null;
    protected $useAutoIncrement = false;
    
    protected $allowedFields = ['user_id', 'rol_id'];
    protected $useTimestamps = false;
    
    /**
     * Obtener roles de un usuario
     */
    public function getRolesUsuario(int $userId): array
    {
        $db = \Config\Database::connect();
        
        return $db->table('usuario_roles ur')
            ->select('r.id, r.nombre, r.descripcion')
            ->join('roles r', 'r.id = ur.rol_id')
            ->where('ur.user_id', $userId)
            ->get()
            ->getResultArray();
    }
    
    /**
     * Asignar rol a usuario
     */
    public function asignarRol(int $userId, int $rolId): bool
    {
        // Verificar si ya existe
        $existe = $this->where('user_id', $userId)
                       ->where('rol_id', $rolId)
                       ->first();
        
        if ($existe) {
            return true;
        }
        
        return $this->insert([
            'user_id' => $userId,
            'rol_id' => $rolId
        ]);
    }
    
    /**
     * Remover rol de usuario
     */
    public function removerRol(int $userId, int $rolId): bool
    {
        return $this->where('user_id', $userId)
                    ->where('rol_id', $rolId)
                    ->delete();
    }
    
    /**
     * Reemplazar roles de un usuario
     */
    public function reemplazarRoles(int $userId, array $rolesIds): bool
    {
        $db = \Config\Database::connect();
        
        // Eliminar roles anteriores
        $this->where('user_id', $userId)->delete();
        
        // Insertar nuevos roles
        $data = [];
        foreach ($rolesIds as $rolId) {
            $data[] = [
                'user_id' => $userId,
                'rol_id' => $rolId
            ];
        }
        
        if (!empty($data)) {
            return $db->table('usuario_roles')->insertBatch($data);
        }
        
        return true;
    }
    
    /**
     * Verificar si usuario tiene un rol
     */
    public function tieneRol(int $userId, string $nombreRol): bool
    {
        $db = \Config\Database::connect();
        
        $rol = $db->table('usuario_roles ur')
            ->select('r.nombre')
            ->join('roles r', 'r. id = ur.rol_id')
            ->where('ur.user_id', $userId)
            ->where('r.nombre', $nombreRol)
            ->get()
            ->getRow();
        
        return $rol !== null;
    }
}