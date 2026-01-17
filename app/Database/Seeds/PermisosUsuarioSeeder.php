<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermisosUsuarioSeeder extends Seeder
{
    public function run()
    {
        $permisos = [
            // Gestión de usuarios
            [
                'clave' => 'usuario.ver',
                'descripcion' => 'Ver usuarios del sistema'
            ],
            [
                'clave' => 'usuario.crear',
                'descripcion' => 'Crear nuevos usuarios'
            ],
            [
                'clave' => 'usuario.editar',
                'descripcion' => 'Editar datos de usuarios'
            ],
            [
                'clave' => 'usuario.eliminar',
                'descripcion' => 'Eliminar usuarios del sistema'
            ],
            [
                'clave' => 'usuario.cambiar_estado',
                'descripcion' => 'Activar o desactivar usuarios'
            ],
            [
                'clave' => 'usuario.asignar_rol',
                'descripcion' => 'Asignar roles a usuarios'
            ],
            [
                'clave' => 'usuario.asignar_permiso',
                'descripcion' => 'Gestionar permisos individuales de usuarios'
            ],
            
            // Gestión de roles
            [
                'clave' => 'rol.ver',
                'descripcion' => 'Ver roles del sistema'
            ],
            [
                'clave' => 'rol.crear',
                'descripcion' => 'Crear nuevos roles'
            ],
            [
                'clave' => 'rol.editar',
                'descripcion' => 'Editar roles existentes'
            ],
            [
                'clave' => 'rol.eliminar',
                'descripcion' => 'Eliminar roles'
            ],
            [
                'clave' => 'rol.asignar_permiso',
                'descripcion' => 'Asignar permisos a roles'
            ]
        ];
        
        foreach ($permisos as $permiso) {
            // Verificar si ya existe
            $existe = $this->db->table('permisos')
                ->where('clave', $permiso['clave'])
                ->countAllResults();
            
            if ($existe == 0) {
                $this->db->table('permisos')->insert($permiso);
                echo "✓ Permiso creado: {$permiso['clave']}\n";
            } else {
                echo "- Permiso ya existe: {$permiso['clave']}\n";
            }
        }
    }
}
