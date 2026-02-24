/**
 * Archivo principal de JavaScript de la aplicación
 * Inicializa Bootstrap y funcionalidades interactivas del frontend
 */

import './bootstrap';
import * as bootstrap from 'bootstrap';

/**
 * Manejo de dropdowns del navbar con hover
 * Permite abrir menús desplegables al pasar el cursor (desktop)
 * y mantiene funcionalidad de click en móviles
 */
const initNavbarDropdownHover = () => {
	const dropdownItems = document.querySelectorAll('.site-navbar__item');
	
	dropdownItems.forEach(item => {
		const dropdownLink = item.querySelector('.site-navbar__link');
		const dropdownMenu = item.querySelector('.site-navbar__dropdown');
		
		if (dropdownLink && dropdownMenu) {
			let hoverTimeout;
			
			// Prevenir navegación cuando el link tiene submenú
			dropdownLink.addEventListener('click', (e) => {
				e.preventDefault();
				e.stopPropagation();
			});
			
			// Función para mostrar el dropdown
			const showDropdown = () => {
				clearTimeout(hoverTimeout);
				dropdownMenu.classList.add('show');
				dropdownLink.setAttribute('aria-expanded', 'true');
			};
			
			// Función para ocultar el dropdown con delay
			const hideDropdown = () => {
				hoverTimeout = setTimeout(() => {
					dropdownMenu.classList.remove('show');
					dropdownLink.setAttribute('aria-expanded', 'false');
				}, 100);
			};
			
			// Mostrar al pasar el cursor por el item completo
			item.addEventListener('mouseenter', showDropdown);
			
			// Ocultar al salir del item completo
			item.addEventListener('mouseleave', hideDropdown);
			
			// Mantener visible si el cursor está sobre el menú
			dropdownMenu.addEventListener('mouseenter', showDropdown);
			dropdownMenu.addEventListener('mouseleave', hideDropdown);
		}
	});
};

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
	initNavbarDropdownHover();
});

const enableNavAnimations = () => {
	const navItems = Array.from(document.querySelectorAll('.home-nav__item'));

	if (!navItems.length) {
		return;
	}

	const mobileQuery = window.matchMedia('(max-width: 768px)');
	const isMobile = () => mobileQuery.matches;
	const closeAll = () => navItems.forEach((item) => item.classList.remove('is-open'));
	const clearSelected = () => navItems.forEach((item) => item.classList.remove('is-selected'));
	const setSelected = (target) => {
		clearSelected();
		if (target) {
			target.classList.add('is-selected');
		}
	};

	navItems.forEach((item) => {
		const trigger = item.querySelector('.home-nav__trigger');
		if (!trigger) {
			return;
		}

		const open = () => item.classList.add('is-open');
		const close = () => item.classList.remove('is-open');

		trigger.addEventListener('click', (event) => {
			if (!isMobile()) {
				return;
			}
			event.preventDefault();
			const wasOpen = item.classList.contains('is-open');
			closeAll();
			if (!wasOpen) {
				open();
				setSelected(item);
			}
		});

		item.addEventListener('mouseenter', () => {
			if (isMobile()) {
				return;
			}
			open();
		});

		item.addEventListener('mouseleave', () => {
			if (isMobile()) {
				return;
			}
			close();
		});

		item.addEventListener('focusin', () => {
			if (isMobile()) {
				return;
			}
			open();
		});

		item.addEventListener('focusout', () => {
			if (isMobile()) {
				return;
			}
			close();
		});
	});

	const navLinks = document.querySelectorAll('.home-nav__link');
	navLinks.forEach((link) => {
		link.addEventListener('click', () => {
			const parentItem = link.closest('.home-nav__item');
			setSelected(parentItem);
			if (isMobile()) {
				closeAll();
			}
		});
	});

	document.addEventListener('keyup', (event) => {
		if (event.key === 'Escape') {
			closeAll();
		}
	});

	window.addEventListener('resize', () => {
		if (!isMobile()) {
			closeAll();
		}
	});

	document.addEventListener('click', (event) => {
		if (!isMobile()) {
			return;
		}
		if (event.target.closest('.home-nav__item')) {
			return;
		}
		closeAll();
	});
};

document.addEventListener('DOMContentLoaded', enableNavAnimations);

/**
 * =================================================================
 * MANEJO DE ESTADOS ACTIVOS EN BOTONES DE AUTENTICACIÓN
 * =================================================================
 * Sistema para mantener el estado activo SOLO en los botones de
 * "Iniciar sesión" y "Crear cuenta" según la vista actual.
 * Los encabezados del menú NO mantienen estado activo.
 */
const initNavbarActiveStates = () => {
    // El estado activo de los botones de autenticación se maneja automáticamente
    // mediante las clases 'active' agregadas por Blade en el backend según request()->is()
    // No se requiere JavaScript para los botones de autenticación
    
    // Solo prevenir comportamiento por defecto en links '#'
    const allLinks = document.querySelectorAll('.site-navbar__link, .site-navbar__dropdown-item');
    allLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            const href = this.getAttribute('href');
            if (!href || href === '#') {
                event.preventDefault();
            }
        });
    });
};

// Inicializar estados activos del navbar cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initNavbarActiveStates);
} else {
    initNavbarActiveStates();
}

export { bootstrap };