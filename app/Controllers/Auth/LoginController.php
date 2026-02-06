<?php

namespace App\Controllers\Auth;

use CodeIgniter\Shield\Controllers\LoginController as ShieldLogin;
use CodeIgniter\Shield\Authentication\Authenticators\Session;
use App\Filters\LoginThrottleFilter;

class LoginController extends ShieldLogin
{
    /**
     * Muestra el formulario de login con información de bloqueo
     */
    public function loginView()
    {
        // Si el usuario ya está autenticado, redirigir al dashboard
        if (auth()->loggedIn()) {
            return redirect()->to(config('Auth')->redirects['login']);
        }
        
        // Verificar si está bloqueado
        $lockTime = LoginThrottleFilter::getRemainingLockTime($this->request);
        
        return view(config('Auth')->views['login'], [
            'lockTime' => $lockTime
        ]);
    }

    /**
     * Maneja los intentos de login
     */
    public function loginAction(): \CodeIgniter\HTTP\RedirectResponse
    {
        // Verificar si está bloqueado ANTES de procesar
        if (LoginThrottleFilter::isLocked($this->request)) {
            $remainingTime = LoginThrottleFilter::getRemainingLockTime($this->request);
            
            $message = "Demasiados intentos fallidos de inicio de sesión. ";
            $message .= "Por favor espera <strong>{$remainingTime} segundos</strong> antes de intentar nuevamente. ";
            $message .= "Esta medida protege tu cuenta.";
            
            return redirect()->route('login')->with('error', $message)->withInput();
        }

        // Validar los campos del formulario
        $rules = $this->getValidationRules();

        if (! $this->validateData($this->request->getPost(), $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Intentar login
        $credentials = $this->getCredentials();
        $remember    = (bool) $this->request->getPost('remember');

        /** @var Session $authenticator */
        $authenticator = auth('session')->getAuthenticator();

        $result = $authenticator->remember($remember)->attempt($credentials);

        if (! $result->isOK()) {
            // Login fallido - registrar intento
            LoginThrottleFilter::recordFailedAttempt($this->request);
            
            return redirect()->route('login')->with('error', $result->reason())->withInput();
        }

        // Login exitoso - limpiar intentos
        LoginThrottleFilter::clearAttempts($this->request);

        // Redirigir al panel de usuario
        return redirect()->to(config('Auth')->redirects['login']);
    }

    /**
     * Obtiene las credenciales del formulario
     */
    protected function getCredentials(): array
    {
        $credentials = [
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
        ];

        return $this->cleanCredentials($credentials);
    }

    /**
     * Limpia las credenciales
     */
    protected function cleanCredentials(array $credentials): array
    {
        foreach ($credentials as $key => $value) {
            $credentials[$key] = trim($value ?? '');
        }

        return $credentials;
    }

    /**
     * Obtiene las reglas de validación
     */
    protected function getValidationRules(): array
    {
        return [
            'email' => [
                'label' => 'Correo electrónico',
                'rules' => 'required|valid_email',
            ],
            'password' => [
                'label' => 'Contraseña',
                'rules' => 'required',
            ],
        ];
    }
    
    /**
     * API: Verifica el estado de bloqueo
     */
    public function checkLockStatus()
    {
        $lockTime = LoginThrottleFilter::getRemainingLockTime($this->request);
        
        return $this->response->setJSON([
            'locked' => $lockTime > 0,
            'remaining_time' => $lockTime
        ]);
    }
}
