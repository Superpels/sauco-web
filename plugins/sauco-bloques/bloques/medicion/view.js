import { store } from '@wordpress/interactivity';
import { registrar } from '@sauco/pagina';

store( 'sauco/medicion', {
	callbacks: {
		// Una visita, y cada sección la primera vez que cruza el centro de la pantalla.
		observar() {
			registrar( 'page_view', window.location.pathname );

			const observador = new window.IntersectionObserver(
				( entradas ) =>
					entradas
						.filter( ( { isIntersecting } ) => isIntersecting )
						.forEach( ( { target } ) => {
							observador.unobserve( target );
							registrar( 'view_section', target.id );
						} ),
				{ rootMargin: '-40% 0px' }
			);
			document
				.querySelectorAll( 'section[id]' )
				.forEach( ( seccion ) => observador.observe( seccion ) );
			return () => observador.disconnect();
		},
	},
} );
