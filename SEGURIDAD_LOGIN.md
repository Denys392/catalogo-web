# Sistema de Protección de Intentos de Login

## 📋 Descripción

Sistema de seguridad que limita los intentos de inicio de sesión para proteger contra ataques de fuerza bruta.

## 🔐 Características

- **Límite de intentos**: Máximo 3 intentos fallidos
- **Tiempo de bloqueo**: 30 segundos después de exceder el límite
- **Reseteo automático**: Los contadores se reinician después de 5 minutos sin actividad
- **Basado en IP**: El bloqueo se aplica por dirección IP
- **Limpieza automática**: Los intentos se limpian después de un login exitoso

## 🛠️ Componentes Implementados

### 1. Filtro de Throttling (`LoginThrottleFilter.php`)
Ubicación: `app/Filters/LoginThrottleFilter.php`

**Funciones principales:**
- `before()`: Verifica si la IP está bloqueada antes de procesar el login
- `recordFailedAttempt()`: Registra un intento fallido y aplica bloqueo si es necesario
- `clearAttempts()`: Limpia los intentos después de un login exitoso

**Constantes configurables:**
```php
MAX_ATTEMPTS = 3;      // Número máximo de intentos
LOCKOUT_TIME = 30;     // Tiempo de bloqueo en segundos
DECAY_TIME = 300;      // Tiempo para resetear contador (5 minutos)
```

### 2. Controlador Personalizado (`LoginController.php`)
Ubicación: `app/Controllers/Auth/LoginController.php`

Extiende el controlador de login de CodeIgniter Shield y agrega:
- Registro de intentos fallidos
- Limpieza de intentos en login exitoso
- Validación mejorada de credenciales

### 3. Configuración de Rutas
Ubicación: `app/Config/Routes.php`

```php
$routes->post('login', '\App\Controllers\Auth\LoginController::loginAction', ['filter' => 'login-throttle']);
```

El filtro `login-throttle` se aplica automáticamente a la ruta de login.

### 4. Registro del Filtro
Ubicación: `app/Config/Filters.php`

```php
'login-throttle' => \App\Filters\LoginThrottleFilter::class,
```

## 📊 Flujo de Funcionamiento

```
1. Usuario intenta login → Filtro verifica si está bloqueado
                        ↓
2. Si NO está bloqueado → Procesa login
                        ↓
3. Login FALLIDO → Registra intento
                 → Si alcanza 3 intentos → BLOQUEA por 30 segundos
                        ↓
4. Login EXITOSO → Limpia todos los intentos
```

## 💾 Almacenamiento

Los datos se almacenan en **caché de archivos** (`writable/cache/`):

```php
Estructura de datos:
[
    'count' => 2,                    // Número de intentos actual
    'locked_until' => 1706832600,    // Timestamp de desbloqueo
    'first_attempt' => 1706832300    // Timestamp del primer intento
]
```

**Clave de caché**: `login_throttle_{md5(IP_ADDRESS)}`

## ⚙️ Personalización

### Cambiar el número de intentos permitidos

```php
// En app/Filters/LoginThrottleFilter.php
private const MAX_ATTEMPTS = 5; // Cambiar de 3 a 5
```

### Cambiar el tiempo de bloqueo

```php
// En app/Filters/LoginThrottleFilter.php
private const LOCKOUT_TIME = 60; // Cambiar de 30 a 60 segundos
```

### Cambiar el tiempo de reseteo

```php
// En app/Filters/LoginThrottleFilter.php
private const DECAY_TIME = 600; // Cambiar de 5 a 10 minutos
```

## 🔍 Monitoreo

Para revisar los intentos de login bloqueados, puedes verificar los archivos de caché:

```bash
ls writable/cache/
```

## 🚨 Mensajes al Usuario

**Cuando está bloqueado:**
> 🔒 Demasiados intentos fallidos de inicio de sesión. Por favor espera **X segundos** antes de intentar nuevamente. Esta medida protege tu cuenta.

**Cuando el login falla:**
> El mensaje estándar de CodeIgniter Shield (credenciales incorrectas)

## 🔒 Seguridad Adicional

Este sistema complementa otras medidas de seguridad:
- ✅ Protección CSRF (CodeIgniter)
- ✅ Validación de entrada
- ✅ Hashing de contraseñas (Shield)
- ✅ Sistema de permisos y roles

## 📝 Notas Importantes

1. **Los intentos se cuentan por IP**, no por usuario. Esto protege mejor contra ataques automatizados.
2. **El bloqueo es temporal** y se elimina automáticamente después del tiempo configurado.
3. **No afecta usuarios ya logueados** - solo se aplica al formulario de login.
4. **Compatible con Shield** - no interfiere con otras funcionalidades de autenticación.

## 🧪 Pruebas

Para probar el sistema:

1. Ir a `/login`
2. Intentar login con credenciales incorrectas 3 veces
3. En el 4to intento, debería aparecer el mensaje de bloqueo
4. Esperar 30 segundos y volver a intentar
5. El acceso debería permitirse nuevamente

## 💡 Recomendaciones

- Para producción, considera aumentar `LOCKOUT_TIME` a 60-120 segundos
- Monitorea los logs si hay muchos bloqueos legítimos (usuarios olvidando contraseñas)
- Considera implementar notificaciones por email después de X intentos fallidos
- Para mayor seguridad, implementa captcha después de 2 intentos fallidos

---

**Desarrollado para**: Novias con Amor - Catálogo Web  
**Fecha**: Febrero 2026  
**Desarrollador**: Egresados Code
