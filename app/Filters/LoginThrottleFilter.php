<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filtro para limitar intentos de login
 * Bloquea después de 3 intentos fallidos por 30 segundos
 */
class LoginThrottleFilter implements FilterInterface
{
    /**
     * Número máximo de intentos permitidos
     */
    private const MAX_ATTEMPTS = 3;
    
    /**
     * Tiempo de bloqueo en segundos (30 segundos)
     */
    private const LOCKOUT_TIME = 30;
    
    /**
     * Tiempo para resetear el contador (5 minutos)
     */
    private const DECAY_TIME = 300;

    public function before(RequestInterface $request, $arguments = null)
    {
        // Solo aplicar en POST (cuando se envía el formulario)
        if ($request->getMethod() !== 'post') {
            return;
        }

        $throttleKey = $this->getThrottleKey($request);
        $cache = cache();
        
        // Obtener datos de intentos
        $attempts = $cache->get($throttleKey);
        
        if ($attempts === null) {
            // No hay intentos previos
            return;
        }

        // Verificar si está bloqueado
        if (isset($attempts['locked_until']) && $attempts['locked_until'] && time() < $attempts['locked_until']) {
            $remainingTime = $attempts['locked_until'] - time();
            
            $message = "🔒 Demasiados intentos fallidos de inicio de sesión. ";
            $message .= "Por favor espera <strong>{$remainingTime} segundos</strong> antes de intentar nuevamente. ";
            $message .= "Esta medida protege tu cuenta.";
            
            return redirect()
                ->back()
                ->with('error', $message)
                ->withInput();
        }

        // Si el bloqueo expiró, limpiar los intentos
        if (isset($attempts['locked_until']) && $attempts['locked_until'] && time() >= $attempts['locked_until']) {
            $cache->delete($throttleKey);
        }

        return;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No se necesita procesamiento después
    }

    /**
     * Registra un intento fallido de login
     */
    public static function recordFailedAttempt(RequestInterface $request): void
    {
        $throttleKey = self::getThrottleKey($request);
        $cache = cache();
        
        // Obtener intentos actuales
        $attempts = $cache->get($throttleKey);
        
        if ($attempts === null) {
            $attempts = [
                'count' => 0,
                'locked_until' => null,
                'first_attempt' => time()
            ];
        }

        // Si ya pasó el tiempo de decay, resetear
        if (isset($attempts['first_attempt']) && time() - $attempts['first_attempt'] > self::DECAY_TIME) {
            $attempts = [
                'count' => 0,
                'locked_until' => null,
                'first_attempt' => time()
            ];
        }

        // Incrementar contador
        $attempts['count']++;

        // Si alcanzó el máximo, bloquear
        if ($attempts['count'] >= self::MAX_ATTEMPTS) {
            $attempts['locked_until'] = time() + self::LOCKOUT_TIME;
        }

        // Guardar en cache (por el tiempo de decay)
        $cache->save($throttleKey, $attempts, self::DECAY_TIME);
    }

    /**
     * Limpia los intentos después de un login exitoso
     */
    public static function clearAttempts(RequestInterface $request): void
    {
        $throttleKey = self::getThrottleKey($request);
        cache()->delete($throttleKey);
    }

    /**
     * Verifica si el usuario puede intentar login
     * Retorna true si está bloqueado
     */
    public static function isLocked(RequestInterface $request): bool
    {
        $throttleKey = self::getThrottleKey($request);
        $cache = cache();
        
        $attempts = $cache->get($throttleKey);
        
        if ($attempts === null) {
            return false;
        }

        // Verificar si está bloqueado
        if (isset($attempts['locked_until']) && $attempts['locked_until'] && time() < $attempts['locked_until']) {
            return true;
        }

        return false;
    }

    /**
     * Obtiene el tiempo restante de bloqueo
     */
    public static function getRemainingLockTime(RequestInterface $request): int
    {
        $throttleKey = self::getThrottleKey($request);
        $cache = cache();
        
        $attempts = $cache->get($throttleKey);
        
        if ($attempts === null) {
            return 0;
        }

        if (isset($attempts['locked_until']) && $attempts['locked_until'] && time() < $attempts['locked_until']) {
            return $attempts['locked_until'] - time();
        }

        return 0;
    }

    /**
     * Genera la clave única para el throttling basada en IP
     */
    private static function getThrottleKey(RequestInterface $request): string
    {
        $ip = $request->getIPAddress();
        return 'login_throttle_' . md5($ip);
    }
}
