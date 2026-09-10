<?php
/**
 * Prépare les fiches destination : squelette de blocs manquant, puis reprise dans les blocs
 * des données de section restées sur la fiche.
 *
 * À exécuter via WP-CLI (chemin ABSOLU obligatoire — wp eval-file résout relativement au CWD) :
 *   wp eval-file "$HOME/preprod/wp-content/themes/adaptours/tools/backfill-destination-blocks.php"
 *
 * Passe 1 — squelette. Le gabarit des 7 sections est bien poussé à l'éditeur pour toute
 * destination (adaptours_block_editor_settings), mais le cœur ne l'applique qu'aux posts en
 * `auto-draft` (setupEditor : `const isNewPost = post.status === "auto-draft"`). Les fiches
 * créées par tools/import-destinations.php sont publiées d'emblée : elles ouvrent sur un
 * éditeur vide et n'obtiennent jamais leurs sections.
 *
 * Passe 2 — reprise des données. Les données qui n'alimentent qu'une seule section vivent
 * désormais dans le bloc concerné, plus dans la fiche. Cette passe recopie les valeurs déjà
 * saisies vers les attributs du bloc, le temps que les anciens champs soient retirés.
 *
 * Idempotent : la passe 1 n'écrit que sur un post_content vide, la passe 2 ne remplit qu'un
 * attribut absent. Ni le statut, ni le titre, ni les métas ne sont touchés.
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}

if ( ! function_exists( 'adaptours_block_template_markup' ) ) {
	echo "ERREUR : thème Adaptours inactif (adaptours_block_template_markup introuvable).\n";
	return;
}

// Les blocs à InnerBlocks ne se sérialisent correctement que s'ils sont enregistrés : sans build,
// itinerary et section-practical sortiraient auto-fermants, donc sans zone d'ajout d'étapes.
if ( ! WP_Block_Type_Registry::get_instance()->is_registered( 'adaptours/itinerary' ) ) {
	echo "ERREUR : blocs non enregistrés (assets/build absent ?). Lancez `npm run build`.\n";
	return;
}

$adaptours_destinations = get_posts(
	array(
		'post_type'        => 'destination',
		'post_status'      => array( 'publish', 'draft', 'pending', 'future', 'private' ),
		'posts_per_page'   => -1,
		'orderby'          => 'ID',
		'order'            => 'ASC',
		'lang'             => '',
		'suppress_filters' => false,
	)
);

/**
 * Attributs à reprendre depuis la fiche pour un bloc donné, ou array() si rien à reprendre.
 * Seules les valeurs non vides sont proposées ; l'appelant n'écrase jamais un attribut existant.
 */
$adaptours_reprise = static function ( $nom_bloc, $attrs, $destination_id ) {
	$meta = static function ( $cle ) use ( $destination_id ) {
		return adaptours_get_destination_meta( $destination_id, $cle );
	};
	$vide = static function ( $v ) {
		return '' === trim( (string) $v );
	};

	switch ( $nom_bloc ) {
		case 'adaptours/section-map':
			$image = (int) $meta( 'carte_image' );
			return ( $image > 0 && empty( $attrs['carte_image_id'] ) )
				? array( 'carte_image_id' => $image )
				: array();

		case 'adaptours/avis-spotlight':
			$avis = (int) $meta( 'avis_mis_en_avant' );
			return ( $avis > 0 && empty( $attrs['avis_id'] ) )
				? array( 'avis_id' => $avis )
				: array();

		case 'adaptours/destinations-suggestions':
			if ( ! empty( $attrs['suggestion_ids'] ) ) {
				return array();
			}
			$ids = $meta( 'suggestions' );
			$ids = is_array( $ids ) ? array_values( array_filter( array_map( 'absint', $ids ) ) ) : array();
			return $ids ? array( 'suggestion_ids' => array_slice( $ids, 0, 4 ) ) : array();

		case 'adaptours/section-accessibility':
			$out = array();
			if ( empty( $attrs['intro'] ) && ! $vide( $meta( 'accessibility_intro' ) ) ) {
				$out['intro'] = (string) $meta( 'accessibility_intro' );
			}
			for ( $i = 1; $i <= 4; $i++ ) {
				foreach ( array( 'icon', 'title', 'description' ) as $suffixe ) {
					$cle_bloc  = "card_{$i}_{$suffixe}";
					$cle_fiche = "accessibility_card_{$i}_{$suffixe}";
					if ( empty( $attrs[ $cle_bloc ] ) && ! $vide( $meta( $cle_fiche ) ) ) {
						$out[ $cle_bloc ] = (string) $meta( $cle_fiche );
					}
				}
			}
			return $out;

		case 'adaptours/destination-gallery':
			if ( ! empty( $attrs['gallery'] ) ) {
				return array();
			}
			$ids = get_post_meta( $destination_id, '_adaptours_gallery_ids', true );
			$ids = is_array( $ids ) ? array_values( array_filter( array_map( 'absint', $ids ) ) ) : array();
			if ( ! $ids ) {
				return array();
			}
			$photos = array();
			foreach ( $ids as $id ) {
				$jour     = function_exists( 'get_field' ) ? get_field( 'adaptours_jour', $id ) : get_post_meta( $id, 'adaptours_jour', true );
				$photos[] = array(
					'id'   => $id,
					'jour' => (string) $jour,
				);
			}
			return array( 'gallery' => $photos );
	}

	return array();
};

$adaptours_remplies = 0;
$adaptours_intactes = 0;
$adaptours_migrees  = 0;
$adaptours_erreurs  = 0;

foreach ( $adaptours_destinations as $adaptours_post ) {
	$adaptours_langue    = function_exists( 'pll_get_post_language' )
		? (string) pll_get_post_language( $adaptours_post->ID )
		: '';
	$adaptours_etiquette = sprintf(
		'#%d %s%s',
		$adaptours_post->ID,
		$adaptours_post->post_title,
		$adaptours_langue ? ' [' . $adaptours_langue . ']' : ''
	);

	$adaptours_contenu = (string) $adaptours_post->post_content;

	// Passe 1 : squelette si la fiche n'a aucun bloc.
	if ( '' === trim( $adaptours_contenu ) ) {
		$adaptours_contenu = adaptours_block_template_markup( 'single-destination', $adaptours_post );
		if ( '' === $adaptours_contenu ) {
			++$adaptours_erreurs;
			echo "ERREUR   {$adaptours_etiquette} : gabarit single-destination vide\n";
			continue;
		}
		$adaptours_nouveau = true;
	} else {
		$adaptours_nouveau = false;
	}

	// Passe 2 : reprise des données de la fiche dans les attributs des blocs.
	$adaptours_blocs   = parse_blocks( $adaptours_contenu );
	$adaptours_reprises = array();

	foreach ( $adaptours_blocs as $index => $adaptours_bloc ) {
		$adaptours_nom = $adaptours_bloc['blockName'] ?? '';
		if ( ! $adaptours_nom ) {
			continue;
		}
		$adaptours_attrs = is_array( $adaptours_bloc['attrs'] ?? null ) ? $adaptours_bloc['attrs'] : array();
		$adaptours_ajout = $adaptours_reprise( $adaptours_nom, $adaptours_attrs, $adaptours_post->ID );

		if ( $adaptours_ajout ) {
			$adaptours_blocs[ $index ]['attrs'] = array_merge( $adaptours_attrs, $adaptours_ajout );
			foreach ( array_keys( $adaptours_ajout ) as $adaptours_cle ) {
				$adaptours_reprises[] = str_replace( 'adaptours/', '', $adaptours_nom ) . '.' . $adaptours_cle;
			}
		}
	}

	if ( $adaptours_reprises ) {
		$adaptours_contenu = serialize_blocks( $adaptours_blocs );
	}

	if ( ! $adaptours_nouveau && ! $adaptours_reprises ) {
		++$adaptours_intactes;
		echo "INTACTE  {$adaptours_etiquette}\n";
		continue;
	}

	$adaptours_res = wp_update_post(
		wp_slash(
			array(
				'ID'           => $adaptours_post->ID,
				'post_content' => $adaptours_contenu,
			)
		),
		true
	);

	if ( is_wp_error( $adaptours_res ) ) {
		++$adaptours_erreurs;
		echo "ERREUR   {$adaptours_etiquette} : " . $adaptours_res->get_error_message() . "\n";
		continue;
	}

	if ( $adaptours_nouveau ) {
		++$adaptours_remplies;
	}
	if ( $adaptours_reprises ) {
		++$adaptours_migrees;
	}

	printf(
		"%-8s %s%s\n",
		$adaptours_nouveau ? 'REMPLIE' : 'MIGRÉE',
		$adaptours_etiquette,
		$adaptours_reprises ? ' — reprise : ' . implode( ', ', $adaptours_reprises ) : ''
	);
}

printf(
	"\n%d destination(s) : %d squelette(s) posé(s), %d fiche(s) migrée(s), %d intacte(s), %d erreur(s)\n",
	count( $adaptours_destinations ),
	$adaptours_remplies,
	$adaptours_migrees,
	$adaptours_intactes,
	$adaptours_erreurs
);
