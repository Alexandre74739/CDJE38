<?php
/**
 * @package CDJE38_Core
 */

defined( 'ABSPATH' ) || exit;

function cdje38_core_smtp_configure(): bool {
	return defined( 'CDJE38_SMTP_HOTE' ) && defined( 'CDJE38_SMTP_UTILISATEUR' ) && defined( 'CDJE38_SMTP_MOT_DE_PASSE' );
}

add_action(
	'phpmailer_init',
	function ( $phpmailer ) {
		if ( ! cdje38_core_smtp_configure() ) {
			return;
		}
		$port = defined( 'CDJE38_SMTP_PORT' ) ? (int) CDJE38_SMTP_PORT : 587;
		$phpmailer->isSMTP();
		$phpmailer->Host       = (string) CDJE38_SMTP_HOTE;
		$phpmailer->Port       = $port;
		$phpmailer->SMTPAuth   = true;
		$phpmailer->SMTPSecure = 465 === $port ? 'ssl' : 'tls';
		$phpmailer->Username   = (string) CDJE38_SMTP_UTILISATEUR;
		$phpmailer->Password   = (string) CDJE38_SMTP_MOT_DE_PASSE;
	}
);

add_filter(
	'wp_mail_from',
	function ( string $expediteur ): string {
		return cdje38_core_smtp_configure() ? (string) CDJE38_SMTP_UTILISATEUR : $expediteur;
	}
);

add_filter(
	'wp_mail_from_name',
	function (): string {
		return wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	}
);
