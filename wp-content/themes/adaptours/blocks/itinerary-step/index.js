/**
 * Bloc adaptours/itinerary-step — composant d'édition d'une étape.
 *
 * Tout se règle dans le panneau latéral : l'aperçu montre le rendu, il ne se modifie pas.
 * La numérotation « Jour N » est automatique (compteur CSS), non éditable. Pas de style.scss
 * propre : le layout est porté par le bloc parent adaptours/itinerary.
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
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: ( { attributes, setAttributes } ) => {
		const blockProps = useBlockProps( { className: 'itinerary__step' } );
		const { title, title_accent: titleAccent, description, thumbnail_id: thumbnailId } = attributes;

		const media = useSelect(
			( select ) =>
				thumbnailId ? select( coreStore ).getMedia( thumbnailId ) : null,
			[ thumbnailId ]
		);
		const thumbUrl =
			media?.media_details?.sizes?.thumbnail?.source_url ||
			media?.source_url ||
			'';

		const titreComplet = [ title, titleAccent ].filter( Boolean ).join( ' ' ).trim();
		const estVide = ! titreComplet && ! description.trim();

		return (
			<>
				<InspectorControls>
					<PanelBody title={ __( 'Étape', 'adaptours' ) }>
						<TextControl
							label={ __( 'Titre', 'adaptours' ) }
							value={ title }
							onChange={ ( v ) => setAttributes( { title: v } ) }
						/>
						<TextControl
							label={ __( 'Mot(s) en orange', 'adaptours' ) }
							value={ titleAccent }
							onChange={ ( v ) => setAttributes( { title_accent: v } ) }
							help={ __(
								'Ajouté à la fin du titre, en orange (facultatif).',
								'adaptours'
							) }
						/>
						<TextareaControl
							label={ __( 'Description', 'adaptours' ) }
							value={ description }
							onChange={ ( v ) => setAttributes( { description: v } ) }
							rows={ 4 }
							help={ __( 'Que se passe-t-il ce jour-là ?', 'adaptours' ) }
						/>
						<MediaUploadCheck>
							<MediaUpload
								allowedTypes={ [ 'image' ] }
								value={ thumbnailId }
								onSelect={ ( m ) => setAttributes( { thumbnail_id: m.id } ) }
								render={ ( { open } ) => (
									<Button variant="secondary" onClick={ open }>
										{ thumbnailId
											? __( 'Remplacer la photo', 'adaptours' )
											: __( 'Choisir une photo', 'adaptours' ) }
									</Button>
								) }
							/>
						</MediaUploadCheck>
						{ !! thumbnailId && (
							<Button
								variant="link"
								isDestructive
								onClick={ () => setAttributes( { thumbnail_id: 0 } ) }
							>
								{ __( 'Retirer la photo', 'adaptours' ) }
							</Button>
						) }
					</PanelBody>
				</InspectorControls>

				<li { ...blockProps }>
					<span className="itinerary__badge" aria-hidden="true">
						<span className="itinerary__badge-label">
							{ __( 'Jour', 'adaptours' ) }
						</span>
						<span className="itinerary__badge-num" />
					</span>

					<div className="itinerary__content">
						{ estVide ? (
							<p className="itinerary__step-title">
								{ __( 'Étape à remplir dans le panneau de droite.', 'adaptours' ) }
							</p>
						) : (
							<>
								<h3 className="itinerary__step-title">
									{ title }
									{ titleAccent && (
										<>
											{ title ? ' ' : '' }
											<span className="accent">{ titleAccent }</span>
										</>
									) }
								</h3>
								<p className="itinerary__step-desc">{ description }</p>
							</>
						) }
					</div>

					{ !! thumbUrl && (
						<div className="itinerary__thumb">
							<img src={ thumbUrl } alt="" />
						</div>
					) }
				</li>
			</>
		);
	},
	save: () => null,
} );
