import { getElement, store } from '@wordpress/interactivity';
import { quieta } from '@sauco/pagina';

const { state } = store( 'sauco/pagina' );

store( 'sauco/embudo', {
	callbacks: {
		// Cada evento medido cruza el embudo y se pierde entre las conversiones.
		soltarGota() {
			if ( ! state.total || quieta() ) {
				return;
			}
			getElement()
				.ref.querySelector( '.embudo__gota' )
				.animate(
					[
						{ transform: 'translate(0,0)', opacity: 1 },
						{ transform: 'translate(1030px,0)', opacity: 1, offset: 0.92 },
						{ transform: 'translate(1076px,-3px)', opacity: 0 },
					],
					{ duration: 1500, easing: 'cubic-bezier(.4,0,.3,1)' }
				);
		},
	},
} );
