<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SetPasswordsSeeder extends Seeder
{
    public function run()
    {
        $users = auth()->getProvider();
        $db = \Config\Database::connect();
        
        // ============================================
        // USUARIO 1: Propietario (Dueño)
        // ============================================
        
        // Buscar usuario por username
        $propietario = $users->where('username', 'propietario')->first();
        
        if ($propietario) {
            echo " Creando password para Propietario.. .\n";
            
            // Verificar si ya tiene identidad email_password
            $identityExists = $db->table('auth_identities')
                ->where('user_id', $propietario->id)
                ->where('type', 'email_password')
                ->get()
                ->getRow();
            
            if (!$identityExists) {
                // Obtener el email desde email_2fa
                $emailIdentity = $db->table('auth_identities')
                    ->where('user_id', $propietario->id)
                    ->where('type', 'email_2fa')
                    ->get()
                    ->getRow();
                
                if ($emailIdentity) {
                    // Crear identidad email_password
                    $propietario->email = $emailIdentity->secret;
                    $propietario->password = 'dueno123';
                    
                    if ($users->save($propietario)) {
                        echo " Password creado para: {$emailIdentity->secret} / dueno123\n";
                    } else {
                        echo " Error: " . print_r($users->errors(), true) . "\n";
                    }
                }
            } else {
                echo " Ya tiene password configurado\n";
            }
        } else {
            echo " Usuario 'propietario' no encontrado\n";
        }
        
        // ============================================
        // USUARIO 2: Developer
        // ============================================
        
        $dev = $users->where('username', 'desarrollador')->first();
        
        if ($dev) {
            echo "📝 Creando password para Developer...\n";
            
            $identityExists = $db->table('auth_identities')
                ->where('user_id', $dev->id)
                ->where('type', 'email_password')
                ->get()
                ->getRow();
            
            if (!$identityExists) {
                $emailIdentity = $db->table('auth_identities')
                    ->where('user_id', $dev->id)
                    ->where('type', 'email_2fa')
                    ->get()
                    ->getRow();
                
                if ($emailIdentity) {
                    $dev->email = $emailIdentity->secret;
                    $dev->password = 'dev123';
                    
                    if ($users->save($dev)) {
                        echo " Password creado para: {$emailIdentity->secret} / dev123\n";
                    } else {
                        echo " Error: " . print_r($users->errors(), true) . "\n";
                    }
                }
            } else {
                echo " Ya tiene password configurado\n";
            }
        } else {
            echo " Usuario 'desarrollador' no encontrado\n";
        }
        
        echo "\n Proceso completado\n\n";
        echo " Credenciales:\n";
        echo "   Propietario: propietario@noviasconamor.com / dueno123\n";
        echo "   Developer:    developer@noviasconamor.com / dev123\n";
    }
}