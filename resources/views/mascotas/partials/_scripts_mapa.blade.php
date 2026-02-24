{{-- resources/views/mascotas/partials/_scripts_mapa.blade.php --}}

<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>

<script>
// Variables globales
let map;
let marker;
let ubicacionSeleccionada = false;

// Detectar navegador
const esSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
const esChrome = /chrome/i.test(navigator.userAgent) && !/edg/i.test(navigator.userAgent);

console.log('Navegador detectado:', esSafari ? 'Safari' : (esChrome ? 'Chrome' : 'Otro'));

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    initMapa();
    configurarBotonGPS();
    configurarValidacion();
});

/**
 * Inicializar el mapa
 */
function initMapa() {
    // Ubicación por defecto (México)
    const defaultLocation = [23.6345, -102.5528];

    // Crear mapa
    map = L.map('map').setView(defaultLocation, 5);

    // Forzar recalculo del tamaño (importante para Safari)
    setTimeout(() => map.invalidateSize(), 300);

    // Capa de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Crear marcador
    marker = L.marker(defaultLocation, {
        draggable: true
    });

    // Evento: clic en mapa
    map.on('click', function(e) {
        colocarMarcador(e.latlng);
    });

    // Evento: arrastrar marcador
    marker.on('dragend', function(e) {
        actualizarCoordenadas(e.target.getLatLng());
    });

    // Verificar coordenadas previas
    const latPrevia = document.getElementById('latitud')?.value;
    const lngPrevia = document.getElementById('longitud')?.value;

    if (latPrevia && lngPrevia && latPrevia !== '' && parseFloat(latPrevia) !== 0) {
        colocarMarcador(L.latLng(parseFloat(latPrevia), parseFloat(lngPrevia)));
    } else {
        // Mensaje inicial
        actualizarStatusEspera();
    }
}

/**
 * Actualizar status de espera
 */
function actualizarStatusEspera() {
    const statusDiv = document.getElementById('ubicacionStatus');
    statusDiv.innerHTML = `
        <strong style="color: #bf8f4a;">📍 Selecciona la ubicación</strong>
        <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">
            Haz clic en el mapa o usa el botón GPS
        </p>
    `;
}

/**
 * Colocar marcador
 */
function colocarMarcador(latlng) {
    if (!map.hasLayer(marker)) {
        marker.addTo(map);
    }
    marker.setLatLng(latlng);
    map.setView([latlng.lat, latlng.lng], 16);
    actualizarCoordenadas(latlng);
}

/**
 * Actualizar coordenadas
 */
function actualizarCoordenadas(latlng) {
    const lat = latlng.lat.toFixed(7);
    const lng = latlng.lng.toFixed(7);

    document.getElementById('latitud').value = lat;
    document.getElementById('longitud').value = lng;
    document.getElementById('latDisplay').textContent = lat;
    document.getElementById('lonDisplay').textContent = lng;
    document.getElementById('coordenadasDisplay').style.display = 'block';

    const statusDiv = document.getElementById('ubicacionStatus');
    statusDiv.innerHTML = `
        <strong style="color: #2e7d32;">✅ Ubicación seleccionada</strong>
        <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">
            Lat: ${lat}, Lon: ${lng}
        </p>
    `;
    statusDiv.style.backgroundColor = '#e8f5e9';
    statusDiv.style.borderLeftColor = '#2e7d32';

    ubicacionSeleccionada = true;
}

/**
 * Configurar botón GPS (UNIVERSAL - funciona en Safari y Chrome)
 */
function configurarBotonGPS() {
    const btnGPS = document.getElementById('obtenerUbicacion');
    if (!btnGPS) return;

    btnGPS.addEventListener('click', function(e) {
        e.preventDefault();

        // Deshabilitar botón
        this.disabled = true;
        this.innerHTML = '⏳ Solicitando permiso...';

        // Pequeña pausa para Safari
        setTimeout(() => {
            solicitarUbicacion(this);
        }, 100);
    });
}

/**
 * Solicitar ubicación (optimizado para todos los navegadores)
 */
function solicitarUbicacion(boton) {
    const statusDiv = document.getElementById('ubicacionStatus');

    // Verificar soporte
    if (!navigator.geolocation) {
        mostrarError('Tu navegador no soporta geolocalización.', boton);
        return;
    }

    // Mensaje según navegador
    if (esSafari) {
        statusDiv.innerHTML = `
            <strong style="color: #bf8f4a;">🔄 Safari: Solicitando ubicación...</strong>
            <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">
                🔍 Safari mostrará un mensaje. Haz clic en "Permitir" o "Allow".
            </p>
            <p style="margin: 0.3rem 0 0 0; font-size: 0.85rem;">
                Si no ves el mensaje, busca el candado 🔒 en la barra de direcciones.
            </p>
        `;
    } else {
        statusDiv.innerHTML = `
            <strong style="color: #bf8f4a;">🔄 Obteniendo ubicación...</strong>
            <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">
                Esperando señal GPS...
            </p>
        `;
    }

    statusDiv.style.backgroundColor = '#fff8e6';
    statusDiv.style.borderLeftColor = '#bf8f4a';

    // Opciones específicas por navegador
    const opciones = {
        enableHighAccuracy: esChrome ? true : false, // Chrome funciona mejor con true, Safari con false
        timeout: 15000,
        maximumAge: esSafari ? 60000 : 0 // Safari acepta caché, Chrome prefiere fresca
    };

    navigator.geolocation.getCurrentPosition(
        // Éxito
        (position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            const precision = position.coords.accuracy;

            colocarMarcador(L.latLng(lat, lng));

            let mensajePrecision = '';
            if (precision <= 20) mensajePrecision = 'Alta precisión';
            else if (precision <= 100) mensajePrecision = 'Precisión media';
            else mensajePrecision = 'Precisión baja';

            statusDiv.innerHTML = `
                <strong style="color: #2e7d32;">✅ Ubicación obtenida (${mensajePrecision})</strong>
                <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">
                    Precisión: ±${Math.round(precision)} metros
                </p>
            `;

            boton.disabled = false;
            boton.innerHTML = '📍 Ubicación obtenida ✓';

            setTimeout(() => {
                boton.innerHTML = '📍 Obtener Mi Ubicación Actual';
            }, 3000);
        },
        // Error
        (error) => {
            let mensajeError = '';
            let sugerencia = '';

            switch(error.code) {
                case error.PERMISSION_DENIED:
                    mensajeError = 'Permiso denegado';
                    if (esSafari) {
                        sugerencia = 'En Safari: Ve a Safari → Ajustes → Sitios web → Ubicación → Permitir. O haz clic en el candado 🔒.';
                    } else {
                        sugerencia = 'Haz clic en el candado 🔒 en la barra de direcciones y permite el acceso.';
                    }
                    break;

                case error.POSITION_UNAVAILABLE:
                    mensajeError = 'GPS no disponible';
                    if (esSafari) {
                        sugerencia = 'En Mac, necesitas WiFi activado (aunque uses cable). Ve a Ajustes del Sistema → Privacidad → Localización.';
                    } else {
                        sugerencia = 'Verifica que el GPS esté activado en tu dispositivo.';
                    }
                    break;

                case error.TIMEOUT:
                    mensajeError = 'Tiempo de espera agotado';
                    sugerencia = 'Asegúrate de tener buena señal y vuelve a intentar.';
                    break;

                default:
                    mensajeError = 'Error desconocido';
                    sugerencia = 'Intenta nuevamente o selecciona en el mapa.';
            }

            mostrarError(`${mensajeError}. ${sugerencia}`, boton);
        },
        opciones
    );
}

/**
 * Mostrar error
 */
function mostrarError(mensaje, boton) {
    const statusDiv = document.getElementById('ubicacionStatus');

    statusDiv.innerHTML = `
        <strong style="color: #c62828;">❌ No se pudo obtener ubicación</strong>
        <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">${mensaje}</p>
        <p style="margin: 0.8rem 0 0 0; font-size: 0.9rem; color: #5d4037;">
            <strong>📍 Alternativa:</strong> Haz clic directamente en el mapa para marcar la ubicación.
        </p>
    `;
    statusDiv.style.backgroundColor = '#ffebee';
    statusDiv.style.borderLeftColor = '#c62828';

    boton.disabled = false;
    boton.innerHTML = '📍 Obtener Mi Ubicación Actual';
}

/**
 * Configurar validación
 */
function configurarValidacion() {
    const form = document.querySelector('form');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        const lat = document.getElementById('latitud').value;
        const lng = document.getElementById('longitud').value;

        if (!lat || !lng || lat === '' || parseFloat(lat) === 0) {
            e.preventDefault();

            alert('❌ Debes seleccionar la ubicación en el mapa');

            document.getElementById('map').style.borderColor = '#c62828';
            document.getElementById('map').scrollIntoView({ behavior: 'smooth' });

            const statusDiv = document.getElementById('ubicacionStatus');
            statusDiv.innerHTML = `
                <strong style="color: #c62828;">❌ Ubicación requerida</strong>
                <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">
                    Haz clic en el mapa para marcar dónde se perdió.
                </p>
            `;
            statusDiv.style.backgroundColor = '#ffebee';
            statusDiv.style.borderLeftColor = '#c62828';
        }
    });
}

// Para Safari: instrucciones adicionales si es necesario
if (esSafari) {
    console.log('🔍 Safari detectado. Asegúrate de:');
    console.log('1. WiFi activado');
    console.log('2. Permisos en Ajustes del Sistema → Privacidad → Localización');
    console.log('3. Hacer clic en el candado 🔒 y permitir ubicación');
}
</script>