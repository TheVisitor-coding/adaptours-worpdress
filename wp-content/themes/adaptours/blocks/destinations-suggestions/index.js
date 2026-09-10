/**
 * Bloc adaptours/destinations-suggestions — composant d'édition.
 *
 * Tout se règle dans le panneau latéral : textes, bouton et destinations affichées.
 * Aperçu ServerSideRender.
 */

import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	TextareaControl,
	ComboboxControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

import './style.scss';

registerBlockType( metadata.name, {
	edit: ( { attributes, setAttributes } ) => {
		const blockProps = useBlockProps();

		const postId = useSelect(
			( select ) => select( 'core/editor' )?.getCurrentPostId(),
			[]
		);

		const destinations = useSelect(
			( select ) =>
				select( coreStore ).getEntityRecords( 'postType', 'destination', {
					per_page: -1,
					status: 'publish',
					_fields: 'id,title',
					orderby: 'title',
					order: 'asc',
				} ),
			[]
		);

		const options = [
			{ value: '0', label: __( '— Aucune —', 'adaptours' ) },
			...( destinations || [] )
				.filter( ( d ) => d.id !== postId )
				.map( ( d ) => ( {
					value: String( d.id ),
					label: d.title?.rendered || `#${ d.id }`,
				} ) ),
		];

		const choisies = attributes.suggestion_ids || [];
		const setSlot = ( index, valeur ) => {
			const suite = [ 0, 1, 2, 3 ].map( ( i ) =>
				i === index ? valeur : Number( choisies[ i ] ) || 0
			);
			while ( suite.length && ! suite[ suite.length - 1 ] ) {
				suite.pop();
			}
			setAttributes( { suggestion_ids: suite } );
		};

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
							label={ __( 'Description', 'adaptours' ) }
							value={ attributes.description }
							onChange={ ( v ) => setAttributes( { description: v } ) }
							help={ __( 'Texte affiché à droite du titre.', 'adaptours' ) }
						/>
					</PanelBody>
					<PanelBody title={ __( 'Bouton', 'adaptours' ) }>
						<TextControl
							label={ __( 'Texte du bouton', 'adaptours' ) }
							value={ attributes.cta_label }
							onChange={ ( v ) => setAttributes( { cta_label: v } ) }
						/>
						<TextControl
							label={ __( 'Lien du bouton', 'adaptours' ) }
							type="url"
							value={ attributes.cta_url }
							onChange={ ( v ) => setAttributes( { cta_url: v } ) }
							help={ __(
								'Laissez vide pour aller vers la liste de toutes les destinations.',
								'adaptours'
							) }
						/>
					</PanelBody>
					<PanelBody title={ __( 'Destinations affichées', 'adaptours' ) }>
						{ [ 0, 1, 2, 3 ].map( ( i ) => (
							<ComboboxControl
								key={ i }
								label={ `${ __( 'Destination', 'adaptours' ) } ${ i + 1 }` }
								value={ String( choisies[ i ] || 0 ) }
								options={ options }
								onChange={ ( v ) => setSlot( i, v ? Number( v ) : 0 ) }
							/>
						) ) }
						<p className="adaptours-editor-note">
							{ __(
								'Sans destination choisie, la section ne s’affiche pas sur le site.',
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
