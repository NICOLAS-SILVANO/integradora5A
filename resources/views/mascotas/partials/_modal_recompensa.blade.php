{{-- Modal de Recompensa --}}
<div class="modal" id="modalRecompensa" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="color: var(--pp-coffee-dark); font-weight: 700; margin: 0;">Ofrecer Recompensa</h5>
            </div>
            <div class="modal-body">
                <p style="color: var(--pp-coffee-mid); margin-bottom: 1.5rem;">
                    Ofrecer una recompensa puede motivar a más personas a ayudar en la búsqueda de tu mascota.
                </p>
                
                <div class="mb-3">
                    <label for="montoRecompensa" class="form-label" style="font-weight: 600; color: var(--pp-coffee-dark);">
                        Monto de la Recompensa
                    </label>
                    <div class="input-group">
                        <span class="input-group-text" style="background-color: var(--pp-honey); color: white; font-weight: 700; font-size: 1.2rem;">$</span>
                        <input type="number" 
                               class="form-control" 
                               id="montoRecompensa" 
                               step="100"
                               min="0"
                               value="0"
                               placeholder="Ej: 1000"
                               style="font-size: 1.2rem; font-weight: 600;">
                    </div>
                    <small style="color: var(--pp-coffee-mid);">
                        Montos sugeridos: $500, $1,000, $2,000, $5,000
                    </small>
                </div>

                <div class="mb-3">
                    <label for="metodoPagoRecompensa" class="form-label" style="font-weight: 600; color: var(--pp-coffee-dark);">
                        ¿Cómo realizarás el pago? <span class="text-muted">(Opcional)</span>
                    </label>
                    <textarea 
                        class="form-control" 
                        id="metodoPagoRecompensa" 
                        rows="3"
                        placeholder="Ej: Efectivo al momento de la entrega, Transferencia bancaria, Depósito, etc."
                        style="border-radius: 8px; resize: none;"></textarea>
                    <small style="color: var(--pp-coffee-mid);">
                        Describe cómo y cuándo se entregará la recompensa
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" 
                        class="btn" 
                        onclick="cerrarModalRecompensa()"
                        style="background-color: var(--pp-clay); color: white; font-weight: 600; border: none; padding: 0.7rem 1.5rem; border-radius: 8px;">
                    Cancelar
                </button>
                <button type="button" 
                        class="btn"
                        onclick="guardarRecompensa()"
                        style="background-color: var(--pp-honey); color: white; font-weight: 600; border: none; padding: 0.7rem 1.5rem; border-radius: 8px;">
                    Confirmar
                </button>
            </div>
        </div>
    </div>
</div>
