<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;


class Dashboard extends BaseController
{

    public function __construct()
    {
        helper('whatsapp');
    }
    public function index()
    {
        helper('permisos');
        
        // Obtener usuario actual
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);
        
        // Obtener rol principal
        $usuarioRolModel = new \App\Models\UsuarioRolModel();
        $roles = $usuarioRolModel->getRolesUsuario($user->id);
        $rolPrincipal = $roles[0]['nombre'] ?? 'sin-rol';
        
        // Estadísticas según permisos
        $stats = $this->getEstadisticas();
        
        // Accesos rápidos según permisos
        $accesosRapidos = $this->getAccesosRapidos();
        
        $data = [
            'title' => 'Inicio',
            'activeMenu' => 'dashboard',
            'user' => $userData,
            'rol' => $rolPrincipal,
            'roles' => $roles,
            'stats' => $stats,
            'accesos' => $accesosRapidos,
        ];
        
        return view('dashboard/inicio', $data);
    }
    
    /**
     * Obtener estadísticas según permisos del usuario
     */
    private function getEstadisticas(): array
    {
        helper('permisos');
        $stats = [];
        
        // Vestidos
        if (tiene_permiso('vestido.panel')) {
            $vestidoModel = new \App\Models\VestidoModel();
            $stats['vestidos'] = $vestidoModel->where('estado', 1)->countAllResults();
        }
        
        // Categorías
        if (tiene_permiso('categoria.panel')) {
            $categoriaModel = new \App\Models\CategoriaModel();
            $stats['categorias'] = $categoriaModel->countAllResults();
        }
        
        // Usuarios
        if (tiene_permiso('usuario.panel')) {
            $userModel = new \App\Models\UserModel();
            $stats['usuarios'] = $userModel->where('active', 1)->countAllResults();
        }
        
        // Colores
        if (tiene_permiso('color.panel')) {
            $colorModel = new \App\Models\ColorModel();
            $stats['colores'] = $colorModel->countAllResults();
        }
        
        // Tallas
        if (tiene_permiso('talla. panel')) {
            $tallaModel = new \App\Models\TallaModel();
            $stats['tallas'] = $tallaModel->countAllResults();
        }
        
        return $stats;
    }
    
    /**
     * Obtener accesos rápidos según permisos
     */
    private function getAccesosRapidos(): array
    {
        helper('permisos');
        $accesos = [];
        
        // Gestionar vestidos
        if (tiene_permiso('vestido.panel')) {
            $accesos[] = [
                'titulo' => 'Gestionar Vestidos',
                'descripcion' => 'Ver y editar catálogo',
                'icono' => '<i class="fas fa-tshirt"></i>',
                'url' => base_url('user/vestidos'),
                'color' => 'pink'
            ];
        }
        
        // Crear vestido
        if (tiene_permiso('vestido.crear')) {
            $accesos[] = [
                'titulo' => 'Nuevo Vestido',
                'descripcion' => 'Agregar al catálogo',
                'icono' => '<i class="fas fa-plus-circle"></i>',
                'url' => base_url('user/vestidos/crear'),
                'color' => 'green'
            ];
        }
        
        // Gestionar categorías
        if (tiene_permiso('categoria.panel')) {
            $accesos[] = [
                'titulo' => 'Categorías',
                'descripcion' => 'Gestionar categorías',
                'icono' => '<i class="fas fa-folder-open"></i>',
                'url' => base_url('user/categorias'),
                'color' => 'blue'
            ];
        }
        
        // Gestionar usuarios
        if (tiene_permiso('usuario.panel')) {
            $accesos[] = [
                'titulo' => 'Gestionar Usuarios',
                'descripcion' => 'Administrar accesos',
                'icono' => '<i class="fas fa-users"></i>',
                'url' => base_url('user/usuarios'),
                'color' => 'purple'
            ];
        }
        
        // Mi perfil (siempre visible)
        $accesos[] = [
            'titulo' => 'Mi Perfil',
            'descripcion' => 'Ver mi información',
            'icono' => '<i class="fas fa-user-circle"></i>',
            'url' => base_url('user/perfil'),
            'color' => 'gray'
        ];
        
        return $accesos;
    }


}