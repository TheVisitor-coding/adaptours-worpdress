<?php
/**
 * Ajoute en FR les avis Google qui manquent encore et renseigne l'avis mis en avant
 * des fiches destination qui n'en ont pas.
 *
 * Avis repris tels qu'écrits sur Google (note de 5 confirmée). Écartés : l'avis à 2 étoiles
 * et ceux sans texte. Un avis déjà présent (même nom de voyageur) n'est jamais modifié,
 * un avis mis en avant déjà choisi non plus. Rejouable sans effet.
 *
 * Usage (chemin absolu) : wp eval-file /…/tools/fill-avis.php
 *   ADAPTOURS_FILL_DRY_RUN=1  liste les changements sans rien écrire
 *
 * @package Adaptours
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fill_dry = (bool) getenv( 'ADAPTOURS_FILL_DRY_RUN' );

$fill_destination = function ( $slug ) {
	$posts = get_posts(
		array(
			'post_type'   => 'destination',
			'name'        => $slug,
			'post_status' => 'any',
			'numberposts' => 1,
			'lang'        => 'fr',
		)
	);
	return $posts ? $posts[0] : null;
};

$fill_find_avis = function ( $nom ) {
	$ids = get_posts(
		array(
			'post_type'   => 'avis',
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
			'lang'        => 'fr',
			'meta_key'    => 'nom_voyageur',
			'meta_value'  => $nom,
		)
	);
	return $ids ? (int) $ids[0] : 0;
};

$avis = array(
	array(
		'nom'         => 'Didier G.',
		'temoignage'  => 'Revenons d un séjour au Maroc, nous nous y sommes régalés. Sommes un couple PMR et voyageons avec notre fille de 6 ans. Professionnalisme et écoute définissent l\'Agence Adaptours. Ils prennent grand soin pour nous satisfaire. Merci à toute l\' équipe. Didier, Sophie et Lucile.',
		'mois'        => '20230501',
		'destination' => 'maroc',
	),
	array(
		'nom'         => 'Céline N.',
		'temoignage'  => 'Notre voyage à Tenerife a été très bien organisé, aucun soucis !',
		'mois'        => '20220201',
		'destination' => 'iles-canaries',
	),
	array(
		'nom'         => 'Anne W.',
		'temoignage'  => 'Voyage parfait pour notre petite handicapée 😀',
		'mois'        => '20220101',
		'destination' => '',
	),
	array(
		'nom'         => 'Hervé G.',
		'temoignage'  => 'çà fait plaisir de voir que les PMR soient pris en considération !',
		'mois'        => '20200501',
		'destination' => '',
	),
);

// Fiche destination => voyageur dont l'avis porte sur ce voyage.
$spotlights = array(
	'maroc'         => 'Zaza M.',
	'martinique'    => 'Mario',
	'dubai'         => 'Virginie M.',
	'iles-canaries' => 'Céline N.',
);

$summary = array();

foreach ( $avis as $item ) {
	if ( $fill_find_avis( $item['nom'] ) ) {
		continue;
	}
	$destination_id = 0;
	if ( '' !== $item['destination'] ) {
		$destination = $fill_destination( $item['destination'] );
		if ( ! $destination ) {
			WP_CLI::warning( "Destination introuvable : {$item['destination']}" );
			continue;
		}
		$destination_id = $destination->ID;
	}
	WP_CLI::log( "  avis {$item['nom']}" );
	$summary[] = "avis {$item['nom']}";
	if ( $fill_dry ) {
		continue;
	}
	$id = wp_insert_post(
		array(
			'post_type'   => 'avis',
			'post_status' => 'publish',
			'post_title'  => $item['nom'],
			// Daté du mois du voyage : l'accueil affiche les avis les plus récents en premier.
			'post_date'   => gmdate( 'Y-m-d 12:00:00', strtotime( $item['mois'] ) ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "Création impossible ({$item['nom']}) : " . $id->get_error_message() );
		continue;
	}
	if ( function_exists( 'pll_set_post_language' ) ) {
		pll_set_post_language( $id, 'fr' );
	}
	update_field( 'field_adaptours_avis_nom_voyageur', $item['nom'], $id );
	update_field( 'field_adaptours_avis_temoignage', $item['temoignage'], $id );
	update_field( 'field_adaptours_avis_mois_voyage', $item['mois'], $id );
	update_field( 'field_adaptours_avis_note', 5, $id );
	update_field( 'field_adaptours_avis_is_featured', 0, $id );
	if ( $destination_id ) {
		update_field( 'field_adaptours_avis_destination_liee', $destination_id, $id );
	}
}

foreach ( $spotlights as $slug => $nom ) {
	$destination = $fill_destination( $slug );
	$avis_id     = $fill_find_avis( $nom );
	if ( ! $destination || ( ! $avis_id && ! $fill_dry ) ) {
		WP_CLI::warning( "Mise en avant impossible : $slug / $nom" );
		continue;
	}
	$blocks  = parse_blocks( $destination->post_content );
	$touched = false;
	foreach ( $blocks as &$block ) {
		if ( 'adaptours/avis-spotlight' === $block['blockName'] && empty( $block['attrs']['avis_id'] ) && ! get_post_meta( $destination->ID, 'avis_mis_en_avant', true ) ) {
			$block['attrs']['avis_id'] = $avis_id;
			$touched                   = true;
		}
	}
	unset( $block );
	if ( ! $touched ) {
		continue;
	}
	WP_CLI::log( "  $slug : avis de $nom mis en avant" );
	$summary[] = "$slug <- $nom";
	if ( ! $fill_dry ) {
		wp_update_post(
			array(
				'ID'           => $destination->ID,
				'post_content' => wp_slash( serialize_blocks( $blocks ) ),
			)
		);
	}
}

WP_CLI::success( ( $fill_dry ? '[simulation] ' : '' ) . ( $summary ? implode( ' | ', $summary ) : 'rien à faire' ) );
