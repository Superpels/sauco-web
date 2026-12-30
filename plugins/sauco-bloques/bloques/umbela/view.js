import { getElement, store } from '@wordpress/interactivity';

const cargada = new Promise( ( seguir ) => {
	if ( document.readyState === 'complete' ) {
		seguir();
	} else {
		window.addEventListener( 'load', seguir, { once: true } );
	}
} );

store( 'sauco/umbela', {
	callbacks: {
		// La planta ya está dibujada: la física espera a que la página termine de cargar.
		despertar() {
			const { ref } = getElement();
			cargada
				.then( () => import( '@sauco/umbela' ) )
				.then( ( { animarUmbela } ) => animarUmbela( ref ) );
		},
	},
} );
