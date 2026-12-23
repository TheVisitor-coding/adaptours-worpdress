<?php
/**
 * Enregistrement des blocs adaptours/* et verrouillage de l'édition par contexte.
 *
 * `templateLock` et `allowedBlocks` cadrent l'expérience d'édition (palette, structure
 * figée). Ce ne sont pas des contrôles de sécurité : celle-ci repose sur les capabilities
 * du rôle cliente (inc/roles.php).
 *
 * Les blocs vivent dans `blocks/<nom>/` (source) mais sont compilés par @wordpress/scripts
 * vers `assets/build/blocks/<nom>/`. register_block_type() cible donc la sortie de build :
 * un bloc n'apparaît qu'après `npm run build`.
 *
 * @package Adaptours
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Catégorie de blocs « Adaptours », référencée par chaque block.json.
 *
 * @param array $categories Catégories de blocs existantes.
 * @return array
 */
function adaptours_block_categories( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'adaptours',
			'title' => __( 'Adaptours', 'adaptours' ),
			'icon'  => null,
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', 'adaptours_block_categories' );

/**
 * Enregistre automatiquement chaque dossier de bloc compilé contenant un block.json.
 */
function adaptours_register_blocks() {
	$build_dir = ADAPTOURS_DIR . '/assets/build/blocks';

	if ( ! is_dir( $build_dir ) ) {
		return; // Build pas encore lancé.
	}

	foreach ( (array) glob( $build_dir . '/*', GLOB_ONLYDIR ) as $dir ) {
		if ( file_exists( $dir . '/block.json' ) ) {
			$type = register_block_type( $dir );

			// Le JSON de traduction doit être nommé adaptours-<locale>-<handle>.json : WP teste ce nom
			// par handle avant celui basé sur le md5 du chemin (qui diffère entre source et build).
			if ( $type instanceof WP_Block_Type ) {
				foreach ( (array) $type->editor_script_handles as $handle ) {
					wp_set_script_translations( $handle, 'adaptours', ADAPTOURS_DIR . '/languages' );
				}
			}
		}
	}
}
add_action( 'init', 'adaptours_register_blocks' );

/**
 * Noms des blocs adaptours/* enregistrés.
 *
 * `allowed_block_types_all` n'accepte pas de joker : restreindre la palette à adaptours/*
 * suppose donc d'énumérer les noms exacts.
 *
 * @return string[]
 */
function adaptours_registered_block_names() {
	$names = array();
	foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $type ) {
		if ( 0 === strpos( $name, 'adaptours/' ) ) {
			$names[] = $name;
		}
	}
	return $names;
}

/**
 * Carte de verrouillage centrale, par contexte d'édition.
 *
 * Pour chaque contexte :
 *  - `lock`     : valeur de `templateLock` ('all' = figé, false = libre).
 *  - `template` : structure de blocs pré-insérée (liste ordonnée).
 *  - `allowed`  : liste exacte des blocs autorisés dans l'éditeur. Le filtre
 *    `allowed_block_types_all` étant global, la liste doit inclure les blocs enfants
 *    (`parent:` les tient hors de l'inserter racine) et les blocs core requis par des
 *    InnerBlocks, sinon ils deviennent ininsérables à l'intérieur de leur parent.
 *    Clé absente → palette complète (tous les adaptours/* + core texte).
 *
 * Les tableaux `template` ne doivent référencer que des blocs déjà enregistrés :
 * un bloc inexistant casse l'éditeur.
 *
 * @return array<string, array>
 */
function adaptours_lock_map() {
	return array(
		// Homepage — structure entièrement figée.
		'front-page'               => array(
			'lock'     => 'all',
			'template' => array(
				array( 'adaptours/hero-home' ),
				array( 'adaptours/kpi-bar' ),
				array( 'adaptours/section-promise' ),
				array( 'adaptours/destinations-grid' ),
				array( 'adaptours/process' ),
				array( 'adaptours/avis-grid' ),
				array( 'adaptours/content-storytelling' ),
				array( 'adaptours/team-intro' ),
			),
		),
		// Pages à structure figée.
		'template-devis'           => array(
			'lock'     => 'all',
			'template' => array(
				array( 'adaptours/hero-devis' ),
				array( 'adaptours/devis-form' ),
			),
		),
		// Qui sommes-nous — page éditoriale figée (7 sections, ordre fixe).
		// Le bloc kpi-bar est posé à 5 colonnes (vs 4 sur la home) via l'attribut `columns`
		// et pré-rempli (sinon il ne s'affiche pas tant que les chiffres sont vides). Les
		// repeaters libres (équipe, conditions) sont des InnerBlocks : la cliente ajoute/retire
		// des éléments à l'intérieur, mais ne peut pas toucher l'ordre des 7 sections (lock all).
		'template-qui-sommes-nous' => array(
			'lock'     => 'all',
			'template' => array(
				array( 'adaptours/hero-qsn' ),
				array( 'adaptours/founder-story' ),
				array(
					'adaptours/kpi-bar',
					array(
						'columns'     => 5,
						'kpi_1_value' => '+800',
						'kpi_1_label' => __( 'voyageurs accompagnés', 'adaptours' ),
						'kpi_2_value' => '3',
						'kpi_2_label' => __( 'personnes dans l’équipe', 'adaptours' ),
						'kpi_3_value' => '30',
						'kpi_3_label' => __( 'destinations testées', 'adaptours' ),
						'kpi_4_value' => '100%',
						'kpi_4_label' => __( 'sur mesure', 'adaptours' ),
						'kpi_5_value' => '19',
						'kpi_5_label' => __( 'ans à dire oui', 'adaptours' ),
					),
				),
				array( 'adaptours/team-grid' ),
				array( 'adaptours/avis-grid' ),
				array( 'adaptours/recruitment' ),
				array( 'adaptours/dual-cta' ),
			),
		),
		'template-contact'         => array(
			'lock'     => 'all',
			'template' => array(
				array( 'adaptours/hero-contact' ),
				array( 'adaptours/contact-form' ),
				array( 'adaptours/legal-info' ),
			),
		),
		// Page modulaire — libre, palette limitée aux blocs de contenu riche (§9.10.1 :
		// 7 blocs génériques + kpi-bar réutilisé). Les core texte servent de corps au bloc
		// rich-text (InnerBlocks) ; core/list-item n'apparaît pas à la racine (parent core/list).
		// Démarrage avec un « En-tête de page » pré-posé.
		'template-page-modulaire'  => array(
			'lock'     => false,
			'allowed'  => array(
				'adaptours/page-header',
				'adaptours/rich-text',
				'adaptours/media-text',
				'adaptours/media-full',
				'adaptours/quote',
				'adaptours/cards-numbered',
				'adaptours/cards-numbered-card',
				'adaptours/card-grid',
				'adaptours/card-grid-card',
				'adaptours/kpi-bar',
				'adaptours/section-map',
				'adaptours/destination-gallery',
				'core/paragraph',
				'core/heading',
				'core/list',
				'core/list-item',
			),
			'template' => array(
				array( 'adaptours/page-header' ),
			),
		),
		// Single destination — hero et bande méta rendus en PHP ; la zone Gutenberg est
		// pré-remplie avec les 7 sections, réordonnables et supprimables (lock false).
		'single-destination'       => array(
			'lock'     => false,
			'allowed'  => array(
				'adaptours/section-map',
				'adaptours/section-accessibility',
				'adaptours/destination-gallery',
				'adaptours/itinerary',
				'adaptours/itinerary-step',
				'adaptours/avis-spotlight',
				'adaptours/section-practical',
				'adaptours/practical-card',
				'adaptours/destinations-suggestions',
			),
			'template' => array(
				array( 'adaptours/section-map' ),
				array( 'adaptours/section-accessibility' ),
				array( 'adaptours/destination-gallery' ),
				array( 'adaptours/itinerary' ),
				array( 'adaptours/avis-spotlight' ),
				array( 'adaptours/section-practical' ),
				array( 'adaptours/destinations-suggestions' ),
			),
		),
		// L'archive destinations est rendue en PHP (pas d'éditeur de blocs) : absente d'ici.
	);
}

/**
 * Indique si la page (ou l'une de ses traductions) est la page d'accueil du site.
 *
 * La traduction de la page d'accueil a un ID distinct : la comparaison directe à `page_on_front`
 * la manquerait, et la home traduite perdrait son template et son verrou.
 *
 * @param int $page_id ID de la page.
 * @return bool
 */
function adaptours_is_front_page_in_any_language( $page_id ) {
	$front = (int) get_option( 'page_on_front' );
	if ( ! $front ) {
		return false;
	}
	if ( $front === $page_id ) {
		return true;
	}
	if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_get_post_language' ) ) {
		$lang = pll_get_post_language( $page_id );
		if ( $lang && (int) pll_get_post( $front, $lang ) === $page_id ) {
			return true;
		}
	}
	return false;
}

/**
 * Détermine le contexte d'édition du post courant.
 *
 * @param WP_Post|null $post Post édité (depuis WP_Block_Editor_Context).
 * @return string Clé de adaptours_lock_map(), ou '' si non géré.
 */
function adaptours_block_context( $post ) {
	if ( ! $post instanceof WP_Post ) {
		return '';
	}

	if ( 'page' === $post->post_type && adaptours_is_front_page_in_any_language( (int) $post->ID ) ) {
		return 'front-page';
	}

	if ( 'destination' === $post->post_type ) {
		return 'single-destination';
	}

	$template_contexts = array(
		'template-devis.php'             => 'template-devis',
		'template-qui-sommes-nous.php'   => 'template-qui-sommes-nous',
		'template-contact.php'           => 'template-contact',
		'template-page-modulaire.php'    => 'template-page-modulaire',
	);
	$slug = get_page_template_slug( $post );
	if ( $slug && isset( $template_contexts[ $slug ] ) ) {
		return $template_contexts[ $slug ];
	}

	return '';
}

/**
 * Restreint la palette de l'inserter selon le contexte (carte de lock).
 *
 * @param bool|string[]            $allowed Liste autorisée (true = tous).
 * @param WP_Block_Editor_Context  $context Contexte de l'éditeur.
 * @return bool|string[]
 */
function adaptours_allowed_block_types( $allowed, $context ) {
	$post = isset( $context->post ) ? $context->post : null;
	$key  = adaptours_block_context( $post );
	if ( '' === $key ) {
		return $allowed; // contexte non géré → palette par défaut inchangée.
	}

	$config = adaptours_lock_map();
	if ( ! isset( $config[ $key ] ) ) {
		return $allowed;
	}

	// Contextes modulaires : liste exacte portée par la carte de lock.
	if ( isset( $config[ $key ]['allowed'] ) && is_array( $config[ $key ]['allowed'] ) ) {
		return $config[ $key ]['allowed'];
	}

	// Contextes figés (templateLock 'all') : l'inserter racine est verrouillé, mais la
	// restriction globale intersecte aussi les `allowedBlocks` des InnerBlocks (repeaters
	// de Qui sommes-nous, corps du rich-text). On laisse donc la palette complète : tous
	// les adaptours/* + les blocs de texte natifs.
	return array_merge(
		adaptours_registered_block_names(),
		array( 'core/paragraph', 'core/heading', 'core/list', 'core/list-item' )
	);
}
add_filter( 'allowed_block_types_all', 'adaptours_allowed_block_types', 10, 2 );

/**
 * Gabarit de blocs d'un contexte, évalué dans la langue du post édité.
 *
 * Les valeurs du gabarit sont sérialisées dans le post_content dès que l'éditeur s'ouvre :
 * elles doivent l'être dans la langue de la page, pas dans celle de l'administrateur qui
 * crée la traduction.
 *
 * @param string       $key  Clé de contexte de adaptours_lock_map().
 * @param WP_Post|null $post Post édité.
 * @return array
 */
function adaptours_lock_map_template( $key, $post ) {
	$locale = ( $post && function_exists( 'pll_get_post_language' ) )
		? (string) pll_get_post_language( (int) $post->ID, 'locale' )
		: '';

	if ( '' === $locale || $locale === determine_locale() ) {
		return adaptours_lock_map()[ $key ]['template'];
	}

	switch_to_locale( $locale );
	$template = adaptours_lock_map()[ $key ]['template'];
	restore_previous_locale();

	return $template;
}

/**
 * Blocs à sérialiser en balise ouvrante + fermante plutôt qu'en balise auto-fermante.
 *
 * Un bloc à InnerBlocks privé de sa zone interne n'affiche pas l'appendeur d'enfants. Ces
 * parents se déduisent des `parent` déclarés par leurs blocs enfants ; seul `rich-text`
 * échappe à la déduction, ses enfants étant des blocs core.
 *
 * @return string[]
 */
function adaptours_innerblocks_parents() {
	$parents = array( 'adaptours/rich-text' );

	foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $type ) {
		foreach ( (array) $type->parent as $parent ) {
			$parents[] = $parent;
		}
	}

	return array_values( array_unique( $parents ) );
}

/**
 * Sérialise le gabarit d'un contexte en post_content Gutenberg.
 *
 * JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES écarte tout backslash de la source : les
 * appelants déslashent à l'insertion (wp_insert_post), ce qui transformerait un « é » encodé
 * en littéral « u00e9 ».
 *
 * @param string       $key  Clé de contexte de adaptours_lock_map().
 * @param WP_Post|null $post Post cible, pour évaluer le gabarit dans sa langue.
 * @return string Contenu sérialisé, '' si le contexte n'a pas de gabarit.
 */
function adaptours_block_template_markup( $key, $post = null ) {
	$map = adaptours_lock_map();
	if ( empty( $map[ $key ]['template'] ) ) {
		return '';
	}

	$parents = adaptours_innerblocks_parents();
	$markup  = array();

	foreach ( adaptours_lock_map_template( $key, $post ) as $entry ) {
		$name  = $entry[0];
		$attrs = ( isset( $entry[1] ) && is_array( $entry[1] ) ) ? $entry[1] : array();
		$json  = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : '';

		$markup[] = in_array( $name, $parents, true )
			? '<!-- wp:' . $name . $json . ' -->' . "\n" . '<!-- /wp:' . $name . ' -->'
			: '<!-- wp:' . $name . $json . ' /-->';
	}

	return implode( "\n\n", $markup );
}

/**
 * Injecte `template` + `templateLock` pour le post édité selon la carte de lock.
 *
 * @param array                   $settings Réglages de l'éditeur de blocs.
 * @param WP_Block_Editor_Context $context  Contexte de l'éditeur.
 * @return array
 */
function adaptours_block_editor_settings( $settings, $context ) {
	$post = isset( $context->post ) ? $context->post : null;
	$key  = adaptours_block_context( $post );
	if ( '' === $key ) {
		return $settings;
	}

	$config = adaptours_lock_map();
	if ( ! isset( $config[ $key ] ) ) {
		return $settings;
	}

	if ( array_key_exists( 'template', $config[ $key ] ) ) {
		$settings['template'] = adaptours_lock_map_template( $key, $post );
	}
	if ( array_key_exists( 'lock', $config[ $key ] ) ) {
		$settings['templateLock'] = $config[ $key ]['lock'];
	}

	// canLockBlocks (option « Déverrouiller ») et codeEditingEnabled (édition du markup brut)
	// permettent de contourner templateLock. On les retire aux non-administrateurs sur les
	// templates lock:'all' pour que la cliente ne puisse pas lever le verrou ; l'admin les garde.
	$is_fully_locked = isset( $config[ $key ]['lock'] ) && 'all' === $config[ $key ]['lock'];
	if ( $is_fully_locked && ! current_user_can( 'manage_options' ) ) {
		$settings['canLockBlocks']      = false;
		$settings['codeEditingEnabled'] = false;
	}

	return $settings;
}
add_filter( 'block_editor_settings_all', 'adaptours_block_editor_settings', 10, 2 );
