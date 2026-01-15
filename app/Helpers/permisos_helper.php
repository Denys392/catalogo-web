<?php

if (!function_exists('tiene_permiso')) {
    /**
     * Verifica si el usuario actual tiene un permiso específico
     * 
     * @param string $clavePermiso Clave del permiso (ej: 'vestido. crear')
     * @return bool
     */
    function tiene_permiso(string $clavePermiso): bool
    {
        // Obtener usuario actual
        $user = auth()->user();
        
        if (!$user) {
            return false;
        }
        
        // Cargar modelo de permisos
        $permisoModel = new \App\Models\PermisoModel();
        
        // Verificar si tiene el permiso
        return $permisoModel->tienePermiso($user->id, $clavePermiso);
    }
}

if (!function_exists('tiene_rol')) {
    /**
     * Verifica si el usuario actual tiene un rol específico
     * 
     * @param string $nombreRol Nombre del rol (ej: 'dueno', 'personal')
     * @return bool
     */
    function tiene_rol(string $nombreRol): bool
    {
        $user = auth()->user();
        
        if (!$user) {
            return false;
        }
        
        $usuarioRolModel = new \App\Models\UsuarioRolModel();
        return $usuarioRolModel->tieneRol($user->id, $nombreRol);
    }
}

if (!function_exists('requiere_permiso')) {
    /**
     * Lanza excepción si el usuario no tiene el permiso
     * Útil para usar en controladores
     * 
     * @param string $clavePermiso
     * @return void
     * @throws \CodeIgniter\Exceptions\PageNotFoundException
     */
    function requiere_permiso(string $clavePermiso): void
    {
        if (!tiene_permiso($clavePermiso)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'No tienes permiso para acceder a esta página'
            );
        }
    }
}

if (!function_exists('puede')) {
    /**
     * Alias corto de tiene_permiso()
     * 
     * @param string $clavePermiso
     * @return bool
     */
    function puede(string $clavePermiso): bool
    {
        return tiene_permiso($clavePermiso);
    }
}

if (!function_exists('es')) {
    /**
     * Alias corto de tiene_rol()
     * 
     * @param string $nombreRol
     * @return bool
     */
    function es(string $nombreRol): bool
    {
        return tiene_rol($nombreRol);
    }
}