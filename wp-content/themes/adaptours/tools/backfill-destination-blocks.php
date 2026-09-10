<?php
/**
 * Pose le squelette de blocs des fiches destination laissées sans contenu.
 *
 * À exécuter via WP-CLI (chemin ABSOLU obligatoire — wp eval-file résout relativement au CWD) :
 *   wp eval-file "$HOME/preprod/wp-content/themes/adaptours/tools/backfill-destination-blocks.php"
 *
 * Pourquoi ce script : le gabarit des 7 sections est bien poussé à l'éditeur pour toute
 * destination (adaptours_block_editor_settings), mais le cœur ne l'applique qu'aux posts en
 * `auto-draft` (setupEditor : `const isNewPost = post.status === "auto-draft"`). Les fiches créées
 * par tools/import-destinations.php sont publiées d'emblée : elles ouvrent sur un éditeur vide et
 * n'obtiennent jamais leurs sections. Une destination créée depuis l'admin, elle, les reçoit.
 *
 * Idempotent : n'écrit que sur un post_content vide, ne touche ni au statut, ni au titre, ni aux
 * métas. Un second passage ne modifie rien.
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

$adaptours_remplies = 0;
$adaptours_intactes = 0;
$adaptours_erreurs  = 0;

foreach ( $adaptours_destinations as $adaptours_post ) {
	$adaptours_langue = function_exists( 'pll_get_post_language' )
		? (string) pll_get_post_language( $adaptours_post->ID )
		: '';
	$adaptours_etiquette = sprintf(
		'#%d %s%s',
		$adaptours_post->ID,
		$adaptours_post->post_title,
		$adaptours_langue ? ' [' . $adaptours_langue . ']' : ''
	);

	if ( '' !== trim( (string) $adaptours_post->post_content ) ) {
		++$adaptours_intactes;
		echo "INTACTE  {$adaptours_etiquette} (contenu déjà saisi)\n";
		continue;
	}

	$adaptours_markup = adaptours_block_template_markup( 'single-destination', $adaptours_post );
	if ( '' === $adaptours_markup ) {
		++$adaptours_erreurs;
		echo "ERREUR   {$adaptours_etiquette} : gabarit single-destination vide\n";
		continue;
	}

	$adaptours_res = wp_update_post(
		wp_slash(
			array(
				'ID'           => $adaptours_post->ID,
				'post_content' => $adaptours_markup,
			)
		),
		true
	);

	if ( is_wp_error( $adaptours_res ) ) {
		++$adaptours_erreurs;
		echo "ERREUR   {$adaptours_etiquette} : " . $adaptours_res->get_error_message() . "\n";
		continue;
	}

	++$adaptours_remplies;
	echo "REMPLIE  {$adaptours_etiquette}\n";
}

printf(
	"\n%d destination(s) : %d remplie(s), %d intacte(s), %d erreur(s)\n",
	count( $adaptours_destinations ),
	$adaptours_remplies,
	$adaptours_intactes,
	$adaptours_erreurs
);
