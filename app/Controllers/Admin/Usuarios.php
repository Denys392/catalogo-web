<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Usuarios extends BaseController
{
    protected $userModel;
    protected $usuarioRolModel;
    protected $rolModel;
    protected $permisoModel;
    protected $usuarioPermisoModel;

    public function __construct()
    {
        helper(['permisos']);
        $this->userModel = new \App\Models\UserModel();
        $this->usuarioRolModel = new \App\Models\UsuarioRolModel();
        $this->rolModel = new \App\Models\RolModel();
        $this->permisoModel = new \App\Models\PermisoModel();
        $this->usuarioPermisoModel = new \App\Models\UsuarioPermisoModel();
    }

    /**
     * Verifica si un usuario tiene el rol 'dev'
     */
    private function usuarioEsDev(int $userId): bool
    {
        return $this->usuarioRolModel->tieneRol($userId, 'dev');
    }
    
    /**
     * Verifica si el usuario actual puede interactuar con el usuario objetivo
     * El due\u00f1o no puede interactuar con usuarios dev
     */
    private function puedeInteractuarConUsuario(int $targetUserId): bool
    {
        // Si el usuario actual es dev, puede interactuar con todos
        if (tiene_rol('dev')) {
            return true;
        }
        
        // Si el usuario actual es due\u00f1o y el objetivo es dev, NO puede interactuar
        if (tiene_rol('dueno') && $this->usuarioEsDev($targetUserId)) {
            return false;
        }
        
        // En otros casos, puede interactuar
        return true;
    }

    /**
     * Listado de usuarios
     */
    public function index()
    {
        requiere_permiso('usuario.panel');
        
        $user = auth()->user();
        $userData = $this->userModel->getUserAsArray($user->id);

        // Si el usuario es dueño (no dev), excluir usuarios con rol 'dev'
        if (tiene_rol('dueno') && !tiene_rol('dev')) {
            $usuarios = $this->userModel->getAllWithEmailsExcludingRole('dev');
        } else {
            // El dev puede ver a todos
            $usuarios = $this->userModel->getAllWithEmails();
        }
        
        // Para cada usuario, obtener sus roles
        foreach ($usuarios as &$usuario) {
            $usuario->roles = $this->usuarioRolModel->getRolesUsuario($usuario->id);
        }

        $data = [
            'title' => 'Gestión de Usuarios',
            'activeMenu' => 'usuarios',
            'user' => $userData,
            'usuarios' => $usuarios,
        ];

        return view('usuarios/index', $data);
    }

    /**
     * Ver detalles de un usuario
     */
    public function ver($id)
    {
        requiere_permiso('usuario.panel');
        
        $user = auth()->user();
        $userData = $this->userModel->getUserAsArray($user->id);

        // Obtener usuario a ver
        $usuarioVer = $this->userModel->getUserWithEmail($id);
        
        if (!$usuarioVer) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Usuario no encontrado');
        }

        // Obtener roles y permisos del usuario
        $roles = $this->usuarioRolModel->getRolesUsuario($id);
        $permisos = $this->permisoModel->getPermisosUsuario($id);
        
        // Agrupar permisos por categoría
        $permisosAgrupados = $this->agruparPermisos($permisos);

        $data = [
            'title' => 'Ver Usuario',
            'activeMenu' => 'usuarios',
            'user' => $userData,
            'usuarioVer' => $usuarioVer,
            'roles' => $roles,
            'permisos' => $permisos,
            'permisosAgrupados' => $permisosAgrupados,
        ];

        return view('usuarios/ver', $data);
    }

    /**
     * Crear nuevo usuario
     */
    public function crear()
    {
        requiere_permiso('usuario.crear');
        
        $user = auth()->user();
        $userData = $this->userModel->getUserAsArray($user->id);

        // Obtener roles del usuario actual
        $rolesUsuario = $this->usuarioRolModel->getRolesUsuario($user->id);
        $rolesNombres = array_column($rolesUsuario, 'nombre');
        
        // Filtrar roles disponibles según restricciones
        $todosLosRoles = $this->rolModel->findAll();
        $rolesDisponibles = [];
        
        foreach ($todosLosRoles as $rol) {
            // Si el usuario es "dueno": puede asignar "dueno" y "personal"
            if (in_array('dueno', $rolesNombres)) {
                if (in_array($rol['nombre'], ['dueno', 'personal'])) {
                    $rolesDisponibles[] = $rol;
                }
            }
            // Si el usuario es "dev": solo puede asignar "dueno"
            elseif (in_array('dev', $rolesNombres)) {
                if ($rol['nombre'] === 'dueno') {
                    $rolesDisponibles[] = $rol;
                }
            }
            // Otros roles: pueden ver todos (por si acaso)
            else {
                $rolesDisponibles[] = $rol;
            }
        }

        $data = [
            'title' => 'Crear Usuario',
            'activeMenu' => 'usuarios',
            'user' => $userData,
            'roles' => $rolesDisponibles,
        ];

        return view('usuarios/crear', $data);
    }

    /**
     * Obtener permisos por roles (AJAX)
     */
    public function obtenerPermisosPorRoles()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Petición inválida']);
        }
        
        $rolesIdsStr = $this->request->getPost('roles');
        
        if (empty($rolesIdsStr)) {
            return $this->response->setJSON(['permisos' => []]);
        }
        
        // Convertir string a array si viene separado por comas
        $rolesIds = is_array($rolesIdsStr) ? $rolesIdsStr : explode(',', $rolesIdsStr);
        $rolesIds = array_filter($rolesIds); // Eliminar vacíos
        
        if (empty($rolesIds)) {
            return $this->response->setJSON(['permisos' => []]);
        }
        
        $db = \Config\Database::connect();
        
        // Obtener todos los permisos de los roles seleccionados
        $permisos = $db->table('rol_permisos rp')
            ->select('p.id, p.clave, p.descripcion')
            ->join('permisos p', 'p.id = rp.permiso_id')
            ->whereIn('rp.rol_id', $rolesIds)
            ->groupBy('p.id')
            ->orderBy('p.clave')
            ->get()
            ->getResultArray();
        
        // Agrupar por categoría
        $permisosAgrupados = [];
        foreach ($permisos as $permiso) {
            $partes = explode('.', $permiso['clave']);
            $categoria = $partes[0] ?? 'otros';
            
            if (!isset($permisosAgrupados[$categoria])) {
                $permisosAgrupados[$categoria] = [
                    'nombre' => ucfirst($categoria),
                    'permisos' => []
                ];
            }
            
            $permisosAgrupados[$categoria]['permisos'][] = $permiso;
        }
        
        return $this->response->setJSON(['permisos' => $permisosAgrupados]);
    }
    
    /**
     * Obtener permisos por roles con estado actual del usuario (AJAX)
     */
    public function obtenerPermisosUsuario()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Petición inválida']);
        }
        
        $rolesIdsStr = $this->request->getPost('roles');
        $userId = $this->request->getPost('user_id');
        
        if (empty($rolesIdsStr)) {
            return $this->response->setJSON(['permisos' => []]);
        }
        
        // Convertir string a array si viene separado por comas
        $rolesIds = is_array($rolesIdsStr) ? $rolesIdsStr : explode(',', $rolesIdsStr);
        $rolesIds = array_filter($rolesIds);
        
        if (empty($rolesIds)) {
            return $this->response->setJSON(['permisos' => []]);
        }
        
        $db = \Config\Database::connect();
        
        // Obtener todos los permisos de los roles seleccionados
        $permisos = $db->table('rol_permisos rp')
            ->select('p.id, p.clave, p.descripcion')
            ->join('permisos p', 'p.id = rp.permiso_id')
            ->whereIn('rp.rol_id', $rolesIds)
            ->groupBy('p.id')
            ->orderBy('p.clave')
            ->get()
            ->getResultArray();
        
        // Obtener permisos desactivados del usuario
        $permisosDesactivados = [];
        if ($userId) {
            $permisosDesactivadosData = $db->table('usuario_permisos')
                ->select('permiso_id')
                ->where('user_id', $userId)
                ->where('permitido', 0)
                ->get()
                ->getResultArray();
            $permisosDesactivados = array_column($permisosDesactivadosData, 'permiso_id');
        }
        
        // Agregar estado a cada permiso
        foreach ($permisos as &$permiso) {
            // Si está en la lista de desactivados, permitido = 0, sino = 1
            $permiso['permitido'] = in_array($permiso['id'], $permisosDesactivados) ? 0 : 1;
        }
        
        // Agrupar por categoría
        $permisosAgrupados = [];
        foreach ($permisos as $permiso) {
            $partes = explode('.', $permiso['clave']);
            $categoria = $partes[0] ?? 'otros';
            
            if (!isset($permisosAgrupados[$categoria])) {
                $permisosAgrupados[$categoria] = [
                    'nombre' => ucfirst($categoria),
                    'permisos' => []
                ];
            }
            
            $permisosAgrupados[$categoria]['permisos'][] = $permiso;
        }
        
        return $this->response->setJSON(['permisos' => $permisosAgrupados]);
    }
    
    /**
     * Guardar nuevo usuario
     */
    public function guardar()
    {
        requiere_permiso('usuario.crear');
        
        $rules = [
            'username' => 'required|min_length[3]|max_length[30]|alpha_numeric|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[auth_identities.secret]',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
            'rol' => 'required',
        ];
        
        $messages = [
            'username' => [
                'required' => 'El nombre de usuario es obligatorio',
                'min_length' => 'El nombre de usuario debe tener al menos 3 caracteres',
                'max_length' => 'El nombre de usuario no puede exceder 30 caracteres',
                'alpha_numeric' => 'El nombre de usuario solo puede contener letras y números',
                'is_unique' => 'Este nombre de usuario ya está en uso',
            ],
            'email' => [
                'required' => 'El correo electrónico es obligatorio',
                'valid_email' => 'Debe ingresar un correo electrónico válido',
                'is_unique' => 'Este correo electrónico ya está registrado',
            ],
            'password' => [
                'required' => 'La contraseña es obligatoria',
                'min_length' => 'La contraseña debe tener al menos 8 caracteres',
            ],
            'password_confirm' => [
                'required' => 'Debe confirmar la contraseña',
                'matches' => 'Las contraseñas no coinciden',
            ],
            'rol' => [
                'required' => 'Debe seleccionar un rol',
            ],
        ];
        
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        // Validar restricciones de rol
        $user = auth()->user();
        $rolesUsuario = $this->usuarioRolModel->getRolesUsuario($user->id);
        $rolesNombres = array_column($rolesUsuario, 'nombre');
        
        $rolSeleccionado = $this->request->getPost('rol');
        $rolSeleccionadoData = $this->rolModel->find($rolSeleccionado);
        
        if (!$rolSeleccionadoData) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Rol inválido');
        }
        
        // Verificar restricciones
        $puedeAsignar = false;
        
        if (in_array('dueno', $rolesNombres)) {
            // Dueño puede asignar: dueno y personal
            if (in_array($rolSeleccionadoData['nombre'], ['dueno', 'personal'])) {
                $puedeAsignar = true;
            }
        } elseif (in_array('dev', $rolesNombres)) {
            // Dev solo puede asignar: dueno
            if ($rolSeleccionadoData['nombre'] === 'dueno') {
                $puedeAsignar = true;
            }
        } else {
            // Otros roles pueden asignar cualquiera
            $puedeAsignar = true;
        }
        
        if (!$puedeAsignar) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'No tienes permisos para asignar este rol');
        }

        // Crear usuario con Shield
        $users = auth()->getProvider();
        
        $user = new \CodeIgniter\Shield\Entities\User([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'active' => 1,
        ]);

        if (!$users->save($user)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear el usuario');
        }

        // Obtener el ID del usuario recién creado
        $userId = $users->getInsertID();

        // Asignar el rol seleccionado usando Query Builder directo
        $rolSeleccionado = $this->request->getPost('rol');
        $db = \Config\Database::connect();
        $db->table('usuario_roles')->insert([
            'user_id' => $userId,
            'rol_id' => $rolSeleccionado,
        ]);
        
        // Procesar permisos desactivados
        $permisosActivos = $this->request->getPost('permisos') ?? [];
        
        // Obtener todos los permisos disponibles del rol asignado
        $todosLosPermisos = $db->table('rol_permisos')
            ->select('permiso_id')
            ->where('rol_id', $rolSeleccionado)
            ->get()
            ->getResultArray();
            
        // Insertar solo los permisos DESACTIVADOS usando Query Builder directo
        foreach ($todosLosPermisos as $permiso) {
            $permisoId = $permiso['permiso_id'];
            
            // Si NO está en la lista de activos, significa que fue desactivado
            if (!in_array($permisoId, $permisosActivos)) {
                $db->table('usuario_permisos')->insert([
                    'user_id' => $userId,
                    'permiso_id' => $permisoId,
                    'permitido' => 0
                ]);
            }
        }

        return redirect()->to('/user/usuarios')
            ->with('success', 'Usuario creado exitosamente con permisos configurados');
    }

    /**
     * Editar usuario
     */
    public function editar($id)
    {
        requiere_permiso('usuario.panel');
        
        $user = auth()->user();
        $userData = $this->userModel->getUserAsArray($user->id);

        // Verificar si puede interactuar con este usuario
        if (!$this->puedeInteractuarConUsuario($id)) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'No tienes permisos para editar este usuario');
        }

        // Obtener usuario a editar
        $usuarioEditar = $this->userModel->getUserAsArray($id);
        
        if (!$usuarioEditar) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Usuario no encontrado');
        }

        // Obtener roles disponibles y asignados
        $rolesDisponibles = $this->rolModel->findAll();
        $rolesAsignados = $this->usuarioRolModel->getRolesUsuario($id);

        $data = [
            'title' => 'Editar Usuario',
            'activeMenu' => 'usuarios',
            'user' => $userData,
            'usuarioEditar' => $usuarioEditar,
            'rolesDisponibles' => $rolesDisponibles,
            'rolesAsignados' => $rolesAsignados,
        ];

        return view('usuarios/editar', $data);
    }

    /**
     * Actualizar usuario
     */
    public function actualizar($id)
    {
        requiere_permiso('usuario.panel');
        
        $usuarioEditar = $this->userModel->find($id);
        
        if (!$usuarioEditar) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Usuario no encontrado');
        }

        $rules = [
            'username' => "required|min_length[3]|max_length[30]|alpha_numeric|is_unique[users.username,id,{$id}]",
        ];
        
        $messages = [
            'username' => [
                'required' => 'El nombre de usuario es obligatorio',
                'min_length' => 'El nombre de usuario debe tener al menos 3 caracteres',
                'max_length' => 'El nombre de usuario no puede exceder 30 caracteres',
                'alpha_numeric' => 'El nombre de usuario solo puede contener letras y números',
                'is_unique' => 'Este nombre de usuario ya está en uso',
            ],
        ];
        
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Actualizar username
        $usuarioEditar->username = $this->request->getPost('username');
        
        $users = auth()->getProvider();
        if (!$users->save($usuarioEditar)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al actualizar el usuario');
        }

        return redirect()->to('/user/usuarios')
            ->with('success', 'Usuario actualizado exitosamente');
    }

    /**
     * Cambiar estado del usuario (activar/desactivar)
     */
    public function cambiarEstado($id)
    {
        requiere_permiso('usuario.cambiar_estado');
        
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Solicitud inválida');
        }

        $usuario = $this->userModel->find($id);
        
        if (!$usuario) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Usuario no encontrado');
        }

        // No permitir desactivar el propio usuario
        $currentUser = auth()->user();
        if ($currentUser->id == $id) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'No puedes desactivar tu propia cuenta');
        }

        // Cambiar estado
        $nuevoEstado = $usuario->active == 1 ? 0 : 1;
        $usuario->active = $nuevoEstado;
        
        $users = auth()->getProvider();
        if ($users->save($usuario)) {
            $mensaje = $nuevoEstado == 1 ? 'Usuario activado' : 'Usuario desactivado';
            return redirect()->to('/user/usuarios')
                ->with('success', $mensaje);
        }

        return redirect()->to('/user/usuarios')
            ->with('error', 'Error al cambiar el estado del usuario');
    }

    /**
     * Gestionar roles del usuario
     */
    public function gestionarRoles($id)
    {
        requiere_permiso('usuario.asignar_rol');
        
        $user = auth()->user();
        $userData = $this->userModel->getUserAsArray($user->id);

        // Verificar si puede interactuar con este usuario
        if (!$this->puedeInteractuarConUsuario($id)) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'No tienes permisos para gestionar roles de este usuario');
        }

        $usuarioEditar = $this->userModel->getUserAsArray($id);
        
        if (!$usuarioEditar) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Usuario no encontrado');
        }

        // Obtener roles del usuario actual para aplicar restricciones
        $rolesUsuario = $this->usuarioRolModel->getRolesUsuario($user->id);
        $rolesNombres = array_column($rolesUsuario, 'nombre');
        
        // Filtrar roles disponibles según restricciones
        $todosLosRoles = $this->rolModel->findAll();
        $rolesDisponibles = [];
        
        foreach ($todosLosRoles as $rol) {
            // Si el usuario es "dueno": puede asignar "dueno" y "personal"
            if (in_array('dueno', $rolesNombres)) {
                if (in_array($rol['nombre'], ['dueno', 'personal'])) {
                    $rolesDisponibles[] = $rol;
                }
            }
            // Si el usuario es "dev": solo puede asignar "dueno"
            elseif (in_array('dev', $rolesNombres)) {
                if ($rol['nombre'] === 'dueno') {
                    $rolesDisponibles[] = $rol;
                }
            }
            // Otros roles: pueden ver todos
            else {
                $rolesDisponibles[] = $rol;
            }
        }
        
        $rolesAsignados = $this->usuarioRolModel->getRolesUsuario($id);

        $data = [
            'title' => 'Gestionar Roles',
            'activeMenu' => 'usuarios',
            'user' => $userData,
            'usuarioEditar' => $usuarioEditar,
            'rolesDisponibles' => $rolesDisponibles,
            'rolesAsignados' => $rolesAsignados,
        ];

        return view('usuarios/roles', $data);
    }

    /**
     * Actualizar roles del usuario
     */
    public function actualizarRoles($id)
    {
        requiere_permiso('usuario.asignar_rol');
        
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Solicitud inválida');
        }
        // Verificar si puede interactuar con este usuario
        if (!$this->puedeInteractuarConUsuario($id)) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'No tienes permisos para actualizar roles de este usuario');
        }
        $usuario = $this->userModel->find($id);
        
        if (!$usuario) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Usuario no encontrado');
        }

        $rolSeleccionado = $this->request->getPost('rol');
        
        if (empty($rolSeleccionado)) {
            return redirect()->back()
                ->with('error', 'Debe seleccionar un rol');
        }
        
        // Validar restricciones de rol
        $user = auth()->user();
        $rolesUsuario = $this->usuarioRolModel->getRolesUsuario($user->id);
        $rolesNombres = array_column($rolesUsuario, 'nombre');
        
        $rolSeleccionadoData = $this->rolModel->find($rolSeleccionado);
        
        if (!$rolSeleccionadoData) {
            return redirect()->back()
                ->with('error', 'Rol inválido');
        }
        
        // Verificar restricciones
        $puedeAsignar = false;
        
        if (in_array('dueno', $rolesNombres)) {
            // Dueño puede asignar: dueno y personal
            if (in_array($rolSeleccionadoData['nombre'], ['dueno', 'personal'])) {
                $puedeAsignar = true;
            }
        } elseif (in_array('dev', $rolesNombres)) {
            // Dev solo puede asignar: dueno
            if ($rolSeleccionadoData['nombre'] === 'dueno') {
                $puedeAsignar = true;
            }
        } else {
            // Otros roles pueden asignar cualquiera
            $puedeAsignar = true;
        }
        
        if (!$puedeAsignar) {
            return redirect()->back()
                ->with('error', 'No tienes permisos para asignar este rol');
        }

        // Usar Query Builder para evitar problemas con clave primaria compuesta
        $db = \Config\Database::connect();
        
        // Eliminar rol actual
        $db->table('usuario_roles')->where('user_id', $id)->delete();

        // Asignar nuevo rol
        $db->table('usuario_roles')->insert([
            'user_id' => $id,
            'rol_id' => $rolSeleccionado,
        ]);
        
        // Procesar permisos desactivados
        $permisosActivos = $this->request->getPost('permisos') ?? [];
        
        // Eliminar permisos personalizados actuales
        $db->table('usuario_permisos')->where('user_id', $id)->delete();
        
        // Obtener todos los permisos disponibles del rol asignado
        $todosLosPermisos = $db->table('rol_permisos')
            ->select('permiso_id')
            ->where('rol_id', $rolSeleccionado)
            ->get()
            ->getResultArray();
        
        // Insertar solo los permisos DESACTIVADOS
        foreach ($todosLosPermisos as $permiso) {
            $permisoId = $permiso['permiso_id'];
            
            // Si NO está en la lista de activos, significa que fue desactivado
            if (!in_array($permisoId, $permisosActivos)) {
                $db->table('usuario_permisos')->insert([
                    'user_id' => $id,
                    'permiso_id' => $permisoId,
                    'permitido' => 0
                ]);
            }
        }

        return redirect()->to('/user/usuarios')
            ->with('success', 'Rol y permisos actualizados exitosamente');
    }

    /**
     * Agrupar permisos por categoría
     */
    private function agruparPermisos(array $permisos): array
    {
        $agrupados = [];
        
        foreach ($permisos as $permiso) {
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
    
    /**
     * Gestionar permisos individuales del usuario
     */
    public function gestionarPermisos($id)
    {
        requiere_permiso('usuario.cambiar_permisos');
        
        $user = auth()->user();
        $userData = $this->userModel->getUserAsArray($user->id);

        // Verificar si puede interactuar con este usuario
        if (!$this->puedeInteractuarConUsuario($id)) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'No tienes permisos para gestionar permisos de este usuario');
        }

        $usuarioEditar = $this->userModel->getUserAsArray($id);
        
        if (!$usuarioEditar) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Usuario no encontrado');
        }

        // Obtener todos los permisos del usuario con su estado
        $permisosConEstado = $this->permisoModel->getPermisosConEstado($id);
        
        // Agrupar permisos por categoría
        $permisosAgrupados = [];
        foreach ($permisosConEstado as $permiso) {
            $partes = explode('.', $permiso['clave']);
            $categoria = $partes[0];
            
            if (!isset($permisosAgrupados[$categoria])) {
                $permisosAgrupados[$categoria] = [
                    'nombre' => ucfirst($categoria),
                    'permisos' => []
                ];
            }
            
            $permisosAgrupados[$categoria]['permisos'][] = $permiso;
        }

        $data = [
            'title' => 'Gestionar Permisos',
            'activeMenu' => 'usuarios',
            'user' => $userData,
            'usuarioEditar' => $usuarioEditar,
            'permisosAgrupados' => $permisosAgrupados,
        ];

        return view('usuarios/permisos', $data);
    }
    
    /**
     * Actualizar permisos individuales del usuario
     */
    public function actualizarPermisos($id)
    {
        requiere_permiso('usuario.cambiar_permisos');
        
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Solicitud inválida');
        }

        // Verificar si puede interactuar con este usuario
        if (!$this->puedeInteractuarConUsuario($id)) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'No tienes permisos para actualizar permisos de este usuario');
        }

        $usuario = $this->userModel->find($id);
        
        if (!$usuario) {
            return redirect()->to('/user/usuarios')
                ->with('error', 'Usuario no encontrado');
        }

        // Obtener todos los permisos que el usuario tiene por sus roles
        $permisosDisponibles = $this->permisoModel->getPermisosConEstado($id);
        
        // Obtener permisos seleccionados (activos)
        $permisosSeleccionados = $this->request->getPost('permisos') ?? [];
        
        // Actualizar tabla usuario_permisos
        // Solo guardamos los permisos que están DESACTIVADOS (permitido = 0)
        $db = \Config\Database::connect();
        
        // Eliminar permisos anteriores del usuario
        $this->usuarioPermisoModel->where('user_id', $id)->delete();
        
        // Insertar solo los permisos desactivados
        foreach ($permisosDisponibles as $permiso) {
            $permisoId = $permiso['id'];
            
            // Si el permiso NO está en los seleccionados, significa que está desactivado
            if (!in_array($permisoId, $permisosSeleccionados)) {
                $this->usuarioPermisoModel->insert([
                    'user_id' => $id,
                    'permiso_id' => $permisoId,
                    'permitido' => 0,
                ]);
            }
            // Si está seleccionado, no insertamos nada (usa el del rol por defecto)
        }

        return redirect()->to('/user/usuarios')
            ->with('success', 'Permisos actualizados exitosamente');
    }
}
