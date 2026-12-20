/**
 * CDJE38 : comportements du thème.
 * JavaScript sans dépendance, chargé en defer.
 */
( function () {
	'use strict';

	// Ouverture du menu principal sur mobile.
	var bouton = document.querySelector( '.menu-bascule' );
	var menu = document.getElementById( 'menu-principal' );

	if ( bouton && menu ) {
		bouton.addEventListener( 'click', function () {
			var ouvert = menu.classList.toggle( 'est-ouvert' );
			bouton.setAttribute( 'aria-expanded', ouvert ? 'true' : 'false' );
		} );
	}
} )();
