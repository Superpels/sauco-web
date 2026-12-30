/**
 * Enseña la cabecera al subir y la retira al bajar. Su aspecto está en estructura.css.
 */
const TEMBLOR = 8; // Píxeles que no cuentan como cambio de dirección.

const cabecera = document.querySelector( '.wp-site-blocks > header' );
const menu = document.getElementById( 'menu' );
let anterior = window.scrollY;

function revisar() {
	const y = window.scrollY;
	const { estado } = cabecera.dataset;

	if ( y <= 0 ) {
		delete cabecera.dataset.estado;
	} else if ( Math.abs( y - anterior ) < TEMBLOR ) {
		return;
	} else if ( estado || ( y < anterior && y > cabecera.offsetHeight ) ) {
		// Sin estado, al bajar se va sola con la página.
		cabecera.dataset.estado = y < anterior ? 'visible' : 'oculta';
	}
	anterior = y;
	menu?.hidePopover();
}

if ( cabecera ) {
	window.addEventListener( 'scroll', revisar, { passive: true } );
}
