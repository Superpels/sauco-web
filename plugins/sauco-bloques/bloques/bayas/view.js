import { getElement, store } from '@wordpress/interactivity';

store( 'sauco/bayas', {
	callbacks: {
		// La física se descarga cuando el contacto está a punto de verse.
		esperar() {
			const { ref } = getElement();
			const observador = new window.IntersectionObserver(
				async ( entradas ) => {
					if ( ! entradas.at( -1 ).isIntersecting ) {
						return;
					}
					observador.disconnect();
					const { animarBayas } = await import( '@sauco/bayas' );
					animarBayas( ref );
				},
				{ rootMargin: '50%' }
			);
			observador.observe( ref );
			return () => observador.disconnect();
		},
	},
} );
