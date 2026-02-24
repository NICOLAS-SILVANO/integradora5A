/**
 * Modal de Términos y Condiciones - Patitas Perdidas
 * Maneja la apertura/cierre de modales y la aceptación de términos
 */

document.addEventListener('DOMContentLoaded', function () {
    // Elementos del DOM
    const termsModal = document.getElementById('termsModal');
    const privacyModal = document.getElementById('privacyModal');
    const cookiesModal = document.getElementById('cookiesModal');
    const legalModal = document.getElementById('legalModal');
    const termsCheckbox = document.getElementById('terminos_aceptados');
    
    // Botones de apertura
    const openTermsBtn = document.getElementById('openTermsModal');
    const openPrivacyBtn = document.getElementById('openPrivacyModal');
    const openCookiesBtn = document.getElementById('openCookiesModal');
    const openLegalBtn = document.getElementById('openLegalModal');
    
    // Botones de cierre - Modal de Términos
    const closeTermsBtn = document.getElementById('closeTermsModal');
    const declineTermsBtn = document.getElementById('declineTerms');
    const acceptTermsBtn = document.getElementById('acceptTerms');
    
    // Botones de cierre - Modal de Privacidad
    const closePrivacyBtn = document.getElementById('closePrivacyModal');
    const closePrivacyFooterBtn = document.getElementById('closePrivacy');
    
    // Botones de cierre - Modal de Cookies
    const closeCookiesBtn = document.getElementById('closeCookiesModal');
    const closeCookiesFooterBtn = document.getElementById('closeCookies');
    
    // Botones de cierre - Modal de Aviso Legal
    const closeLegalBtn = document.getElementById('closeLegalModal');
    const closeLegalFooterBtn = document.getElementById('closeLegal');

    // Variables para rastrear qué documentos se leyeron
    const documentsRead = {
        terms: false,
        privacy: false,
        cookies: false,
        legal: false
    };

    // Funciones para abrir modales
    function openModal(modal) {
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(modal, documentType) {
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
            
            // Marcar como leído
            if (documentType) {
                documentsRead[documentType] = true;
                checkAllDocumentsRead();
            }
        }
    }

    // Verificar si todos los documentos fueron leídos
    function checkAllDocumentsRead() {
        const allRead = documentsRead.terms && 
                       documentsRead.privacy && 
                       documentsRead.cookies && 
                       documentsRead.legal;
        
        // Solo sugerir aceptar si todos fueron leídos
        if (allRead && termsCheckbox && !termsCheckbox.checked) {
            // Opcional: mostrar notificación amigable
            console.log('Todos los documentos legales han sido leídos');
        }
    }

    // Event Listeners - Abrir modales
    if (openTermsBtn) {
        openTermsBtn.addEventListener('click', function (e) {
            e.preventDefault();
            openModal(termsModal);
        });
    }

    if (openPrivacyBtn) {
        openPrivacyBtn.addEventListener('click', function (e) {
            e.preventDefault();
            openModal(privacyModal);
        });
    }

    if (openCookiesBtn) {
        openCookiesBtn.addEventListener('click', function (e) {
            e.preventDefault();
            openModal(cookiesModal);
        });
    }

    if (openLegalBtn) {
        openLegalBtn.addEventListener('click', function (e) {
            e.preventDefault();
            openModal(legalModal);
        });
    }

    // Event Listeners - Cerrar modal de términos
    if (closeTermsBtn) {
        closeTermsBtn.addEventListener('click', function () {
            closeModal(termsModal, 'terms');
        });
    }

    if (declineTermsBtn) {
        declineTermsBtn.addEventListener('click', function () {
            if (termsCheckbox) {
                termsCheckbox.checked = false;
            }
            closeModal(termsModal);
        });
    }

    if (acceptTermsBtn) {
        acceptTermsBtn.addEventListener('click', function () {
            documentsRead.terms = true;
            if (termsCheckbox) {
                termsCheckbox.checked = true;
            }
            closeModal(termsModal, 'terms');
        });
    }

    // Event Listeners - Cerrar modal de privacidad
    if (closePrivacyBtn) {
        closePrivacyBtn.addEventListener('click', function () {
            closeModal(privacyModal, 'privacy');
        });
    }

    if (closePrivacyFooterBtn) {
        closePrivacyFooterBtn.addEventListener('click', function () {
            closeModal(privacyModal, 'privacy');
        });
    }

    // Event Listeners - Cerrar modal de cookies
    if (closeCookiesBtn) {
        closeCookiesBtn.addEventListener('click', function () {
            closeModal(cookiesModal, 'cookies');
        });
    }

    if (closeCookiesFooterBtn) {
        closeCookiesFooterBtn.addEventListener('click', function () {
            closeModal(cookiesModal, 'cookies');
        });
    }

    // Event Listeners - Cerrar modal de aviso legal
    if (closeLegalBtn) {
        closeLegalBtn.addEventListener('click', function () {
            closeModal(legalModal, 'legal');
        });
    }

    if (closeLegalFooterBtn) {
        closeLegalFooterBtn.addEventListener('click', function () {
            closeModal(legalModal, 'legal');
        });
    }

    // Cerrar al hacer clic fuera del modal
    [termsModal, privacyModal, cookiesModal, legalModal].forEach(modal => {
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    const modalId = modal.id.replace('Modal', '');
                    const documentType = {
                        'terms': 'terms',
                        'privacy': 'privacy',
                        'cookies': 'cookies',
                        'legal': 'legal'
                    }[modalId];
                    closeModal(modal, documentType);
                }
            });
        }
    });

    // Cerrar con tecla ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            if (termsModal && termsModal.classList.contains('active')) {
                closeModal(termsModal, 'terms');
            }
            if (privacyModal && privacyModal.classList.contains('active')) {
                closeModal(privacyModal, 'privacy');
            }
            if (cookiesModal && cookiesModal.classList.contains('active')) {
                closeModal(cookiesModal, 'cookies');
            }
            if (legalModal && legalModal.classList.contains('active')) {
                closeModal(legalModal, 'legal');
            }
        }
    });
});
