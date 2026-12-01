/**
 * The factory every section block uses.
 *
 * A section block is a static wrapper around core blocks: the saved markup is the content, so there is nothing to
 * render in PHP. Its block.json says what the wrapper looks like:
 *
 *   "tankless": {
 *     "tagName": "section",
 *     "className": "section faq",   // the last class identifies the section (used by the Group transform)
 *     "anchor": "faq",              // default HTML anchor of a newly inserted block
 *     "defaultClassName": "",       // extra classes of a newly inserted block, which the editor can change
 *     "attributes": {}              // fixed attributes of the wrapper, e.g. { "data-live": "" }
 *   }
 */
import { createBlock, parse, registerBlockType } from '@wordpress/blocks';
import {
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { useDispatch, useSelect } from '@wordpress/data';
import { useEffect } from '@wordpress/element';
import { useRefEffect } from '@wordpress/compose';

export function registerSectionBlock( metadata, settings = {} ) {
	const {
		tagName: Tag = 'section',
		className = '',
		anchor = '',
		defaultClassName = '',
		attributes: wrapperAttributes = {},
	} = metadata.tankless || {};
	const classes = className.split( ' ' ).filter( Boolean );
	const identifier = classes[ classes.length - 1 ];

	function Edit( { clientId, attributes, setAttributes } ) {
		const isEmpty = useSelect(
			( select ) =>
				select( blockEditorStore ).getBlockCount( clientId ) === 0,
			[ clientId ]
		);
		const { replaceInnerBlocks, __unstableMarkNextChangeAsNotPersistent } =
			useDispatch( blockEditorStore );

		// A newly inserted block starts with the content of its default.html.
		useEffect( () => {
			if ( ! isEmpty ) {
				return;
			}

			const markup = window.tanklessBlocks?.defaults?.[ metadata.name ];

			if ( ! markup ) {
				return;
			}

			__unstableMarkNextChangeAsNotPersistent?.();
			replaceInnerBlocks( clientId, parse( markup ), false );

			setAttributes( {
				...( anchor && ! attributes.anchor && { anchor } ),
				...( defaultClassName &&
					! attributes.className && {
						className: defaultClassName,
					} ),
			} );
			// Runs once, when the block is inserted.
			// eslint-disable-next-line react-hooks/exhaustive-deps
		}, [] );

		// The editor canvas shows the light design, which is what a visitor sees first.
		const ref = useRefEffect( ( node ) => {
			// On both elements: WordPress rewrites `html` selectors of editor styles to the canvas body.
			const { documentElement, body } = node.ownerDocument;
			documentElement.setAttribute( 'data-theme', 'light' );
			body.setAttribute( 'data-theme', 'light' );
		}, [] );

		const innerBlocksProps = useInnerBlocksProps(
			useBlockProps( { ref, className } )
		);

		return <Tag { ...innerBlocksProps } />;
	}

	function save() {
		const blockProps = useBlockProps.save( {
			className,
			...wrapperAttributes,
		} );

		return <Tag { ...useInnerBlocksProps.save( blockProps ) } />;
	}

	return registerBlockType( metadata, {
		edit: Edit,
		save,
		transforms: {
			from: [
				{
					type: 'block',
					blocks: [ 'core/group' ],
					isMatch: ( { className: groupClasses = '' } ) =>
						!! identifier &&
						groupClasses.split( /\s+/ ).includes( identifier ),
					transform: (
						{ anchor: id, className: groupClasses = '' },
						innerBlocks
					) => {
						const extra = groupClasses
							.split( /\s+/ )
							.filter(
								( name ) => name && ! classes.includes( name )
							)
							.join( ' ' );

						return createBlock(
							metadata.name,
							{
								anchor: id,
								...( extra && { className: extra } ),
							},
							innerBlocks
						);
					},
				},
			],
		},
		...settings,
	} );
}
