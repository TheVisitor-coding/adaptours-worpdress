<?php
/**
 * Retours cliente du 2026-12-23, idempotent.
 *
 *  1. République dominicaine : contenu du document « République Dominicaine pour site web »
 *     (accessibilité, incontournables, durée, vol, accroche, extrait, continent) et 12 photos
 *     ajoutées à la suite de la galerie ;
 *  2. La Réunion : image principale, si elle n'en a pas ;
 *  3. Gîte : piscine chauffée du 15 avril au 30 septembre.
 *
 * Les corrections de valeurs ne s'appliquent que si le champ porte encore l'ancienne valeur exacte.
 *
 * Usage (chemins absolus) :
 *   ADAPTOURS_MEDIA_DIR=$HOME/adaptours-media wp eval-file /…/tools/fill-retours-cliente-2026-12.php
 *   ADAPTOURS_FILL_DRY_RUN=1  liste les changements sans rien écrire
 *
 * @package Adaptours
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$fill_dry   = (bool) getenv( 'ADAPTOURS_FILL_DRY_RUN' );
$fill_media = rtrim( (string) getenv( 'ADAPTOURS_MEDIA_DIR' ), '/' );
$fill_log   = function ( $msg ) {
	WP_CLI::log( $msg );
};

$fill_attachment = require __DIR__ . '/lib/fill-attachment.php';

$rd_find = function ( $slug ) {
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

$rd_save = function ( $post_id, $content ) use ( $fill_dry ) {
	if ( $fill_dry ) {
		return;
	}
	$r = wp_update_post( wp_slash( array( 'ID' => $post_id, 'post_content' => $content ) ), true );
	if ( is_wp_error( $r ) ) {
		WP_CLI::error( "#$post_id : " . $r->get_error_message() );
	}
};

$rd_block = function ( $name, $attrs, $children = array() ) {
	$block = array(
		'blockName'    => $name,
		'attrs'        => $attrs,
		'innerBlocks'  => $children,
		'innerHTML'    => '',
		'innerContent' => array(),
	);
	if ( $children ) {
		$block['innerHTML']    = "\n";
		$block['innerContent'] = array( "\n" );
		foreach ( $children as $unused ) {
			$block['innerContent'][] = null;
			$block['innerContent'][] = "\n\n";
		}
		array_pop( $block['innerContent'] );
		$block['innerContent'][] = "\n";
	}
	return $block;
};

// 1. République dominicaine.
$rd = $rd_find( 'republique-dominicaine' );
if ( ! $rd ) {
	WP_CLI::error( 'Destination introuvable : republique-dominicaine' );
}
$fill_log( "== republique-dominicaine (#{$rd->ID})" );

$rd_meta_if_empty = array(
	'accroche_manuscrite' => 'les Caraïbes accessibles à tous',
);
foreach ( $rd_meta_if_empty as $key => $value ) {
	if ( '' === trim( (string) get_post_meta( $rd->ID, $key, true ) ) ) {
		$fill_log( "  champ $key" );
		if ( ! $fill_dry ) {
			update_post_meta( $rd->ID, $key, $value );
		}
	}
}

$rd_meta_fix = array(
	'duree'           => array( '10 jours', '7 à 14 jours' ),
	'nuits_sur_place' => array( '9', '' ),
	'temps_vol'       => array( '9h45', '9h' ),
);
foreach ( $rd_meta_fix as $key => $fix ) {
	if ( (string) get_post_meta( $rd->ID, $key, true ) === $fix[0] ) {
		$fill_log( "  correction $key : {$fix[0]} -> {$fix[1]}" );
		if ( ! $fill_dry ) {
			update_post_meta( $rd->ID, $key, $fix[1] );
		}
	}
}

if ( '' === trim( $rd->post_excerpt ) ) {
	$fill_log( '  extrait' );
	if ( ! $fill_dry ) {
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $rd->ID,
					'post_excerpt' => 'Les Caraïbes accessibles à tous : le quartier colonial de Saint-Domingue, les plages de Punta Cana et les baleines de Samaná.',
				)
			)
		);
	}
}

if ( ! wp_get_post_terms( $rd->ID, 'zone_geographique', array( 'fields' => 'ids' ) ) ) {
	$zone = get_terms(
		array(
			'taxonomy'   => 'zone_geographique',
			'name'       => 'Amériques',
			'hide_empty' => false,
			'lang'       => 'fr',
		)
	);
	if ( $zone && ! is_wp_error( $zone ) ) {
		$fill_log( '  continent : Amériques' );
		if ( ! $fill_dry ) {
			wp_set_object_terms( $rd->ID, array( (int) $zone[0]->term_id ), 'zone_geographique' );
		}
	} else {
		WP_CLI::warning( 'Terme « Amériques » introuvable' );
	}
}

$rd_photos = array(
	'saint-domingue-place-zone-coloniale.webp'      => 'Place ombragée du quartier colonial de Saint-Domingue',
	'saint-domingue-cathedrale.webp'                => 'Façade de la cathédrale de Saint-Domingue',
	'saint-domingue-alcazar-de-colon.webp'          => 'L’Alcázar de Colón, sur sa grande place pavée',
	'saint-domingue-rue-coloniale.webp'             => 'Rue colorée du quartier colonial, aux trottoirs larges et plats',
	'saint-domingue-vue-sur-la-mer.webp'            => 'Vue panoramique sur Saint-Domingue et la mer des Caraïbes',
	'vehicule-adapte-rampe.webp'                    => 'Véhicule adapté avec rampe d’accès déployée',
	'aeroport-assistance-fauteuil.webp'             => 'Agents d’assistance aux personnes à mobilité réduite à l’aéroport',
	'hotel-aloft-piscine-leve-personne.webp'        => 'Piscine sur le toit de l’hôtel Aloft, équipée d’un lève-personne',
	'grand-hotel-europa-facade.webp'                => 'Façade du Grand Hotel Europa dans le quartier colonial',
	'grand-hotel-europa-salle-de-bain-adaptee.webp' => 'Salle de bain adaptée du Grand Hotel Europa, avec barres d’appui',
	'crowne-plaza-salle-de-bain-adaptee.webp'       => 'Salle de bain adaptée du Crowne Plaza, avec siège de douche et barres d’appui',
	'hodelpa-ovando-patio.webp'                     => 'Patio de l’hôtel Hodelpa Nicolás de Ovando',
);

$rd_steps = array(
	array( 'Saint-Domingue', 'Première ville fondée par les Européens dans le Nouveau Monde. Son quartier colonial, classé au patrimoine mondial de l’UNESCO, se découvre au fil de ruelles colorées, de places ombragées et de façades centenaires. Les musées accessibles retracent le riche passé de l’île, et le téléphérique fait découvrir la capitale vue du ciel.' ),
	array( 'Punta Cana et Bayahibe', 'Des plages de sable blanc bordées de cocotiers face à une mer turquoise. Depuis la baie de Bayahibe, embarquez sur un petit bateau équipé d’une rampe d’accès pour une sortie en mer loin de la foule, avec snorkeling sur demande. À Higüey, découvrez la vie locale entre marché animé et cathédrale.' ),
	array( 'Samaná et la côte Nord', 'Une végétation luxuriante et des villages pleins de vie. De mi-janvier à fin mars, les baleines à bosse viennent dans la baie, à admirer depuis des points de vue accessibles. Plus au nord, Puerto Plata et sa promenade le long de la mer, sa fabrique de chocolat, puis Santiago, sa fabrique de cigares traditionnelle et son téléphérique.' ),
);

$rd_accessibility = array(
	'intro'              => 'Hôtels de charme dans le quartier colonial, resorts en bord de plage ou maisons coloniales d’exception : chaque hébergement a été visité et mesuré par notre équipe lors d’un repérage sur place.',
	'card_1_icon'        => 'confort',
	'card_1_title'       => 'Chambres adaptées',
	'card_1_description' => 'Douche à l’italienne et siège de douche, chambres communicantes pour voyager avec un aidant, lève-personne et lit médicalisé sur demande.',
	'card_2_icon'        => 'accompagnement',
	'card_2_title'       => 'Services à la personne',
	'card_2_description' => 'Auxiliaire de vie, infirmier ou kinésithérapeute selon vos besoins. Location de matériel médical : fauteuil manuel ou électrique, fauteuil de plage, chaise garde-robe, oxygène…',
	'card_3_icon'        => 'transport',
	'card_3_title'       => 'Transferts et excursions',
	'card_3_description' => 'Véhicules adaptés avec chauffeur, interlocuteurs francophones sur place et excursions choisies pour leur accessibilité.',
	'card_4_icon'        => 'accessibilite',
	'card_4_title'       => 'Plages et baignade',
	'card_4_description' => 'Cheminements en bois jusqu’à la plage, piscines en pente douce et fauteuils de baignade pour profiter de la mer.',
);

$rd_attr_fix = array(
	'adaptours/section-map'    => array( 'description', 'Temps de vol moyen 9h45', 'Temps de vol moyen 9h' ),
	'adaptours/practical-card' => array( 'description', 'Environ 9h45 de vol depuis Paris.', 'Environ 9 heures de vol direct depuis Paris.' ),
);

$blocks        = parse_blocks( $rd->post_content );
$has_itinerary = (bool) array_filter( $blocks, fn( $b ) => 'adaptours/itinerary' === $b['blockName'] );
$out           = array();

foreach ( $blocks as $block ) {
	if ( 'adaptours/section-accessibility' === $block['blockName'] && '' === trim( (string) ( $block['attrs']['intro'] ?? '' ) ) ) {
		$block['attrs'] = array_merge( $block['attrs'], $rd_accessibility );
		$fill_log( '  section-accessibility' );
	}

	if ( isset( $rd_attr_fix[ $block['blockName'] ] ) ) {
		list( $attr, $old, $new ) = $rd_attr_fix[ $block['blockName'] ];
		if ( ( $block['attrs'][ $attr ] ?? '' ) === $old ) {
			$block['attrs'][ $attr ] = $new;
			$fill_log( "  {$block['blockName']}.$attr : $new" );
		}
	}
	foreach ( $block['innerBlocks'] as &$child ) {
		if ( isset( $rd_attr_fix[ $child['blockName'] ] ) ) {
			list( $attr, $old, $new ) = $rd_attr_fix[ $child['blockName'] ];
			if ( ( $child['attrs'][ $attr ] ?? '' ) === $old ) {
				$child['attrs'][ $attr ] = $new;
				$fill_log( "  {$child['blockName']}.$attr : $new" );
			}
		}
	}
	unset( $child );

	if ( 'adaptours/destination-gallery' === $block['blockName'] ) {
		$gallery = (array) ( $block['attrs']['gallery'] ?? array() );
		$present = array_map( fn( $item ) => (int) $item['id'], $gallery );
		foreach ( $rd_photos as $file => $alt ) {
			$id = $fill_attachment( 'REPUBLIQUE-DOMINICAINE/' . $file, $rd->ID );
			if ( ! $id ) {
				continue;
			}
			if ( '' === (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
				update_post_meta( $id, '_wp_attachment_image_alt', $alt );
			}
			if ( ! in_array( $id, $present, true ) ) {
				$gallery[] = array( 'id' => $id, 'jour' => '' );
				$fill_log( "  galerie + #$id $file" );
			}
		}
		$block['attrs']['gallery'] = $gallery;
	}

	$out[] = $block;

	if ( 'adaptours/destination-gallery' === $block['blockName'] && ! $has_itinerary ) {
		$steps = array_map(
			fn( $s ) => $rd_block( 'adaptours/itinerary-step', array( 'title' => $s[0], 'description' => $s[1] ) ),
			$rd_steps
		);
		$out[] = $rd_block(
			'adaptours/itinerary',
			array(
				'eyebrow' => 'À ne pas manquer',
				'title'   => 'Nos incontournables',
			),
			$steps
		);
		$fill_log( '  itinerary : ' . count( $steps ) . ' étapes' );
	}
}

$content = serialize_blocks( $out );
if ( $content !== $rd->post_content ) {
	$rd_save( $rd->ID, $content );
}

// 2. La Réunion : image principale.
$reunion = $rd_find( 'la-reunion' );
if ( $reunion && ! get_post_thumbnail_id( $reunion->ID ) ) {
	$thumb = $fill_attachment( 'REUNION/DSCN3905-scaled.webp', $reunion->ID );
	if ( $thumb ) {
		$fill_log( "== la-reunion : image principale #$thumb" );
		if ( ! $fill_dry ) {
			set_post_thumbnail( $reunion->ID, $thumb );
			if ( '' === (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true ) ) {
				update_post_meta( $thumb, '_wp_attachment_image_alt', 'Promenade en fauteuil roulant sous les cocotiers, à La Réunion' );
			}
		}
	}
}

// 3. Gîte : piscine chauffée.
$gite = get_page_by_path( 'gites-adaptours' );
if ( $gite ) {
	$old = 'Piscine non chauffée (généralement accessible du 15 avril au 15 septembre).';
	if ( false !== strpos( $gite->post_content, $old ) ) {
		$fill_log( "== gîte (#{$gite->ID}) : piscine chauffée" );
		$rd_save( $gite->ID, str_replace( $old, 'Piscine chauffée du 15 avril au 30 septembre.', $gite->post_content ) );
	}
}

WP_CLI::success( $fill_dry ? 'Simulation terminée' : 'Terminé' );
