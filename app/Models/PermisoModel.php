<?php

namespace App\Models;

use CodeIgniter\Model;

class PermisoModel extends Model
{
    protected $table = 'permisos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['clave', 'descripcion'];
    
    protected $useTimestamps = false;
    
    /**
     * Obtener todos los permisos de un usuario
     * Combina:  permisos del rol + permisos personalizados
     */
    public function getPermisosUsuario(int $userId): array
    {
        $db = \Config\Database::connect();
        
        // 1. Permisos por rol
        $permisosPorRol = $db->table('usuario_roles ur')
            ->select('p.clave, p.descripcion, 1 as permitido')
            ->join('rol_permisos rp', 'rp.rol_id = ur.rol_id')
            ->join('permisos p', 'p.id = rp.permiso_id')
            ->where('ur.user_id', $userId)
            ->get()
            ->getResultArray();
        
        // 2. Permisos personalizados (pueden sobrescribir los del rol)
        $permisosPersonalizados = $db->table('usuario_permisos up')
            ->select('p.clave, p.descripcion, up.permitido')
            ->join('permisos p', 'p. id = up.permiso_id')
            ->where('up. user_id', $userId)
            ->get()
            ->getResultArray();
        
        // 3. Combinar (permisos personalizados tienen prioridad)
        $permisos = [];
        
        foreach ($permisosPorRol as $permiso) {
            $permisos[$permiso['clave']] = $permiso;
        }
        
        foreach ($permisosPersonalizados as $permiso) {
            $permisos[$permiso['clave']] = $permiso;
        }
        
        return $permisos;
    }
    
    /**
     * Verificar si un usuario tiene un permiso específico
     */
    public function tienePermiso(int $userId, string $clavePermiso): bool
    {
        $permisos = $this->getPermisosUsuario($userId);
        
        return isset($permisos[$clavePermiso]) && $permisos[$clavePermiso]['permitido'] == 1;
    }
    
    /**
     * Obtener permisos agrupados por categoría
     */
    public function getPermisosAgrupados(): array
    {
        $permisos = $this->findAll();
        $agrupados = [];
        
        foreach ($permisos as $permiso) {
            $partes = explode('.', $permiso['clave']);
            $categoria = $partes[0] ?? 'otros';
            
            if (!isset($agrupados[$categoria])) {
                $agrupados[$categoria] = [];
            }
            
            $agrupados[$categoria][] = $permiso;
        }
        
        return $agrupados;
    }
    
    /**
     * Obtener todos los permisos disponibles por roles del usuario con su estado
     */
    public function getPermisosConEstado(int $userId): array
    {
        $db = \Config\Database::connect();
        
        // Obtener todos los permisos únicos de los roles del usuario
        $permisosDeRoles = $db->table('usuario_roles ur')
            ->select('p.id, p.clave, p.descripcion')
            ->join('rol_permisos rp', 'rp.rol_id = ur.rol_id')
            ->join('permisos p', 'p.id = rp.permiso_id')
            ->where('ur.user_id', $userId)
            ->groupBy('p.id')
            ->get()
            ->getResultArray();
        
        // Obtener excepciones de permisos del usuario (permisos desactivados)
        $excepcionesPermisos = $db->table('usuario_permisos')
            ->select('permiso_id, permitido')
            ->where('user_id', $userId)
            ->get()
            ->getResultArray();
        
        // Crear array indexado por permiso_id
        $excepciones = [];
        foreach ($excepcionesPermisos as $excepcion) {
            $excepciones[$excepcion['permiso_id']] = $excepcion['permitido'];
        }
        
        // Agregar estado a cada permiso
        foreach ($permisosDeRoles as &$permiso) {
            // Si existe en usuario_permisos, usa ese valor, sino es 1 (activo por defecto)
            $permiso['permitido'] = $excepciones[$permiso['id']] ?? 1;
        }
        
        return $permisosDeRoles;
    }
}
