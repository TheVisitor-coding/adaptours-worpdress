/**
 * Bloc adaptours/section-map — composant d'édition.
 *
 * Textes et image de carte dans le panneau latéral ; la bande d'infos sous la carte reste
 * alimentée par les faits de la fiche destination (décalage, visa, monnaie, langues,
 * distance), signalés par une note. Aperçu via ServerSideRender, contexte post transmis.
 */

import { registerBlockType } from '@wordpress/blocks';
import {
	useBlockProps,
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
} from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	TextareaControl,
	Button,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

// NE PAS retirer : déclenche la compilation du SCSS en 'style-index.css' (clé "style").
import './style.scss';

registerBlockType( metadata.name, {
	edit: ( { attributes, setAttributes } ) => {
		const blockProps = useBlockProps();

		// Contexte post (la destination éditée) transmis au rendu serveur.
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
							help={ __(
								'Par exemple « De Paris à ». Le mot suivant (la destination) se met en orange ci-dessous.',
								'adaptours'
							) }
						/>
						<TextControl
							label={ __( 'Mot(s) en orange', 'adaptours' ) }
							value={ attributes.title_accent }
							onChange={ ( v ) => setAttributes( { title_accent: v } ) }
							help={ __(
								'Le nom de la destination, mis en orange à la fin du titre (ex. : Denpasar).',
								'adaptours'
							) }
						/>
						<TextareaControl
							label={ __( 'Texte sur le vol', 'adaptours' ) }
							value={ attributes.description }
							onChange={ ( v ) => setAttributes( { description: v } ) }
							help={ __(
								'Quelques lignes sur le trajet, affichées à droite du titre.',
								'adaptours'
							) }
						/>
					</PanelBody>
					<PanelBody title={ __( 'Carte', 'adaptours' ) }>
						<TextareaControl
							label={ __(
								'Lien Google Maps (remplace l’image)',
								'adaptours'
							) }
							value={ attributes.carte_maps_embed }
							onChange={ ( v ) =>
								setAttributes( { carte_maps_embed: v } )
							}
							help={ __(
								'Sur Google Maps : bouton « Partager » → onglet « Intégrer une carte » → « COPIER LE CODE HTML », et coller ici. Si ce champ est rempli, il remplace l’image ci-dessous.',
								'adaptours'
							) }
						/>
						<MediaUploadCheck>
							<MediaUpload
								allowedTypes={ [ 'image' ] }
								value={ attributes.carte_image_id }
								onSelect={ ( m ) => setAttributes( { carte_image_id: m.id } ) }
								render={ ( { open } ) => (
									<Button variant="secondary" onClick={ open }>
										{ attributes.carte_image_id
											? __( 'Remplacer la carte', 'adaptours' )
											: __( 'Choisir une carte', 'adaptours' ) }
									</Button>
								) }
							/>
						</MediaUploadCheck>
						{ !! attributes.carte_image_id && (
							<Button
								variant="link"
								isDestructive
								onClick={ () => setAttributes( { carte_image_id: 0 } ) }
							>
								{ __( 'Retirer la carte', 'adaptours' ) }
							</Button>
						) }
						<p className="adaptours-editor-note">
							{ __(
								'Cette image ne s’affiche que si le lien Google Maps ci-dessus est vide.',
								'adaptours'
							) }
						</p>
						<p className="adaptours-editor-note">
							{ __(
								'La distance et la bande d’infos sous la carte (décalage, visa, monnaie, langue) se remplissent dans la fiche de cette destination, plus bas sur cette page.',
								'adaptours'
							) }
						</p>
					</PanelBody>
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
