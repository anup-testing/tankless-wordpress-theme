/**
 * Section blocks (src/blocks) and the code they share (src/blocks-shared).
 *
 * wp-scripts finds an entry for every block.json. On top of that this adds the shared editor script and stylesheets,
 * and copies each block's default.html next to its built block.json (read by inc/Modules/Blocks/Defaults.php).
 */
const path = require( 'path' );
const CopyWebpackPlugin = require( 'copy-webpack-plugin' );
const RemoveEmptyScriptsPlugin = require( 'webpack-remove-empty-scripts' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

const shared = ( file ) => path.resolve( __dirname, 'src/blocks-shared', file );

module.exports = {
	...defaultConfig,
	entry: () => ( {
		...defaultConfig.entry(),
		'shared/editor': shared( 'editor.js' ),
		'shared/base': shared( 'base.scss' ),
	} ),
	plugins: [
		...defaultConfig.plugins,
		new RemoveEmptyScriptsPlugin(),
		new CopyWebpackPlugin( {
			patterns: [
				{
					from: '**/default.html',
					context: path.resolve( __dirname, 'src/blocks' ),
					noErrorOnMissing: true,
				},
			],
		} ),
	],
};
