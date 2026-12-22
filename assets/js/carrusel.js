/**
 * Carrusel de la portada (inc/carrusel.php): flechas, puntos y flechas del
 * teclado sobre una fila con desplazamiento horizontal. No gira solo.
 */
( function () {
	'use strict';

	var suave = ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	document.querySelectorAll( '.carrusel' ).forEach( function ( carrusel ) {
		var pista = carrusel.querySelector( '.wp-block-post-template' );
		var puntos = carrusel.querySelector( '.carrusel__puntos' );
		var flechas = carrusel.querySelectorAll( '.carrusel__flecha' );
		if ( ! pista || ! puntos || flechas.length !== 2 ) {
			return;
		}

		var notas = Array.prototype.slice.call( pista.children );
		if ( notas.length < 2 ) {
			return;
		}

		var actual = 0;
		var destino = null; // nota a la que va un clic, mientras dura la animación
		var temporizador = 0;

		// Las notas siguen siendo elementos de una lista: el lector de pantalla
		// ya anuncia "lista, 5 elementos" y "1 de 5" sin agregar roles.
		notas.forEach( function ( nota, i ) {
			var punto = document.createElement( 'button' );
			punto.type = 'button';
			punto.className = 'carrusel__punto';
			punto.setAttribute( 'aria-label', 'Ir a la nota ' + ( i + 1 ) );
			punto.addEventListener( 'click', function () {
				ir( i );
			} );
			puntos.appendChild( punto );
		} );

		// Marca la nota i como la actual en los puntos y las flechas.
		function pintar( i ) {
			actual = i;
			puntos.querySelectorAll( '.carrusel__punto' ).forEach( function ( punto, j ) {
				if ( j === i ) {
					punto.setAttribute( 'aria-current', 'true' );
				} else {
					punto.removeAttribute( 'aria-current' );
				}
			} );
			flechas[ 0 ].disabled = i === 0;
			flechas[ 1 ].disabled = i === notas.length - 1;
		}

		// Nota visible según el desplazamiento (al deslizar con el dedo).
		function leer() {
			pintar( Math.round( pista.scrollLeft / Math.max( 1, pista.clientWidth ) ) );
		}

		// Termina un movimiento hecho con flechas, puntos o teclado.
		function terminar() {
			destino = null;
			window.clearTimeout( temporizador );
			leer();
		}

		// Va a la nota i. El destino se marca de inmediato, así un segundo clic
		// durante la animación parte de la nota correcta.
		function ir( i ) {
			i = Math.max( 0, Math.min( notas.length - 1, i ) );
			destino = i;
			pintar( i );
			window.clearTimeout( temporizador );
			temporizador = window.setTimeout( terminar, 900 ); // por si el navegador no avisa "scrollend"
			pista.scrollTo( { left: notas[ i ].offsetLeft, behavior: suave ? 'smooth' : 'auto' } );
		}

		var pendiente = false;
		pista.addEventListener(
			'scroll',
			function () {
				if ( destino !== null || pendiente ) {
					return;
				}
				pendiente = true;
				window.requestAnimationFrame( function () {
					pendiente = false;
					leer();
				} );
			},
			{ passive: true }
		);
		pista.addEventListener( 'scrollend', function () {
			if ( destino !== null ) {
				terminar();
			}
		} );

		flechas.forEach( function ( flecha ) {
			flecha.addEventListener( 'click', function () {
				ir( actual + Number( flecha.getAttribute( 'data-dir' ) ) );
			} );
		} );

		carrusel.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'ArrowLeft' ) {
				e.preventDefault();
				ir( actual - 1 );
			} else if ( e.key === 'ArrowRight' ) {
				e.preventDefault();
				ir( actual + 1 );
			}
		} );

		carrusel.classList.add( 'carrusel--listo' );
		leer();
	} );
}() );
