/**
 * Bloc adaptours/destination-gallery — composant d'édition.
 *
 * Tout se règle dans le panneau latéral : textes, choix des photos et badge « jour » de
 * chacune. Aperçu ServerSideRender, contexte post transmis.
 */

import { registerBlockType } from '@wordpress/blocks';
import {
	useBlockProps,
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
} from '@wordpress/block-editor';
import { PanelBody, TextControl, Button } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { useSelect } from '@wordpress/data';
import { __, sprintf } from '@wordpress/i18n';
import metadata from './block.json';

// NE PAS retirer : déclenche la compilation du SCSS en 'style-index.css' (clé "style").
import './style.scss';

registerBlockType( metadata.name, {
	edit: ( { attributes, setAttributes } ) => {
		const blockProps = useBlockProps();

		const postId = useSelect(
			( select ) => select( 'core/editor' )?.getCurrentPostId(),
			[]
		);

		const photos = attributes.gallery || [];
		const setJour = ( id, jour ) =>
			setAttributes( {
				gallery: photos.map( ( p ) => ( p.id === id ? { ...p, jour } : p ) ),
			} );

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
						<TextControl
							label={ __( 'Petite phrase manuscrite', 'adaptours' ) }
							value={ attributes.tagline }
							onChange={ ( v ) => setAttributes( { tagline: v } ) }
							help={ __( 'Affichée à droite du titre, en écriture manuscrite.', 'adaptours' ) }
						/>
					</PanelBody>
					<PanelBody title={ __( 'Photos', 'adaptours' ) }>
						<MediaUploadCheck>
							<MediaUpload
								multiple
								gallery
								allowedTypes={ [ 'image' ] }
								value={ photos.map( ( p ) => p.id ) }
								onSelect={ ( medias ) =>
									setAttributes( {
										gallery: medias.map( ( m ) => ( {
											id: m.id,
											jour:
												photos.find( ( p ) => p.id === m.id )?.jour || '',
										} ) ),
									} )
								}
								render={ ( { open } ) => (
									<Button variant="secondary" onClick={ open }>
										{ photos.length
											? __( 'Modifier les photos', 'adaptours' )
											: __( 'Choisir des photos', 'adaptours' ) }
									</Button>
								) }
							/>
						</MediaUploadCheck>
						{ photos.map( ( photo, i ) => (
							<TextControl
								key={ photo.id }
								/* translators: %d : numéro de la photo. */
								label={ sprintf( __( 'Photo %d — badge', 'adaptours' ), i + 1 ) }
								value={ photo.jour || '' }
								onChange={ ( v ) => setJour( photo.id, v ) }
							/>
						) ) }
						<p className="adaptours-editor-note">
							{ __(
								'Le badge s’affiche sur la photo (ex. : Jour 2). Laissez vide pour ne rien afficher. Sans photo, la section ne s’affiche pas sur le site.',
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
