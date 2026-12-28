( function () {
	'use strict';

	var bouton = document.querySelector( '.haut-de-page' );

	if ( ! bouton ) {
		return;
	}

	var Motion = window.Motion;
	var moinsAnimation = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var douceur = [ 0.22, 1, 0.36, 1 ];
	var visible = false;
	var animation = null;
	var minuterieMasquage = 0;
	var bleuRoyal = lireCouleur( 'var(--royal-blue)' );

	function lireCouleur( valeur ) {
		var sonde = document.createElement( 'span' );
		sonde.style.color = valeur;
		document.body.appendChild( sonde );
		var couleur = window.getComputedStyle( sonde ).color;
		sonde.remove();
		return couleur;
	}

	function estTransparente( couleur ) {
		return ! couleur || 'transparent' === couleur || 'none' === couleur || /rgba\([^)]*,\s*0\)$/.test( couleur );
	}

	function couleurSousLeBouton() {
		var cadre = bouton.getBoundingClientRect();
		var elements = document.elementsFromPoint( cadre.left + cadre.width / 2, cadre.top + cadre.height / 2 );
		for ( var i = 0; i < elements.length; i++ ) {
			var element = elements[ i ];
			if ( element === bouton || bouton.contains( element ) || element.getBoundingClientRect().width < window.innerWidth * 0.5 ) {
				continue;
			}
			var style = window.getComputedStyle( element );
			if ( element instanceof SVGGeometryElement ) {
				if ( ! estTransparente( style.fill ) ) {
					return style.fill;
				}
				continue;
			}
			if ( ! estTransparente( style.backgroundColor ) ) {
				return style.backgroundColor;
			}
		}
		return '';
	}

	function adapterAuFond() {
		if ( bouton.hidden ) {
			return;
		}
		bouton.classList.toggle( 'haut-de-page--sur-royal', couleurSousLeBouton() === bleuRoyal );
	}

	function seuilAtteint() {
		return window.scrollY > window.innerHeight * 0.8;
	}

	function arreterAnimation() {
		window.clearTimeout( minuterieMasquage );
		if ( animation ) {
			animation.stop();
			animation = null;
		}
	}

	function afficher() {
		visible = true;
		arreterAnimation();
		bouton.hidden = false;
		adapterAuFond();
		if ( moinsAnimation.matches || ! Motion || ! Motion.animate ) {
			bouton.style.opacity = '';
			bouton.style.transform = '';
			return;
		}
		animation = Motion.animate(
			bouton,
			{ opacity: [ 0, 1 ], y: [ 16, 0 ] },
			{ duration: 0.25, ease: douceur }
		);
	}

	function masquer() {
		visible = false;
		arreterAnimation();
		if ( bouton.contains( document.activeElement ) ) {
			bouton.blur();
		}
		if ( moinsAnimation.matches || ! Motion || ! Motion.animate ) {
			bouton.hidden = true;
			return;
		}
		animation = Motion.animate(
			bouton,
			{ opacity: 0, y: 16 },
			{ duration: 0.2, ease: douceur }
		);
		minuterieMasquage = window.setTimeout( function () {
			if ( ! visible ) {
				bouton.hidden = true;
			}
		}, 200 );
	}

	function mettreAJour() {
		var doitEtreVisible = seuilAtteint();
		if ( doitEtreVisible && ! visible ) {
			afficher();
		} else if ( ! doitEtreVisible && visible ) {
			masquer();
		} else {
			adapterAuFond();
		}
	}

	bouton.addEventListener( 'click', function () {
		window.scrollTo( {
			top: 0,
			behavior: moinsAnimation.matches ? 'auto' : 'smooth',
		} );
		var premierLien = document.querySelector( '.entete__logo' );
		if ( premierLien ) {
			premierLien.focus( { preventScroll: true } );
		}
	} );

	window.addEventListener( 'scroll', mettreAJour, { passive: true } );
	window.addEventListener( 'resize', mettreAJour, { passive: true } );
	mettreAJour();
} )();
