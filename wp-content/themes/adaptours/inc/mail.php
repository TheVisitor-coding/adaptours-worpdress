<?php
/**
 * Envoi des e-mails du site par SMTP authentifié.
 *
 * Sans SMTP, les mails partent du serveur web sous l'adresse du domaine, ce que SPF et DKIM
 * ne couvrent pas : les demandes de devis finissent en spam ou sont refusées. Les accès sont
 * des constantes de wp-config.php (jamais en base ni dans git) ; sans ADAPTOURS_SMTP_HOST,
 * WordPress garde son envoi natif.
 *
 * @package Adaptours
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return bool
 */
function adaptours_smtp_enabled() {
	return defined( 'ADAPTOURS_SMTP_HOST' ) && defined( 'ADAPTOURS_SMTP_USER' ) && defined( 'ADAPTOURS_SMTP_PASSWORD' );
}

/**
 * @param PHPMailer\PHPMailer\PHPMailer $phpmailer Instance utilisée par wp_mail().
 */
function adaptours_smtp_configure( $phpmailer ) {
	if ( ! adaptours_smtp_enabled() ) {
		return;
	}

	$port = defined( 'ADAPTOURS_SMTP_PORT' ) ? (int) ADAPTOURS_SMTP_PORT : 465;

	$phpmailer->isSMTP();
	$phpmailer->Host       = ADAPTOURS_SMTP_HOST;
	$phpmailer->Port       = $port;
	$phpmailer->SMTPSecure = 465 === $port ? 'ssl' : 'tls';
	$phpmailer->SMTPAuth   = true;
	$phpmailer->Username   = ADAPTOURS_SMTP_USER;
	$phpmailer->Password   = ADAPTOURS_SMTP_PASSWORD;

	// Le serveur n'accepte d'expédier que pour le compte authentifié : un autre From serait
	// refusé ou rendrait l'alignement DMARC impossible. Le nom affiché et le Reply-To sont conservés.
	$phpmailer->From   = ADAPTOURS_SMTP_USER;
	$phpmailer->Sender = ADAPTOURS_SMTP_USER;
}
add_action( 'phpmailer_init', 'adaptours_smtp_configure' );

/**
 * Trace les échecs d'envoi : sans cela un mail perdu ne laisse aucune trace côté site.
 *
 * @param WP_Error $error Erreur transmise par wp_mail().
 */
function adaptours_log_mail_failure( $error ) {
	$data = $error->get_error_data();
	$to   = is_array( $data ) && isset( $data['to'] ) ? implode( ', ', (array) $data['to'] ) : '';
	error_log( sprintf( '[adaptours] Échec wp_mail vers %s : %s', $to, $error->get_error_message() ) );
}
add_action( 'wp_mail_failed', 'adaptours_log_mail_failure' );
