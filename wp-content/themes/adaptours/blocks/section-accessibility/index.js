/**
 * Bloc adaptours/section-accessibility — composant d'édition.
 *
 * Tout se règle dans le panneau latéral : textes, introduction et les 4 cartes.
 * Aperçu via ServerSideRender, contexte post transmis pour l'aperçu en fiche destination.
 */

import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	TextareaControl,
	SelectControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { useSelect } from '@wordpress/data';
import { __, sprintf } from '@wordpress/i18n';
import metadata from './block.json';

// NE PAS retirer : déclenche la compilation du SCSS en 'style-index.css' (clé "style").
import './style.scss';

// Liste fermée d'icônes exposée par inc/enqueue.php depuis inc/icons.php (source unique).
const ICON_OPTIONS = [
	{ value: '', label: __( '— Aucune —', 'adaptours' ) },
	...( window.adaptoursIcons || [] ).map( ( { value, label } ) => ( {
		value,
		label,
	} ) ),
];

registerBlockType( metadata.name, {
	edit: ( { attributes, setAttributes } ) => {
		const blockProps = useBlockProps();

		const postId = useSelect(
			( select ) => select( 'core/editor' )?.getCurrentPostId(),
			[]
		);

		return (
			<>
				<InspectorControls>
					<PanelBody title={ __( 'Textes', 'adaptours' ) }>
						<TextControl
							label={ __( 'Surtitre', 'adaptours' ) }
							value={ attributes.eyebrow }
							onChange={ ( v ) => setAttributes( { eyebrow: v } ) }
							help={ __( 'Petit texte au-dessus du titre.', 'adaptours' ) }
						/>
						<TextControl
							label={ __( 'Titre', 'adaptours' ) }
							value={ attributes.title }
							onChange={ ( v ) => setAttributes( { title: v } ) }
						/>
						<TextControl
							label={ __( 'Mot(s) en orange', 'adaptours' ) }
							value={ attributes.title_accent }
							onChange={ ( v ) => setAttributes( { title_accent: v } ) }
							help={ __(
								'Le ou les mots du titre à mettre en orange.',
								'adaptours'
							) }
						/>
						<TextareaControl
							label={ __( 'Texte d’introduction', 'adaptours' ) }
							value={ attributes.intro }
							onChange={ ( v ) => setAttributes( { intro: v } ) }
							rows={ 4 }
							help={ __(
								'Quelques lignes affichées à gauche, à côté des cartes.',
								'adaptours'
							) }
						/>
					</PanelBody>

					{ [ 1, 2, 3, 4 ].map( ( i ) => (
						<PanelBody
							key={ i }
							/* translators: %d : numéro de la carte. */
							title={ sprintf( __( 'Carte %d', 'adaptours' ), i ) }
							initialOpen={ false }
						>
							<TextControl
								label={ __( 'Titre', 'adaptours' ) }
								value={ attributes[ `card_${ i }_title` ] }
								onChange={ ( v ) =>
									setAttributes( { [ `card_${ i }_title` ]: v } )
								}
								help={ __( 'Par exemple : Fauteuil roulant.', 'adaptours' ) }
							/>
							<TextareaControl
								label={ __( 'Description', 'adaptours' ) }
								value={ attributes[ `card_${ i }_description` ] }
								onChange={ ( v ) =>
									setAttributes( { [ `card_${ i }_description` ]: v } )
								}
								rows={ 3 }
								help={ __(
									'Laissez le titre et la description vides pour masquer cette carte.',
									'adaptours'
								) }
							/>
							<SelectControl
								label={ __( 'Icône', 'adaptours' ) }
								value={ attributes[ `card_${ i }_icon` ] }
								options={ ICON_OPTIONS }
								onChange={ ( v ) =>
									setAttributes( { [ `card_${ i }_icon` ]: v } )
								}
							/>
						</PanelBody>
					) ) }
				</InspectorControls>

				<div { ...blockProps }>
					<ServerSideRender
						block={ metadata.name }
						attributes={ attributes }
						urlQueryArgs={ postId ? { post_id: postId } : undefined }
					/>
				</div>
			</>
		);
	},
	save: () => null,
} );
