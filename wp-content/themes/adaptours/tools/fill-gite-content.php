<?php
/**
 * Complète la page FR « Gîtes Adaptours » avec le contenu de l'ancien site
 * (tools/data/legacy/pages/gite-adaptours-location-vacances-pmr.md).
 *
 * Les blocs déjà saisis par la cliente sont conservés tels quels ; seuls l'image et les
 * boutons vides de l'en-tête sont complétés. Les sections ajoutées s'insèrent autour d'eux. Une méta
 * marque la page une fois complétée : rejouer le script ne fait rien.
 *
 * Usage (chemin absolu) :
 *   ADAPTOURS_MEDIA_DIR=/chemin/vers/WEBP wp eval-file /…/tools/fill-gite-content.php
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
$fill_marker     = '_adaptours_fill_gite';

$pages = get_posts(
	array(
		'post_type'   => 'page',
		'name'        => 'gites-adaptours',
		'post_status' => 'any',
		'numberposts' => 1,
		'lang'        => 'fr',
	)
);
if ( ! $pages ) {
	WP_CLI::error( 'Page « Gîtes Adaptours » introuvable.' );
}
$page = $pages[0];
if ( get_post_meta( $page->ID, $fill_marker, true ) ) {
	WP_CLI::success( "Page #{$page->ID} déjà complétée : rien à faire." );
	return;
}

$dir   = 'Gîte Adaptours/';
$photo = function ( $file ) use ( $fill_attachment, $dir, $page ) {
	return $fill_attachment( $dir . $file, $page->ID );
};

$block = function ( $name, $attrs, $inner = '' ) {
	$json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : '';
	if ( '' === $inner ) {
		return "<!-- wp:$name$json /-->";
	}
	return "<!-- wp:$name$json -->\n$inner\n<!-- /wp:$name -->";
};
$paragraph = function ( $html ) {
	return "<!-- wp:paragraph -->\n<p>$html</p>\n<!-- /wp:paragraph -->";
};
$list = function ( $items ) {
	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>$item</li>\n<!-- /wp:list-item -->";
	}
	return "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode( "\n", $li ) . "</ul>\n<!-- /wp:list -->";
};

$cards = array(
	array( '20210615_200126-1024x768.webp', 'Piscine accessible', 'En pente douce, avec un fauteuil Job à disposition.' ),
	array( 'Gite-adaptours-PMR-suite-e1700649225351-1024x768.webp', 'Matériel médical à disposition', 'Plusieurs lits médicalisés disponibles gratuitement sur demande.' ),
	array( 'salle-de-bain-PMR-1024x768.webp', '7 salles de bain accessibles', 'Douche à l’italienne, barres d’appui, sièges de douche.' ),
	array( 'Siege-de-douche.webp', 'Sièges de douche sur place', 'Tabourets, sièges de douche à grandes ou petites roues, ou encore inclinable.' ),
	array( 'Lève-personne ancien modèle.webp', 'Lève-personne', 'Disponible sur place.' ),
	array( 'IMG_9911.webp', 'Cuisine ouverte sur le séjour', 'Avec tout le matériel pour cuisiner.' ),
);
$card_blocks = array();
foreach ( $cards as $card ) {
	$card_blocks[] = $block(
		'adaptours/card-grid-card',
		array(
			'image_id'   => $photo( $card[0] ),
			'card_title' => $card[1],
			'text'       => $card[2],
		)
	);
}

$gallery = array();
foreach ( array(
	'IMG_9961.webp',
	'IMG_9903.webp',
	'IMG_9906.webp',
	'IMG_9951.webp',
	'IMG_9950.webp',
	'IMG_9931.webp',
	'IMG_9907.webp',
	'IMG_9902.webp',
	'exterieure propre mars 2026.webp',
) as $file ) {
	$id = $photo( $file );
	if ( $id ) {
		$gallery[] = array(
			'id'   => $id,
			'jour' => '',
		);
	}
}

$before_client = array(
	$block(
		'adaptours/kpi-bar',
		array(
			'kpi_1_value' => '10',
			'kpi_1_label' => 'chambres',
			'kpi_2_value' => '7',
			'kpi_2_label' => 'chambres accessibles en rez-de-chaussée',
			'kpi_3_value' => '14',
			'kpi_3_label' => 'personnes au maximum',
			'kpi_4_value' => '3★',
			'kpi_4_label' => 'meublé de tourisme',
		)
	),
	$block(
		'adaptours/rich-text',
		array(
			'eyebrow'      => 'Bon à savoir',
			'title_part_1' => 'Période',
			'title_part_2' => 'd’ouverture',
			'layout'       => 'side',
		),
		implode(
			"\n\n",
			array(
				$paragraph( 'Le gîte est désormais ouvert toute l’année.' ),
				$paragraph( 'Piscine chauffée du 15 avril au 30 septembre.' ),
			)
		)
	),
	$block(
		'adaptours/media-text',
		array(
			'title_part_1'   => 'Un gîte',
			'title_part_2'   => 'modulable',
			'body'           => '<p>Un grand gîte de 10 chambres, dont 7 accessibles en rez-de-chaussée qui ont chacune leur salle de bain adaptée PMR. Capacité maximale : 14 personnes.</p><p>Il peut également être loué en partie.</p>',
			'image_id'       => $photo( 'Capture d’écran 2025-11-12 101858.webp' ),
			'image_alt'      => 'Plan du gîte : chambres PMR, chambres à l’étage, cuisine, salle à manger, salon et piscine lagon',
			'media_position' => 'left',
			'image_format'   => 'paysage',
			'background'     => 'surface-alt',
		)
	),
	$block(
		'adaptours/rich-text',
		array(
			'title_part_1' => 'Une accessibilité',
			'title_part_2' => 'bien pensée',
			'layout'       => 'side',
		),
		implode(
			"\n\n",
			array(
				$paragraph( 'Nous faisons de notre mieux pour nous adapter à toutes les situations, et particulièrement pour les personnes à mobilité réduite :' ),
				$list(
					array(
						'Les salles de bain ont une douche à l’italienne, des barres d’appui et des sièges de douche',
						'<strong>Piscine lagon</strong> en pente douce, accessible avec un fauteuil Job',
						'Stationnement facile devant l’entrée pour plusieurs véhicules',
						'Possibilité de soins auxiliaire de vie ou infirmiers',
					)
				),
				$paragraph( 'Un grand choix de <strong>matériel médical</strong> est disponible sur place :' ),
				$list(
					array(
						'Jusqu’à 5 lits médicalisés (quatre lits de 90 cm et un de 110 cm de large)',
						'Matelas anti-escarres à mémoire de forme ou matelas à air',
						'Lève-personne',
						'Guidon de transfert',
						'Sièges de douche : tabourets, sièges d’aisance, fauteuils de douche avec petites ou grandes roues dont un inclinable (pas de lit de douche)',
					)
				),
			)
		)
	),
	$block(
		'adaptours/card-grid',
		array(
			'eyebrow'      => 'Sur place',
			'title_part_1' => 'Pensé pour',
			'title_part_2' => 'votre confort',
			'background'   => 'surface-alt',
		),
		implode( "\n\n", $card_blocks )
	),
);

$after_client = array(
	$block(
		'adaptours/section-map',
		array(
			'eyebrow'          => 'Visite virtuelle',
			'title'            => 'Faites le tour',
			'title_accent'     => 'du gîte',
			'description'      => 'Visite virtuelle d’une partie du gîte.',
			'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!4v1698934657059!6m8!1m7!1sCAoSLEFGMVFpcE80SWdhZGd4YjJiVzc5SFk0S2dmZ09EVVNqZXhYYnZDWkcwLUQ1!2m2!1d46.235711292227!2d0.90863806320218!3f344.49815103732715!4f-0.07598310068125613!5f0.7820865974627469',
		)
	),
	$block(
		'adaptours/destination-gallery',
		array(
			'title'        => 'Le gîte en images.',
			'title_accent' => 'en images.',
			'gallery'      => $gallery,
		)
	),
	$block(
		'adaptours/section-map',
		array(
			'eyebrow'          => 'Comment venir',
			'title'            => 'Venir à',
			'title_accent'     => 'Bussière-Poitevine',
			'description'      => implode(
				"\n",
				array(
					'Paris : 380 km · Lyon : 400 km',
					'Bordeaux : 215 km · Nantes : 240 km',
					'Poitiers : 60 km · Limoges : 60 km',
				)
			),
			'carte_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3253850.1707862117!2d0.348856081745913!3d46.42256169506508!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47fc2057a9829545%3A0x7aebcce54cc3786!2sBussi%C3%A8re-Poitevine%2C%2087320%20Val-d\'Oire-et-Gartempe!5e0!3m2!1sfr!2sfr!4v1619094442576!5m2!1sfr!2sfr',
		)
	),
	$block(
		'adaptours/media-text',
		array(
			'eyebrow'             => 'Réservation',
			'title_part_1'        => 'Réserver',
			'title_part_2'        => 'le gîte',
			'body'                => '<p>L’idéal pour visiter la région est de venir avec votre véhicule. Si vous souhaitez emprunter le train ou l’avion, consultez-nous : nous pouvons organiser vos transports depuis votre domicile, ainsi que vos transferts ou votre location de véhicule (possibilité de véhicule adapté en location).</p><p>Contactez-nous au 06 82 31 11 52 ou par e-mail à <a href="mailto:gite@adaptours.fr">gite@adaptours.fr</a>.</p>',
			'cta_primary_label'   => 'Demander un devis',
			'cta_primary_url'     => '/devis/',
			'cta_secondary_label' => 'Appeler le 06 82 31 11 52',
			'cta_secondary_url'   => 'tel:+33682311152',
			'image_id'            => $photo( 'Gite-adaptours-PMR-91b-1024x1024.webp' ),
			'media_position'      => 'right',
			'background'          => 'surface-alt',
		)
	),
);

$header_fill = array(
	'image_id'            => $photo( 'extérieure propre piscine mars 2026.webp' ),
	'image_alt'           => 'Le gîte Adaptours et sa piscine lagon',
	'cta_primary_label'   => 'Demander un devis',
	'cta_primary_url'     => '/devis/',
	'cta_secondary_label' => 'Appeler le 06 82 31 11 52',
	'cta_secondary_url'   => 'tel:+33682311152',
);

$header = array();
$client = array();
foreach ( parse_blocks( $page->post_content ) as $existing ) {
	if ( null === $existing['blockName'] || ( 'core/paragraph' === $existing['blockName'] && '' === trim( wp_strip_all_tags( $existing['innerHTML'] ) ) ) ) {
		continue;
	}
	if ( 'adaptours/page-header' === $existing['blockName'] && ! $header ) {
		foreach ( $header_fill as $key => $value ) {
			if ( empty( $existing['attrs'][ $key ] ) ) {
				$existing['attrs'][ $key ] = $value;
			}
		}
		$header = array( $existing );
		continue;
	}
	$client[] = $existing;
}

$blocks = array_merge(
	$header,
	parse_blocks( implode( "\n\n", $before_client ) ),
	$client,
	parse_blocks( implode( "\n\n", $after_client ) )
);
$blocks = array_values(
	array_filter(
		$blocks,
		function ( $b ) {
			return null !== $b['blockName'];
		}
	)
);

$fill_log( "== Gîtes Adaptours (#{$page->ID}) : " . count( $client ) . ' bloc(s) de la cliente conservé(s), ' . ( count( $blocks ) - count( $client ) - count( $header ) ) . ' ajouté(s)' );
foreach ( $blocks as $b ) {
	$fill_log( '  ' . $b['blockName'] );
}

if ( $fill_dry ) {
	WP_CLI::success( '[simulation] rien n’a été écrit.' );
	return;
}

wp_update_post(
	array(
		'ID'           => $page->ID,
		'post_content' => wp_slash( serialize_blocks( $blocks ) ),
	)
);
update_post_meta( $page->ID, $fill_marker, gmdate( 'Y-m-d' ) );
WP_CLI::success( "Page #{$page->ID} complétée." );
