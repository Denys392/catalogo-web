<?php

namespace App\Models;

use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;

class UserModel extends ShieldUserModel
{
    /**
     * Obtener usuario con su email
     */
    public function getUserWithEmail(int $userId): ? array
    {
        $user = $this->find($userId);
        
        if (!$user) {
            return null;
        }
        
        // Obtener email desde auth_identities
        $identityModel = model('CodeIgniter\Shield\Models\UserIdentityModel');
        $emailIdentity = $identityModel
            ->where('user_id', $userId)
            ->where('type', 'email_2fa')
            ->first();
        
        $user['email'] = $emailIdentity ? $emailIdentity->secret : null;
        
        return $user;
    }
    
    /**
     * Obtener todos los usuarios con sus emails
     */
    public function getAllWithEmails(): array
    {
        $users = $this->findAll();
        $identityModel = model('CodeIgniter\Shield\Models\UserIdentityModel');
        
        foreach ($users as &$user) {
            $emailIdentity = $identityModel
                ->where('user_id', $user['id'])
                ->where('type', 'email_2fa')
                ->first();
            
            $user['email'] = $emailIdentity ? $emailIdentity->secret : null;
        }
        
        return $users;
    }
    
    /**
     * Crear usuario con email y password
     */
    public function crearUsuarioCompleto(array $data): bool
    {
        $users = auth()->getProvider();
        
        $user = new \CodeIgniter\Shield\Entities\User([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'active' => $data['active'] ?? 1,
        ]);

        return $users->save($user);
    }
}