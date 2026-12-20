( function () {
	'use strict';

	var Motion = window.Motion;
	var entete = document.querySelector( '.entete' );
	var navigation = document.querySelector( '.entete__nav' );
	var lienRefocalise = null;

	if ( entete && navigation ) {
		navigation.addEventListener( 'keydown', function ( evenement ) {
			var rubrique = evenement.target.closest( '.entete__menu > li' );
			if ( 'Escape' !== evenement.key || ! rubrique ) {
				return;
			}
			lienRefocalise = rubrique.querySelector( 'a' );
			lienRefocalise.focus();
			entete.classList.add( 'sous-menus-fermes' );
		} );
		navigation.addEventListener( 'focusin', function ( evenement ) {
			if ( evenement.target !== lienRefocalise ) {
				entete.classList.remove( 'sous-menus-fermes' );
				lienRefocalise = null;
			}
		} );
		navigation.addEventListener( 'pointerleave', function () {
			entete.classList.remove( 'sous-menus-fermes' );
		} );
	}

	var tiroir = document.getElementById( 'tiroir' );
	var bascule = document.querySelector( '.entete__bascule' );

	if ( ! tiroir || ! bascule || typeof tiroir.showModal !== 'function' ) {
		return;
	}

	var damier = tiroir.querySelector( '.tiroir__damier' );
	var panneau = tiroir.querySelector( '.tiroir__panneau' );
	var boutonFermer = tiroir.querySelector( '.tiroir__fermer' );
	var moinsAnimation = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var grandEcran = window.matchMedia( '(min-width: 1024px) and (hover: hover)' );
	var tailleCase = 72;
	var animationEnCours = false;

	function animationsPermises() {
		return Boolean( Motion && Motion.animate && Motion.stagger ) && ! moinsAnimation.matches;
	}

	function rubriques() {
		return tiroir.querySelectorAll( '.tiroir__haut, .tiroir__menu > li' );
	}

	function poserDamier() {
		var largeur = tiroir.clientWidth;
		var hauteur = tiroir.clientHeight;
		var colonnes = Math.max( 4, Math.round( largeur / tailleCase ) );
		var lignes = Math.max( 6, Math.round( hauteur / tailleCase ) );
		var cases = [];

		damier.textContent = '';
		damier.style.gridTemplateColumns = 'repeat(' + colonnes + ', 1fr)';
		damier.style.gridTemplateRows = 'repeat(' + lignes + ', 1fr)';

		for ( var ligne = 0; ligne < lignes; ligne++ ) {
			for ( var colonne = 0; colonne < colonnes; colonne++ ) {
				var caseDamier = document.createElement( 'span' );
				caseDamier.className = ( ligne + colonne ) % 2 ? 'tiroir__case tiroir__case--sombre' : 'tiroir__case';
				caseDamier.dataset.distance = String( ( colonnes - 1 - colonne ) + ligne );
				damier.appendChild( caseDamier );
				cases.push( caseDamier );
			}
		}

		return { cases: cases, distanceMax: colonnes + lignes - 2 };
	}

	var dureeCase = 0.12;
	var etalementCases = 0.16;

	function animerCases( grille, versPlein, suite ) {
		grille.cases.forEach( function ( caseDamier ) {
			var distance = Number( caseDamier.dataset.distance );
			var rang = versPlein ? distance : grille.distanceMax - distance;
			Motion.animate(
				caseDamier,
				{ scale: versPlein ? [ 0, 1 ] : [ 1, 0 ] },
				{ duration: dureeCase, delay: ( rang / Math.max( 1, grille.distanceMax ) ) * etalementCases, ease: [ 0.33, 1, 0.68, 1 ] }
			);
		} );
		window.setTimeout( suite, ( dureeCase + etalementCases ) * 1000 + 20 );
	}

	function afficherContenu() {
		var elements = rubriques();
		var dureeTotale = ( 0.02 * elements.length + 0.18 ) * 1000 + 60;

		Motion.animate(
			elements,
			{ opacity: [ 0, 1 ], y: [ 8, 0 ] },
			{ duration: 0.18, delay: Motion.stagger( 0.02 ), ease: [ 0.22, 1, 0.36, 1 ] }
		);
		window.setTimeout( function () {
			elements.forEach( function ( element ) {
				element.getAnimations().forEach( function ( animation ) {
					animation.finish();
				} );
				element.style.opacity = '';
				element.style.transform = '';
			} );
			animationEnCours = false;
		}, dureeTotale );
	}

	function deplierRubriqueCourante() {
		tiroir.querySelectorAll( '.tiroir__menu > .current-menu-ancestor > .tiroir__deplier, .tiroir__menu > .current-menu-parent > .tiroir__deplier' ).forEach( function ( bouton ) {
			var sousMenu = document.getElementById( bouton.getAttribute( 'aria-controls' ) );
			if ( sousMenu ) {
				bouton.setAttribute( 'aria-expanded', 'true' );
				sousMenu.hidden = false;
			}
		} );
	}

	function ouvrirTiroir() {
		deplierRubriqueCourante();
		var avecAnimation = animationsPermises();
		if ( avecAnimation ) {
			tiroir.classList.add( 'est-anime' );
			rubriques().forEach( function ( element ) {
				element.style.opacity = '0';
			} );
		}
		tiroir.showModal();
		panneau.scrollTo( 0, 0 );
		document.documentElement.classList.add( 'tiroir-ouvert' );
		bascule.setAttribute( 'aria-expanded', 'true' );

		if ( ! avecAnimation ) {
			return;
		}

		animationEnCours = true;
		var grille = poserDamier();

		animerCases( grille, true, function () {
			tiroir.classList.remove( 'est-anime' );
			Motion.animate( grille.cases, { opacity: [ 1, 0 ] }, { duration: 0.15, ease: 'easeOut' } );
			window.setTimeout( function () {
				damier.textContent = '';
			}, 220 );
			afficherContenu();
		} );
	}

	function terminerFermeture() {
		tiroir.close();
		tiroir.classList.remove( 'est-anime' );
		damier.textContent = '';
		animationEnCours = false;
		replierTout();
		rubriques().forEach( function ( element ) {
			element.style.opacity = '';
			element.style.transform = '';
		} );
	}

	function fermerTiroir() {
		if ( ! tiroir.open || animationEnCours ) {
			return;
		}

		if ( ! animationsPermises() ) {
			terminerFermeture();
			return;
		}

		animationEnCours = true;
		Motion.animate( rubriques(), { opacity: 0 }, { duration: 0.12 } );
		window.setTimeout( function () {
			var grille = poserDamier();
			grille.cases.forEach( function ( caseDamier ) {
				caseDamier.style.opacity = '0';
			} );
			Motion.animate( grille.cases, { opacity: [ 0, 1 ] }, { duration: 0.12 } );
			window.setTimeout( function () {
				tiroir.classList.add( 'est-anime' );
				animerCases( grille, false, terminerFermeture );
			}, 130 );
		}, 120 );
	}

	function replierTout() {
		tiroir.querySelectorAll( '.tiroir__deplier[aria-expanded="true"]' ).forEach( function ( bouton ) {
			bouton.setAttribute( 'aria-expanded', 'false' );
			document.getElementById( bouton.getAttribute( 'aria-controls' ) ).hidden = true;
		} );
	}

	function basculerSousMenu( bouton ) {
		var sousMenu = document.getElementById( bouton.getAttribute( 'aria-controls' ) );
		if ( ! sousMenu ) {
			return;
		}
		var ouvrir = bouton.getAttribute( 'aria-expanded' ) !== 'true';
		bouton.setAttribute( 'aria-expanded', ouvrir ? 'true' : 'false' );

		if ( ! animationsPermises() ) {
			sousMenu.hidden = ! ouvrir;
			return;
		}

		if ( ouvrir ) {
			sousMenu.hidden = false;
			var hauteur = sousMenu.scrollHeight;
			Motion.animate( sousMenu, { height: [ 0, hauteur + 'px' ] }, { duration: 0.22, ease: [ 0.22, 1, 0.36, 1 ] } );
			window.setTimeout( function () {
				sousMenu.style.height = '';
			}, 260 );
			Motion.animate(
				sousMenu.children,
				{ opacity: [ 0, 1 ], y: [ 10, 0 ] },
				{ duration: 0.2, delay: Motion.stagger( 0.05, { startDelay: 0.06 } ), ease: 'easeOut' }
			);
			return;
		}

		Motion.animate( sousMenu, { height: [ sousMenu.scrollHeight + 'px', 0 ] }, { duration: 0.18, ease: 'easeIn' } );
		window.setTimeout( function () {
			sousMenu.hidden = true;
			sousMenu.style.height = '';
		}, 200 );
	}

	bascule.addEventListener( 'click', ouvrirTiroir );
	boutonFermer.addEventListener( 'click', fermerTiroir );

	tiroir.querySelectorAll( '.tiroir__deplier' ).forEach( function ( bouton ) {
		bouton.addEventListener( 'click', function () {
			basculerSousMenu( bouton );
		} );
	} );

	tiroir.addEventListener( 'cancel', function ( evenement ) {
		evenement.preventDefault();
		fermerTiroir();
	} );

	tiroir.addEventListener( 'click', function ( evenement ) {
		if ( evenement.target === tiroir ) {
			fermerTiroir();
		}
	} );

	tiroir.addEventListener( 'close', function () {
		document.documentElement.classList.remove( 'tiroir-ouvert' );
		bascule.setAttribute( 'aria-expanded', 'false' );
	} );

	grandEcran.addEventListener( 'change', function ( evenement ) {
		if ( evenement.matches && tiroir.open ) {
			terminerFermeture();
		}
	} );
} )();
