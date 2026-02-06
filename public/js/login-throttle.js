// Sistema de bloqueo de login con contador en tiempo real
(function() {
    const btnLogin = document.getElementById('btn-login');
    const btnText = document.getElementById('btn-text');
    const lockoutMessage = document.getElementById('lockout-message');
    const countdownEl = document.getElementById('countdown');
    const loginForm = document.querySelector('.login-form');
    
    // Obtener el tiempo de bloqueo desde el atributo data
    let lockTime = parseInt(btnLogin.getAttribute('data-lock-time') || '0');
    let countdownInterval = null;
    let isSubmitting = false;
    
    // Función para actualizar el estado de bloqueo
    function updateLockStatus(remainingTime) {
        if (remainingTime > 0) {
            // Está bloqueado
            btnLogin.disabled = true;
            btnLogin.style.opacity = '0.5';
            btnLogin.style.cursor = 'not-allowed';
            countdownEl.textContent = remainingTime;
            lockoutMessage.style.display = 'block';
            
            // Iniciar contador si no está activo
            if (!countdownInterval) {
                startCountdown(remainingTime);
            }
        } else {
            // No está bloqueado
            btnLogin.disabled = false;
            btnLogin.style.opacity = '1';
            btnLogin.style.cursor = 'pointer';
            lockoutMessage.style.display = 'none';
            
            // Detener contador si está activo
            if (countdownInterval) {
                clearInterval(countdownInterval);
                countdownInterval = null;
            }
        }
    }
    
    // Función para iniciar el contador
    function startCountdown(seconds) {
        let remaining = seconds;
        
        countdownInterval = setInterval(() => {
            remaining--;
            
            if (remaining <= 0) {
                clearInterval(countdownInterval);
                countdownInterval = null;
                updateLockStatus(0);
            } else {
                countdownEl.textContent = remaining;
            }
        }, 1000);
    }
    
    // Verificar estado al cargar la página
    if (lockTime > 0) {
        updateLockStatus(lockTime);
    }
    
    // Prevenir envíos múltiples
    loginForm.addEventListener('submit', function(e) {
        if (isSubmitting) {
            e.preventDefault();
            return false;
        }
        
        if (btnLogin.disabled) {
            e.preventDefault();
            return false;
        }
        
        isSubmitting = true;
        btnLogin.disabled = true;
        btnText.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i>Iniciando...';
    });
    
    // Verificar estado periódicamente cada 2 segundos
    setInterval(() => {
        if (lockTime > 0 || countdownInterval) {
            // Solo verificar si estaba bloqueado
            const baseUrl = window.location.origin;
            fetch(baseUrl + '/login/check-lock')
                .then(response => response.json())
                .then(data => {
                    if (data.remaining_time !== lockTime) {
                        lockTime = data.remaining_time;
                        if (countdownInterval) {
                            clearInterval(countdownInterval);
                            countdownInterval = null;
                        }
                        updateLockStatus(lockTime);
                    }
                })
                .catch(() => {
                    // Ignorar errores silenciosamente
                });
        }
    }, 2000);
})();
