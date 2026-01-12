// ===== MENÚ HAMBURGUESA =====
const hamburger = document.getElementById('hamburger');
const navMain = document.getElementById('nav-main');
const menuOverlay = document.getElementById('menu-overlay');

if (hamburger) {
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        navMain.classList.toggle('active');
        menuOverlay.classList.toggle('active');
        document.body.style.overflow = navMain.classList.contains('active') ? 'hidden' : '';
    });

    menuOverlay.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navMain.classList.remove('active');
        menuOverlay.classList.remove('active');
        document.body.style.overflow = '';
    });

    const navLinks = navMain.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navMain.classList.remove('active');
            menuOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    });
}

// ===== BÚSQUEDA CON DATOS CARGADOS =====
let vestidosData = []; // Cache de vestidos
let dataLoaded = false;

const btnSearch = document.getElementById('btn-search');
const searchBar = document.getElementById('search-bar');
const btnCloseSearch = document.getElementById('btn-close-search');
const searchInput = document.getElementById('search-input');
const searchResults = document.getElementById('search-results');

// Función para cargar datos de vestidos
async function cargarDatosVestidos() {
    if (dataLoaded) return; // Ya están cargados
    
    try {
        const response = await fetch('/api/vestidos/search');
        if (response.ok) {
            vestidosData = await response.json();
            dataLoaded = true;
            console.log('Datos de vestidos cargados:', vestidosData. length);
        }
    } catch (error) {
        console.error('Error al cargar datos:', error);
    }
}

// Función para buscar en los datos cargados
function buscarVestidos(query) {
    const queryLower = query.toLowerCase().trim();
    
    return vestidosData
        .filter(v => 
            v.nombre.toLowerCase().includes(queryLower) ||
            v.categoria.toLowerCase().includes(queryLower) ||
            v.codigo.includes(queryLower)
        )
        .slice(0, 5); // Limitar a 5 resultados
}

// Función para mostrar resultados
function mostrarResultados(resultados) {
    if (resultados.length === 0) {
        searchResults.innerHTML = `
            <div class="search-empty">
                <p>No se encontraron resultados</p>
            </div>
        `;
        return;
    }

    const html = resultados.map(vestido => `
        <div class="search-result-item" data-id="${vestido.id}">
            <img src="/uploads/vestidos/${vestido. imagen}" 
                 alt="${vestido.nombre}"
                 class="search-result-img">
            <div class="search-result-info">
                <h4>${vestido.nombre}</h4>
                <p class="search-result-meta">
                    <span class="categoria">${vestido.categoria}</span>
                    <span class="codigo">#${vestido.codigo}</span>
                </p>
            </div>
        </div>
    `).join('');

    searchResults.innerHTML = html;

    // Agregar eventos de clic
    const items = searchResults.querySelectorAll('.search-result-item');
    items.forEach(item => {
        item.addEventListener('click', () => {
            const id = item.dataset.id;
            window.location.href = `/catalogo/vestido/${id}`;
        });
    });
}

// Evento al abrir búsqueda
if (btnSearch) {
    btnSearch.addEventListener('click', async () => {
        searchBar.classList.toggle('active');
        
        if (searchBar.classList.contains('active')) {
            // Cargar datos si aún no están cargados
            if (!dataLoaded) {
                searchResults.innerHTML = '<div class="search-loading"><p>Cargando... </p></div>';
                searchResults.classList.add('active');
                await cargarDatosVestidos();
                searchResults.classList.remove('active');
            }
            
            setTimeout(() => searchInput.focus(), 300);
        }
    });
}

// Evento de cierre
if (btnCloseSearch) {
    btnCloseSearch.addEventListener('click', () => {
        searchBar.classList.remove('active');
        searchInput.value = '';
        searchResults.classList.remove('active');
    });
}

// Evento de input - buscar mientras escribe
if (searchInput) {
    let timeoutId = null;
    
    searchInput.addEventListener('input', (e) => {
        const query = e.target.value. trim();
        
        // Limpiar timeout anterior
        clearTimeout(timeoutId);
        
        if (query.length < 1) {
            searchResults.classList.remove('active');
            return;
        }

        // Debounce: esperar 300ms después de que el usuario deje de escribir
        timeoutId = setTimeout(() => {
            const resultados = buscarVestidos(query);
            mostrarResultados(resultados);
            searchResults.classList.add('active');
        }, 300);
    });
}

// Cerrar búsqueda al hacer clic fuera
document.addEventListener('click', (e) => {
    if (!e.target.closest('.search-bar') && !e.target.closest('.btn-search')) {
        searchBar.classList.remove('active');
        searchResults.classList.remove('active');
    }
});

// Navegación con teclado (opcional pero útil)
if (searchInput) {
    searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            searchBar.classList.remove('active');
            searchResults.classList.remove('active');
            searchInput.value = '';
        }
    });
}