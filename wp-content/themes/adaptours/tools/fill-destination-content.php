<?php
/**
 * Complète les fiches destination FR avec le contenu de tools/data/destination-content.php.
 *
 * Ne remplit que ce qui est vide : un champ, un attribut de bloc ou une liste d'enfants déjà saisis
 * par la cliente ne sont jamais réécrits. Rejouable sans effet.
 *
 * Usage (chemin absolu) :
 *   ADAPTOURS_MEDIA_DIR=/chemin/vers/WEBP wp eval-file /…/tools/fill-destination-content.php
 *   ADAPTOURS_FILL_DRY_RUN=1  liste les changements sans rien écrire
 *   ADAPTOURS_FILL_ONLY=a,b   limite aux slugs donnés
 *
 * @package Adaptours
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$fill_data    = require __DIR__ . '/data/destination-content.php';
$fill_dry     = (bool) getenv( 'ADAPTOURS_FILL_DRY_RUN' );
$fill_only    = array_filter( array_map( 'trim', explode( ',', (string) getenv( 'ADAPTOURS_FILL_ONLY' ) ) ) );
$fill_media   = rtrim( (string) getenv( 'ADAPTOURS_MEDIA_DIR' ), '/' );
$fill_log     = function ( $msg ) {
	WP_CLI::log( $msg );
};
$fill_is_empty = function ( $value ) {
	return is_array( $value ) ? empty( $value ) : '' === trim( (string) $value );
};

$fill_find = function ( $slug ) {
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

$fill_attachment = require __DIR__ . '/lib/fill-attachment.php';

// Un enfant compte comme rempli dès qu'il porte du texte : une carte du gabarit n'a qu'une icône et un titre.
$fill_child_is_filled = function ( $child ) use ( $fill_is_empty ) {
	foreach ( array( 'title', 'description' ) as $key ) {
		if ( ! $fill_is_empty( $child['attrs'][ $key ] ?? '' ) ) {
			return true;
		}
	}
	return false;
};
$fill_has_filled_child = function ( $block ) use ( $fill_child_is_filled ) {
	foreach ( $block['innerBlocks'] as $child ) {
		if ( $fill_child_is_filled( $child ) ) {
			return true;
		}
	}
	return false;
};

$fill_child = function ( $name, $attrs ) {
	return array(
		'blockName'    => $name,
		'attrs'        => $attrs,
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	);
};

// Un parent dynamique sérialise ses enfants via innerContent : un null par enfant.
$fill_set_children = function ( &$block, $children ) {
	$block['innerBlocks']  = $children;
	$block['innerHTML']    = "\n";
	$block['innerContent'] = array( "\n" );
	foreach ( $children as $i => $unused ) {
		$block['innerContent'][] = null;
		$block['innerContent'][] = "\n\n";
	}
	if ( $children ) {
		array_pop( $block['innerContent'] );
		$block['innerContent'][] = "\n";
	}
};

$fill_summary = array();

foreach ( $fill_data as $slug => $spec ) {
	if ( $fill_only && ! in_array( $slug, $fill_only, true ) ) {
		continue;
	}
	$post = $fill_find( $slug );
	if ( ! $post ) {
		WP_CLI::warning( "Destination introuvable : $slug" );
		continue;
	}
	$fill_log( "== $slug (#{$post->ID})" );
	$changes = 0;

	foreach ( (array) ( $spec['meta'] ?? array() ) as $key => $value ) {
		if ( $fill_is_empty( get_post_meta( $post->ID, $key, true ) ) ) {
			$fill_log( "  champ $key" );
			$changes++;
			if ( ! $fill_dry ) {
				update_post_meta( $post->ID, $key, $value );
			}
		}
	}
	foreach ( (array) ( $spec['meta_fix'] ?? array() ) as $key => $fix ) {
		if ( (string) get_post_meta( $post->ID, $key, true ) === $fix[0] ) {
			$fill_log( "  correction $key : {$fix[0]} -> {$fix[1]}" );
			$changes++;
			if ( ! $fill_dry ) {
				update_post_meta( $post->ID, $key, $fix[1] );
			}
		}
	}

	$blocks  = parse_blocks( $post->post_content );
	$touched = false;
	foreach ( $blocks as $index => &$block ) {
		$name = str_replace( 'adaptours/', '', (string) $block['blockName'] );
		if ( ! isset( $spec['blocks'][ $name ] ) ) {
			continue;
		}
		$wanted = $spec['blocks'][ $name ];

		if ( 'itinerary' === $name && false === $wanted ) {
			if ( ! $fill_has_filled_child( $block ) ) {
				$fill_log( '  bloc itinerary retiré (aucune étape)' );
				$block   = null;
				$touched = true;
				$changes++;
			}
			continue;
		}

		foreach ( $wanted as $attr => $value ) {
			if ( in_array( $attr, array( 'photos', 'steps', 'cards', 'suggestions' ), true ) ) {
				continue;
			}
			if ( $fill_is_empty( $block['attrs'][ $attr ] ?? '' ) ) {
				$block['attrs'][ $attr ] = $value;
				$fill_log( "  $name.$attr" );
				$touched = true;
				$changes++;
			}
		}

		if ( isset( $wanted['photos'] ) && $fill_is_empty( $block['attrs']['gallery'] ?? array() ) ) {
			$gallery = array();
			foreach ( $wanted['photos'] as $source ) {
				$id = $fill_attachment( $source, $post->ID );
				if ( $id ) {
					$gallery[] = array( 'id' => $id, 'jour' => '' );
				}
			}
			$fill_log( '  destination-gallery.gallery (' . count( $wanted['photos'] ) . ' photos)' );
			$changes++;
			if ( $gallery ) {
				$block['attrs']['gallery'] = $gallery;
				$touched                   = true;
			}
		}

		if ( isset( $wanted['suggestions'] ) && $fill_is_empty( $block['attrs']['suggestion_ids'] ?? array() ) ) {
			$ids = array();
			foreach ( $wanted['suggestions'] as $suggestion ) {
				$target = $fill_find( $suggestion );
				if ( $target ) {
					$ids[] = $target->ID;
				} else {
					WP_CLI::warning( "Suggestion introuvable : $suggestion" );
				}
			}
			$block['attrs']['suggestion_ids'] = $ids;
			$fill_log( '  destinations-suggestions.suggestion_ids (' . implode( ', ', $wanted['suggestions'] ) . ')' );
			$touched = true;
			$changes++;
		}

		if ( 'itinerary' === $name && $fill_has_filled_child( $block ) ) {
			$kept = array_values( array_filter( $block['innerBlocks'], $fill_child_is_filled ) );
			if ( count( $kept ) < count( $block['innerBlocks'] ) ) {
				$fill_set_children( $block, $kept );
				$fill_log( '  itinerary : étapes vides retirées' );
				$touched = true;
				$changes++;
			}
		} elseif ( isset( $wanted['steps'] ) ) {
			$children = array();
			foreach ( $wanted['steps'] as $step ) {
				$children[] = $fill_child( 'adaptours/itinerary-step', array( 'title' => $step[0], 'description' => $step[1] ) );
			}
			$fill_set_children( $block, $children );
			$fill_log( '  itinerary : ' . count( $children ) . ' étapes' );
			$touched = true;
			$changes++;
		}

		if ( isset( $wanted['cards'] ) && empty( $block['innerBlocks'] ) ) {
			$children = array();
			foreach ( $wanted['cards'] as $card ) {
				$children[] = $fill_child( 'adaptours/practical-card', array( 'icon' => $card[0], 'card_title' => $card[1], 'description' => $card[2] ) );
			}
			$fill_set_children( $block, $children );
			$fill_log( '  section-practical : ' . count( $children ) . ' cartes' );
			$touched = true;
			$changes++;
		} elseif ( isset( $wanted['cards'] ) ) {
			// Cartes du gabarit : chaque carte sans texte reçoit celui de même icône.
			$by_icon = array();
			foreach ( $wanted['cards'] as $card ) {
				$by_icon[ $card[0] ] = $card;
			}
			foreach ( $block['innerBlocks'] as &$child ) {
				$icon = (string) ( $child['attrs']['icon'] ?? '' );
				if ( isset( $by_icon[ $icon ] ) && $fill_is_empty( $child['attrs']['description'] ?? '' ) ) {
					$child['attrs']['description'] = $by_icon[ $icon ][2];
					if ( $fill_is_empty( $child['attrs']['card_title'] ?? '' ) ) {
						$child['attrs']['card_title'] = $by_icon[ $icon ][1];
					}
					$fill_log( "  section-practical : carte $icon" );
					$touched = true;
					$changes++;
				}
			}
			unset( $child );
		}
	}
	unset( $block );

	if ( $touched && ! $fill_dry ) {
		$content = serialize_blocks( array_values( array_filter( $blocks ) ) );
		wp_update_post(
			array(
				'ID'           => $post->ID,
				'post_content' => wp_slash( $content ),
			)
		);
	}
	$fill_summary[] = "$slug : $changes changement(s)";
}

WP_CLI::success( ( $fill_dry ? '[simulation] ' : '' ) . implode( ' | ', $fill_summary ) );
