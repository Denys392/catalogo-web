<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AsignarPermisosRolDuenoSeeder extends Seeder
{
    public function run()
    {
        // Obtener el ID del rol 'dueno'
        $rol = $this->db->table('roles')
            ->where('nombre', 'dueno')
            ->get()
            ->getRowArray();
        
        if (!$rol) {
            echo "✗ Rol 'dueno' no encontrado\n";
            return;
        }
        
        $rolId = $rol['id'];
        
        // Permisos a asignar al rol dueño
        $permisosClaves = [
            'usuario.ver',
            'usuario.crear',
            'usuario.editar',
            'usuario.eliminar',
            'usuario.cambiar_estado',
            'usuario.asignar_rol',
            'usuario.asignar_permiso',
            'rol.ver',
            'rol.crear',
            'rol.editar',
            'rol.eliminar',
            'rol.asignar_permiso'
        ];
        
        foreach ($permisosClaves as $clave) {
            // Obtener ID del permiso
            $permiso = $this->db->table('permisos')
                ->where('clave', $clave)
                ->get()
                ->getRowArray();
            
            if (!$permiso) {
                echo "✗ Permiso no encontrado: {$clave}\n";
                continue;
            }
            
            // Verificar si ya está asignado
            $existe = $this->db->table('rol_permisos')
                ->where('rol_id', $rolId)
                ->where('permiso_id', $permiso['id'])
                ->countAllResults();
            
            if ($existe == 0) {
                $this->db->table('rol_permisos')->insert([
                    'rol_id' => $rolId,
                    'permiso_id' => $permiso['id']
                ]);
                echo "✓ Permiso asignado: {$clave}\n";
            } else {
                echo "- Permiso ya asignado: {$clave}\n";
            }
        }
    }
}
