( function () {
	'use strict';

	var bandeau = document.querySelector( '.bandeau' );
	var Motion = window.Motion;

	if ( ! bandeau ) {
		return;
	}

	bandeau.classList.add( 'est-joue' );

	if ( ! Motion || ! Motion.animate || ! Motion.stagger || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var douceur = [ 0.22, 1, 0.36, 1 ];

	Motion.animate(
		bandeau.querySelectorAll( '.bandeau__titre, [data-entree="texte"]' ),
		{ opacity: [ 0, 1 ], x: [ -64, 0 ] },
		{ duration: 0.7, ease: douceur, delay: Motion.stagger( 0.1, { startDelay: 0.1 } ) }
	);

	Array.from( bandeau.querySelectorAll( '.bandeau__rangee' ) ).reverse().forEach( function ( rangee, index ) {
		Motion.animate( rangee, { opacity: [ 0, 1 ] }, { duration: 0.01, delay: index * 0.035 } );
	} );

	var logo = bandeau.querySelector( '.bandeau__logo' );
	var lettres = logo ? Array.from( logo.querySelectorAll( 'path' ) ) : [];
	var reglages = [
		{ tours: 1.25, duree: 1.1, sens: 1 },
		{ tours: 0.85, duree: 0.85, sens: -1 },
		{ tours: 1.6, duree: 1.25, sens: 1 },
		{ tours: 1.05, duree: 0.95, sens: -1 }
	];
	var etapes = 32;

	if ( lettres.length ) {
		var cadre = logo.viewBox.baseVal;
		var centreX = cadre.x + cadre.width / 2;
		var centreY = cadre.y + cadre.height / 2;

		lettres.forEach( function ( lettre, index ) {
			var boite = lettre.getBBox();
			var ecartX = centreX - ( boite.x + boite.width / 2 );
			var ecartY = centreY - ( boite.y + boite.height / 2 );
			var reglage = reglages[ index % reglages.length ];
			var angleTotal = reglage.sens * reglage.tours * 2 * Math.PI;
			var images = { x: [], y: [], rotate: [], scale: [], opacity: [] };

			for ( var etape = 0; etape <= etapes; etape++ ) {
				var temps = etape / etapes;
				var avancee = 1 - Math.pow( 1 - temps, 3 );
				var reste = 1 - avancee;
				var angle = angleTotal * avancee;
				images.x.push( ( ecartX * Math.cos( angle ) - ecartY * Math.sin( angle ) ) * reste );
				images.y.push( ( ecartX * Math.sin( angle ) + ecartY * Math.cos( angle ) ) * reste );
				images.rotate.push( reglage.sens * reglage.tours * -360 * reste );
				images.scale.push( 0.15 + 0.85 * avancee );
				images.opacity.push( Math.min( 1, temps / 0.45 ) );
			}

			lettre.style.opacity = 0;
			Motion.animate( lettre, images, { duration: reglage.duree, ease: 'linear', delay: 0.2 + index * 0.05 } );
		} );
	}
} )();
