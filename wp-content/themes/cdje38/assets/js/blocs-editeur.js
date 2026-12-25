( function ( blocs, editeur, element ) {
	'use strict';

	var el = element.createElement;
	var logo = window.cdje38Blocs && window.cdje38Blocs.logo;

	blocs.registerBlockType( 'cdje38/logo-anime', {
		edit: function () {
			return el(
				'div',
				editeur.useBlockProps( { className: 'bandeau__logo-editeur' } ),
				logo ? el( 'img', { className: 'bandeau__logo', src: logo, alt: '' } ) : 'Choisissez le logo dans Personnaliser > Identité du site.'
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.element );
