import { store } from '@wordpress/interactivity';
import { registrar } from '@sauco/pagina';

const raiz = document.documentElement;

const modoActual = () =>
	raiz.dataset.tema ??
	( window.matchMedia( '(prefers-color-scheme: dark)' ).matches
		? 'oscuro'
		: 'claro' );

store( 'sauco/tema', {
	actions: {
		cambiar() {
			const modo = modoActual() === 'oscuro' ? 'claro' : 'oscuro';
			raiz.dataset.tema = modo;
			registrar( 'cambio_modo', modo );
			try {
				window.localStorage.setItem( 'sauco-tema', modo );
			} catch {
				// Sin almacenamiento (navegación privada), el cambio dura lo que dure la página.
			}
		},
	},
} );
