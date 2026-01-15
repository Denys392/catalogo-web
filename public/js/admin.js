// ============================================
// Toggle Sidebar (móvil)
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
        });
        
        // Cerrar sidebar al hacer click fuera (móvil)
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (! sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                    sidebar.classList.remove('open');
                }
            }
        });
    }
    
    // ============================================
    // Auto-cerrar alertas después de 5 segundos
    // ============================================
    const alerts = document.querySelectorAll('. alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.animation = 'fadeOut 0.3s ease';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
});

// ============================================
// Animación de fade out
// ============================================
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(-10px); }
    }
`;
document.head.appendChild(style);

// ============================================
// Confirmación de eliminación
// ============================================
function confirmarEliminacion(mensaje) {
    return confirm(mensaje || '¿Estás seguro de que deseas eliminar este elemento?  Esta acción no se puede deshacer.');
}

// ============================================
// Previsualización de imágenes
// ============================================
function previsualizarImagen(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const preview = document.getElementById(previewId);
            if (preview) {
                preview. src = e.target.result;
                preview.style.display = 'block';
            }
        };
        
        reader. readAsDataURL(input.files[0]);
    }
}

// ============================================
// Validación de formularios
// ============================================
function validarFormulario(formId) {
    const form = document. getElementById(formId);
    if (! form) return true;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field. value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// ============================================
// Tooltip simple
// ============================================
document. querySelectorAll('[data-tooltip]').forEach(element => {
    element.addEventListener('mouseenter', function() {
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip';
        tooltip.textContent = this.getAttribute('data-tooltip');
        document.body. appendChild(tooltip);
        
        const rect = this.getBoundingClientRect();
        tooltip.style. top = rect.top - tooltip.offsetHeight - 5 + 'px';
        tooltip.style.left = rect. left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
    });
    
    element.addEventListener('mouseleave', function() {
        document.querySelectorAll('.tooltip').forEach(t => t.remove());
    });
});