{{-- Scripts del Modal de Recompensa --}}
<script>
// Esperar a que el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Modal de Recompensa
    function abrirModalRecompensa() {
        document.getElementById('modalRecompensa').classList.add('show');
    }

    function cerrarModalRecompensa() {
        document.getElementById('modalRecompensa').classList.remove('show');
    }

    window.guardarRecompensa = function() {
        const monto = parseFloat(document.getElementById('montoRecompensa').value) || 0;
        const metodoPago = document.getElementById('metodoPagoRecompensa').value.trim();
        
        document.getElementById('recompensa').value = monto;
        document.getElementById('metodoPago').value = metodoPago;
        
        if (monto > 0) {
            document.getElementById('recompensaDisplay').textContent = '$' + monto.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
            document.getElementById('recompensaActual').style.display = 'block';
            document.getElementById('btnRecompensaTexto').textContent = 'Modificar Recompensa';
            document.getElementById('btnAbrirRecompensa').style.backgroundColor = 'var(--pp-sage)';
            
            // Mostrar método de pago si existe
            if (metodoPago) {
                document.getElementById('metodoPagoTexto').textContent = metodoPago;
                document.getElementById('metodoPagoDisplay').style.display = 'block';
            } else {
                document.getElementById('metodoPagoDisplay').style.display = 'none';
            }
        } else {
            document.getElementById('recompensaActual').style.display = 'none';
            document.getElementById('btnRecompensaTexto').textContent = 'Ofrecer Recompensa (Opcional)';
            document.getElementById('btnAbrirRecompensa').style.backgroundColor = 'var(--pp-honey)';
        }
        
        cerrarModalRecompensa();
    };

    window.cerrarModalRecompensa = cerrarModalRecompensa;

    // Event listener para abrir modal
    document.getElementById('btnAbrirRecompensa').addEventListener('click', abrirModalRecompensa);

    // Cerrar modal al hacer clic fuera
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('modalRecompensa');
        if (event.target === modal) {
            cerrarModalRecompensa();
        }
    });
});
</script>
