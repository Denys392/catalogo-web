<?php

namespace App\Models;

use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;
use CodeIgniter\Shield\Entities\User;

class UserModel extends ShieldUserModel
{
    /**
     * Obtener usuario con su email
     * Retorna el objeto User con email cargado
     */
    public function getUserWithEmail(int $userId): ?User
    {
        $user = $this->find($userId);
        
        if (! $user) {
            return null;
        }
        
        //Buscar email en auth_identities (todos los tipos)
        $email = $this->getEmailFromIdentities($userId);
        
        if ($email) {
            $user->email = $email;
        }
        
        return $user;
    }
    
    /**
     * Obtener todos los usuarios con sus emails
     */
    public function getAllWithEmails(): array
    {
        $users = $this->findAll();
        
        foreach ($users as $user) {
            $email = $this->getEmailFromIdentities($user->id);
            
            if ($email) {
                $user->email = $email;
            }
        }
        
        return $users;
    }
    
    /**
     * Obtener todos los usuarios con sus emails, excluyendo aquellos con un rol específico
     * @param string $rolExcluir Nombre del rol a excluir (ej: 'dev')
     */
    public function getAllWithEmailsExcludingRole(string $rolExcluir): array
    {
        $db = \Config\Database::connect();
        
        // Obtener IDs de usuarios con el rol a excluir
        $usuariosExcluirIds = $db->table('usuario_roles ur')
            ->select('ur.user_id')
            ->join('roles r', 'r.id = ur.rol_id')
            ->where('r.nombre', $rolExcluir)
            ->get()
            ->getResultArray();
        
        $idsExcluir = array_column($usuariosExcluirIds, 'user_id');
        
        // Obtener todos los usuarios excepto los excluidos
        if (!empty($idsExcluir)) {
            $users = $this->whereNotIn('id', $idsExcluir)->findAll();
        } else {
            $users = $this->findAll();
        }
        
        // Agregar emails
        foreach ($users as $user) {
            $email = $this->getEmailFromIdentities($user->id);
            
            if ($email) {
                $user->email = $email;
            }
        }
        
        return $users;
    }
    
    /**
     * Obtener usuario como array (recomendado para vistas)
     */
    public function getUserAsArray(int $userId): ?array
    {
        $user = $this->find($userId);
        
        if (!$user) {
            return null;
        }
        
        //Obtener email (busca en todos los tipos)
        $email = $this->getEmailFromIdentities($userId) ??  'No disponible';
        
        return [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $email,
            'status' => $user->status,
            'status_message' => $user->status_message,
            'active' => $user->active,
            'last_active' => $user->last_active ? $user->last_active->format('Y-m-d H:i:s') : null,
            'created_at' => $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $user->updated_at ? $user->updated_at->format('Y-m-d H:i:s') : null,
        ];
    }
    
    /**
     * Convertir User entity a array con email
     */
    public function userToArray(User $user): array
    {
        return [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $this->getUserEmail($user),
            'status' => $user->status,
            'status_message' => $user->status_message,
            'active' => $user->active,
            'last_active' => $user->last_active,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ];
    }
    
    /**
     * Obtener email del usuario de forma segura
     */
    private function getUserEmail(User $user): string
    {
        try {
            $email = $user->email;
            if ($email) {
                return $email;
            }
        } catch (\Exception $e) {
            // Si falla, buscar en identities
        }
        
        return $this->getEmailFromIdentities($user->id) ?? 'No disponible';
    }
    
    /**
     * Obtener email desde identities (busca en TODOS los tipos)
     */
    private function getEmailFromIdentities(int $userId): ?string
    {
        $identityModel = model('CodeIgniter\Shield\Models\UserIdentityModel');
        
        // Buscar en cualquier tipo que contenga email
        $emailIdentity = $identityModel
            ->where('user_id', $userId)
            ->whereIn('type', ['email_password', 'email_2fa', 'email'])
            ->orderBy('type', 'DESC') // Prioridad: email_password > email_2fa > email
            ->first();
        
        return $emailIdentity ? $emailIdentity->secret : null;
    }
    
    /**
     * Crear usuario con email y password
     */
    public function crearUsuarioCompleto(array $data): bool
    {
        $users = auth()->getProvider();
        
        $user = new User([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'active' => $data['active'] ?? 1,
        ]);

        return $users->save($user);
    }
}