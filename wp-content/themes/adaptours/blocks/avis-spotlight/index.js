import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ComboboxControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

// Importé pour que wp-scripts compile le SCSS en `style-index.css`.
import './style.scss';

registerBlockType( metadata.name, {
	edit: ( { attributes, setAttributes } ) => {
		const blockProps = useBlockProps();

		// Contexte post (la destination en cours d'édition) transmis au rendu serveur.
		const postId = useSelect(
			( select ) => select( 'core/editor' )?.getCurrentPostId(),
			[]
		);

		const avisRecords = useSelect(
			( select ) =>
				select( coreStore ).getEntityRecords( 'postType', 'avis', {
					per_page: -1,
					status: 'publish',
					_fields: 'id,title',
				} ),
			[]
		);

		const options = [
			{ value: '0', label: __( '— Aucun avis —', 'adaptours' ) },
			...( avisRecords || [] ).map( ( a ) => ( {
				value: String( a.id ),
				label: a.title?.rendered || `#${ a.id }`,
			} ) ),
		];

		return (
			<>
				<InspectorControls>
					<PanelBody title={ __( 'Avis mis en avant', 'adaptours' ) }>
						<ComboboxControl
							label={ __( 'Avis affiché', 'adaptours' ) }
							value={ String( attributes.avis_id || 0 ) }
							options={ options }
							onChange={ ( v ) =>
								setAttributes( { avis_id: v ? Number( v ) : 0 } )
							}
							help={ __(
								'Sans avis choisi, la section ne s’affiche pas sur le site.',
								'adaptours'
							) }
						/>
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
