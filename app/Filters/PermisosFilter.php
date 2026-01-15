<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermisosFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!auth()->loggedIn()) {
            $session = session();
            $session->setTempdata('beforeLoginUrl', (string) $request->getUri(), 300); // 5 minutos
            
            return redirect()->to('/login')
                ->with('error', 'Debes iniciar sesión para acceder');
        }
        
        $user = auth()->user();
        
        if (!$user->active) {
            auth()->logout();
            return redirect()->to('/login')
                ->with('error', 'Tu cuenta está desactivada');
        }
        
        if (empty($arguments)) {
            return null;
        }
        
        helper('permisos');
        
        $clavePermiso = $arguments[0];
        
        if (!tiene_permiso($clavePermiso)) {
            return redirect()->to('/user')
                ->with('error', 'No tienes permiso para acceder a esta sección');
        }
        
        return null;
    }

    /**
     * Después de la ejecución (no hace nada)
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {

    }
}