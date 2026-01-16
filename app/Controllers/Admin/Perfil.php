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
            'email' => 'required|valid_email',
        ];
        
        $messages = [
            'username' => [
                'required' => 'El nombre de usuario es obligatorio',
                'min_length' => 'El nombre de usuario debe tener al menos 3 caracteres',
                'max_length' => 'El nombre de usuario no puede exceder 30 caracteres',
                'alpha_numeric' => 'El nombre de usuario solo puede contener letras y números',
            ],
            'email' => [
                'required' => 'El correo electrónico es obligatorio',
                'valid_email' => 'Debe ingresar un correo electrónico válido',
            ],
        ];
        
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        $user = auth()->user();
        $users = auth()->getProvider();
        $db = \Config\Database::connect();
        
        // Verificar si el username ya existe (excepto el actual)
        $existingUsername = $users->where('username', $this->request->getPost('username'))
            ->where('id !=', $user->id)
            ->first();
        
        if ($existingUsername) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre de usuario ya está en uso');
        }
        
        // Verificar si el email ya existe en auth_identities (excepto el actual)
        $emailNuevo = $this->request->getPost('email');
        $existingEmail = $db->table('auth_identities')
            ->where('type', 'email_password')
            ->where('secret', $emailNuevo)
            ->where('user_id !=', $user->id)
            ->get()
            ->getRow();
        
        if ($existingEmail) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El correo electrónico ya está en uso');
        }
        
        // Actualizar username en users
        $user->username = $this->request->getPost('username');
        
        // Actualizar email en auth_identities
        $db->table('auth_identities')
            ->where('user_id', $user->id)
            ->where('type', 'email_password')
            ->update(['secret' => $emailNuevo, 'updated_at' => date('Y-m-d H:i:s')]);
        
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
        
        $messages = [
            'password_actual' => [
                'required' => 'La contraseña actual es obligatoria',
            ],
            'password_nuevo' => [
                'required' => 'La nueva contraseña es obligatoria',
                'min_length' => 'La nueva contraseña debe tener al menos 8 caracteres',
            ],
            'password_confirmar' => [
                'required' => 'Debe confirmar la nueva contraseña',
                'matches' => 'Las contraseñas no coinciden',
            ],
        ];
        
        if (!$this->validate($rules, $messages)) {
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