/**
 * Bloc adaptours/practical-card — composant d'édition d'une carte pratique.
 *
 * Tout se règle dans le panneau latéral : l'aperçu montre le rendu, il ne se modifie pas.
 * Le numéro 01..NN est automatique (compteur CSS), non éditable. Pas de style.scss propre :
 * le layout est porté par le bloc parent adaptours/section-practical.
 */

import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, TextareaControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

// Liste fermée d'icônes exposée par inc/enqueue.php depuis inc/icons.php (source unique).
const ICONS = window.adaptoursIcons || [];
const ICON_OPTIONS = [
	{ value: '', label: __( '— Aucune —', 'adaptours' ) },
	...ICONS.map( ( { value, label } ) => ( { value, label } ) ),
];

registerBlockType( metadata.name, {
	edit: ( { attributes, setAttributes } ) => {
		const blockProps = useBlockProps( { className: 'section-practical__card' } );
		const { icon, card_title: cardTitle, description } = attributes;

		const iconSvg = ICONS.find( ( i ) => i.value === icon )?.svg || '';
		const estVide = ! cardTitle.trim() && ! description.trim();

		return (
			<>
				<InspectorControls>
					<PanelBody title={ __( 'Carte', 'adaptours' ) }>
						<TextControl
							label={ __( 'Titre', 'adaptours' ) }
							value={ cardTitle }
							onChange={ ( v ) => setAttributes( { card_title: v } ) }
							help={ __( 'Par exemple : Visa & formalités.', 'adaptours' ) }
						/>
						<TextareaControl
							label={ __( 'Description', 'adaptours' ) }
							value={ description }
							onChange={ ( v ) => setAttributes( { description: v } ) }
							rows={ 3 }
						/>
						<SelectControl
							label={ __( 'Icône', 'adaptours' ) }
							value={ icon }
							options={ ICON_OPTIONS }
							onChange={ ( v ) => setAttributes( { icon: v } ) }
						/>
					</PanelBody>
				</InspectorControls>

				<li { ...blockProps }>
					<div className="section-practical__card-top">
						<span
							className="section-practical__card-icon"
							aria-hidden="true"
							dangerouslySetInnerHTML={ { __html: iconSvg } }
						/>
						<span className="section-practical__card-num" aria-hidden="true" />
					</div>
					{ estVide ? (
						<p className="section-practical__card-title">
							{ __( 'Carte à remplir dans le panneau de droite.', 'adaptours' ) }
						</p>
					) : (
						<>
							<h3 className="section-practical__card-title">{ cardTitle }</h3>
							<p className="section-practical__card-desc">{ description }</p>
						</>
					) }
				</li>
			</>
		);
	},
	save: () => null,
} );
