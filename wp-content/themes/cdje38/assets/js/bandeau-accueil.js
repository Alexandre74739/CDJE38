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
		bandeau.querySelectorAll( '.bandeau__texte > *' ),
		{ opacity: [ 0, 1 ], x: [ -64, 0 ] },
		{ duration: 0.7, ease: douceur, delay: Motion.stagger( 0.1, { startDelay: 0.1 } ) }
	);

	Array.from( bandeau.querySelectorAll( '.bandeau__rangee' ) ).reverse().forEach( function ( rangee, index ) {
		Motion.animate( rangee, { opacity: [ 0, 1 ] }, { duration: 0.01, delay: index * 0.035 } );
	} );

	var logo = bandeau.querySelector( '.bandeau__logo' );
	var lettres = logo ? Array.from( logo.querySelectorAll( 'path' ) ) : [];
	var reglages = [
		{ tours: 1.25, duree: 1.42, sens: 1 },
		{ tours: 0.85, duree: 1.1, sens: -1 },
		{ tours: 1.6, duree: 1.6, sens: 1 },
		{ tours: 1.05, duree: 1.25, sens: -1 }
	];

	if ( lettres.length ) {
		var cadre = logo.viewBox.baseVal;
		var centreX = cadre.x + cadre.width / 2;
		var centreY = cadre.y + cadre.height / 2;

		lettres.forEach( function ( lettre, index ) {
			var boite = lettre.getBBox();
			var lettreX = boite.x + boite.width / 2;
			var lettreY = boite.y + boite.height / 2;
			var ecartX = centreX - lettreX;
			var ecartY = centreY - lettreY;
			var reglage = reglages[ index % reglages.length ];
			var angleTotal = reglage.sens * reglage.tours * 2 * Math.PI;

			var placer = function ( temps ) {
				var avancee = 1 - Math.pow( 1 - temps, 3 );
				var reste = 1 - avancee;
				var angle = angleTotal * avancee;
				var decalageX = ( ecartX * Math.cos( angle ) - ecartY * Math.sin( angle ) ) * reste;
				var decalageY = ( ecartX * Math.sin( angle ) + ecartY * Math.cos( angle ) ) * reste;
				var rotation = reglage.sens * reglage.tours * -360 * reste;
				var echelle = 0.15 + 0.85 * avancee;

				lettre.style.opacity = Math.min( 1, temps / 0.12 );
				lettre.setAttribute(
					'transform',
					'translate(' + ( lettreX + decalageX ) + ' ' + ( lettreY + decalageY ) + ') rotate(' + rotation + ') scale(' + echelle + ') translate(' + -lettreX + ' ' + -lettreY + ')'
				);
			};

			placer( 0 );

			Motion.animate( 0, 1, {
				duration: reglage.duree,
				ease: 'linear',
				delay: 0.2 + index * 0.05,
				onUpdate: placer,
				onComplete: function () {
					lettre.removeAttribute( 'transform' );
					lettre.style.opacity = '';
				}
			} );
		} );
	}

	var comite = document.querySelector( '.comite' );

	if ( comite && Motion.inView ) {
		comite.classList.add( 'est-en-attente' );

		Motion.inView( comite, function () {
			Motion.animate(
				comite.querySelectorAll( '.comite__texte > *' ),
				{ opacity: [ 0, 1 ], x: [ -48, 0 ] },
				{ duration: 0.7, ease: douceur, delay: Motion.stagger( 0.08 ) }
			);
			Motion.animate(
				comite.querySelectorAll( '.comite__photo--principale' ),
				{ opacity: [ 0, 1 ], y: [ 48, 0 ] },
				{ duration: 0.9, ease: douceur, delay: 0.15 }
			);
			Motion.animate(
				comite.querySelectorAll( '.comite__photo--secondaire' ),
				{ opacity: [ 0, 1 ], x: [ 64, 0 ], rotate: [ 4, 0 ] },
				{ duration: 0.9, ease: douceur, delay: 0.45 }
			);
		}, { amount: 0.25 } );
	}
} )();
