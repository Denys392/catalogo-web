<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;


class Perfil extends BaseController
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
        
        // Obtener roles
        $usuarioRolModel = new \App\Models\UsuarioRolModel();
        $roles = $usuarioRolModel->getRolesUsuario($user->id);
        
        // Obtener permisos
        $permisoModel = new \App\Models\PermisoModel();
        $permisos = $permisoModel->getPermisosUsuario($user->id);
        
        // Agrupar permisos por categoría
        $permisosAgrupados = $this->agruparPermisos($permisos);
        
        $data = [
            'title' => 'Mi Perfil',
            'activeMenu' => 'perfil',
            'user' => $userData,
            'roles' => $roles,
            'permisos' => $permisos,
            'permisosAgrupados' => $permisosAgrupados,
        ];
        
        return view('perfil/index', $data);
    }
    
    /**
     * Actualizar información del perfil
     */
    public function actualizar()
    {
        // Validaciones
        $rules = [
            'username' => 'required|min_length[3]|max_length[30]|alpha_numeric',
        ];
        
        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        $user = auth()->user();
        $users = auth()->getProvider();
        
        // Verificar si el username ya existe (excepto el actual)
        $existingUser = $users->where('username', $this->request->getPost('username'))
            ->where('id !=', $user->id)
            ->first();
        
        if ($existingUser) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre de usuario ya está en uso');
        }
        
        // Actualizar
        $user->username = $this->request->getPost('username');
        
        if ($users->save($user)) {
            return redirect()->to('/user/perfil')
                ->with('success', 'Perfil actualizado correctamente');
        }
        
        return redirect()->back()
            ->with('error', 'Error al actualizar perfil');
    }
    
    /**
     * Cambiar contraseña
     */
    public function cambiarPassword()
    {
        $rules = [
            'password_actual' => 'required',
            'password_nuevo' => 'required|min_length[8]',
            'password_confirmar' => 'required|matches[password_nuevo]',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors());
        }
        
        $user = auth()->user();
        
        // Verificar password actual
        $credentials = [
            'email' => $user->email,
            'password' => $this->request->getPost('password_actual')
        ];
        
        $validCreds = auth()->check($credentials);
        
        if (!$validCreds->isOK()) {
            return redirect()->back()
                ->with('error', 'La contraseña actual es incorrecta');
        }
        
        // Actualizar password
        $users = auth()->getProvider();
        $user->password = $this->request->getPost('password_nuevo');
        
        if ($users->save($user)) {
            return redirect()->to('/user/perfil')
                ->with('success', 'Contraseña actualizada correctamente');
        }
        
        return redirect()->back()
            ->with('error', 'Error al cambiar contraseña');
    }
    
    /**
     * Agrupar permisos por categoría
     */
    private function agruparPermisos(array $permisos): array
    {
        $agrupados = [];
        
        foreach ($permisos as $permiso) {
            // Extraer categoría de la clave (ej: vestido.crear → vestido)
            $partes = explode('.', $permiso['clave']);
            $categoria = $partes[0];
            
            if (!isset($agrupados[$categoria])) {
                $agrupados[$categoria] = [
                    'nombre' => ucfirst($categoria),
                    'permisos' => []
                ];
            }
            
            $agrupados[$categoria]['permisos'][] = $permiso;
        }
        
        return $agrupados;
    }


}