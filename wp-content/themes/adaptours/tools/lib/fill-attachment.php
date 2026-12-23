<?php
/**
 * Import idempotent d'une photo (chemin relatif à ADAPTOURS_MEDIA_DIR ou URL), partagé par les outils fill-*.
 *
 * Attend dans la portée appelante : $fill_media, $fill_dry, $fill_log.
 *
 * @package Adaptours
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Pièce jointe idempotente : la source (chemin relatif ou URL) est mémorisée en méta.
return function ( $source, $parent_id ) use ( $fill_media, $fill_dry, $fill_log ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_adaptours_media_source',
			'meta_value'  => $source,
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}
	if ( $fill_dry ) {
		$fill_log( "    + média à importer : $source" );
		return 0;
	}

	if ( preg_match( '#^https?://#', $source ) ) {
		$tmp = download_url( $source );
		if ( is_wp_error( $tmp ) ) {
			WP_CLI::warning( "Téléchargement impossible ($source) : " . $tmp->get_error_message() );
			return 0;
		}
	} else {
		$path = $fill_media . '/' . $source;
		if ( ! is_readable( $path ) && class_exists( 'Normalizer' ) ) {
			// Les noms accentués venus de macOS sont en NFD, ceux du fichier de données en NFC.
			$wanted = Normalizer::normalize( basename( $source ), Normalizer::FORM_C );
			foreach ( (array) glob( dirname( $path ) . '/*' ) as $candidate ) {
				if ( Normalizer::normalize( basename( $candidate ), Normalizer::FORM_C ) === $wanted ) {
					$path = $candidate;
					break;
				}
			}
		}
		if ( '' === $fill_media || ! is_readable( $path ) ) {
			WP_CLI::warning( "Fichier introuvable : $path (ADAPTOURS_MEDIA_DIR ?)" );
			return 0;
		}
		$tmp = wp_tempnam( basename( $path ) );
		copy( $path, $tmp );
	}

	$id = media_handle_sideload(
		array(
			'name'     => sanitize_file_name( basename( wp_parse_url( $source, PHP_URL_PATH ) ?: $source ) ),
			'tmp_name' => $tmp,
		),
		$parent_id
	);
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		WP_CLI::warning( "Import impossible ($source) : " . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_adaptours_media_source', $source );
	if ( function_exists( 'pll_set_post_language' ) ) {
		pll_set_post_language( $id, 'fr' );
	}
	$fill_log( "    + média importé #$id : $source" );
	return (int) $id;
};

