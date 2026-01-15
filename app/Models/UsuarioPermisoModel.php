<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioPermisoModel extends Model
{
    protected $table = 'usuario_permisos';
    protected $primaryKey = null;
    protected $useAutoIncrement = false;
    
    protected $allowedFields = ['user_id', 'permiso_id', 'permitido'];
    protected $useTimestamps = false;
    
    /**
     * Obtener permisos personalizados de un usuario
     */
    public function getPermisosPersonalizados(int $userId): array
    {
        $db = \Config\Database::connect();
        
        return $db->table('usuario_permisos up')
            ->select('p.id, p.clave, p. descripcion, up.permitido')
            ->join('permisos p', 'p.id = up.permiso_id')
            ->where('up.user_id', $userId)
            ->get()
            ->getResultArray();
    }
    
    /**
     * Asignar/actualizar permiso personalizado
     */
    public function asignarPermiso(int $userId, int $permisoId, bool $permitido = true): bool
    {
        $db = \Config\Database:: connect();
        
        // Usar REPLACE para insertar o actualizar
        return $db->table('usuario_permisos')->replace([
            'user_id' => $userId,
            'permiso_id' => $permisoId,
            'permitido' => $permitido ?  1 : 0
        ]);
    }
    
    /**
     * Remover permiso personalizado
     */
    public function removerPermiso(int $userId, int $permisoId): bool
    {
        return $this->where('user_id', $userId)
                    ->where('permiso_id', $permisoId)
                    ->delete();
    }
    
    /**
     * Remover todos los permisos personalizados de un usuario
     */
    public function limpiarPermisosPersonalizados(int $userId): bool
    {
        return $this->where('user_id', $userId)->delete();
    }
}