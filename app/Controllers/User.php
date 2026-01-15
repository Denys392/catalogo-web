<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class User extends BaseController
{
    public function index()
    {
        helper(['permisos', 'whatsapp']);
        
        // Obtener usuario actual
        $user = auth()->user();
        
        // Obtener datos del usuario como array
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);
        
        // Obtener roles
        $usuarioRolModel = new \App\Models\UsuarioRolModel();
        $roles = $usuarioRolModel->getRolesUsuario($user->id);
        
        // Obtener permisos
        $permisoModel = new \App\Models\PermisoModel();
        $permisos = $permisoModel->getPermisosUsuario($user->id);
        
        // Estadísticas básicas
        $stats = $this->getEstadisticas();
        
        $data = [
            'title' => 'Dashboard',
            'user' => $userData,  // Array con email incluido
            'roles' => $roles,
            'permisos' => $permisos,
            'stats' => $stats,
        ];
        
        return view('user', $data);
    }
    
    /**
     * Obtener estadísticas del sistema
     */
    private function getEstadisticas(): array
    {
        helper('permisos');
        
        $stats = [];
        
        // Total de vestidos (si tiene permiso)
        if (tiene_permiso('vestido. panel')) {
            $vestidoModel = new \App\Models\VestidoModel();
            $stats['total_vestidos'] = $vestidoModel->where('estado', 1)->countAllResults();
        }
        
        // Total de categorías (si tiene permiso)
        if (tiene_permiso('categoria. panel')) {
            $categoriaModel = new \App\Models\CategoriaModel();
            $stats['total_categorias'] = $categoriaModel->countAllResults();
        }
        
        // Total de usuarios (si tiene permiso)
        if (tiene_permiso('usuario.panel')) {
            $userModel = new \App\Models\UserModel();
            $stats['total_usuarios'] = $userModel->where('active', 1)->countAllResults();
        }
        
        // Total de colores (si tiene permiso)
        if (tiene_permiso('color.panel')) {
            $colorModel = new \App\Models\ColorModel();
            $stats['total_colores'] = $colorModel->countAllResults();
        }
        
        // Total de tallas (si tiene permiso)
        if (tiene_permiso('talla. panel')) {
            $tallaModel = new \App\Models\TallaModel();
            $stats['total_tallas'] = $tallaModel->countAllResults();
        }
        
        return $stats;
    }
}