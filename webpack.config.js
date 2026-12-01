/**
 * Global (non-block) assets: every file in src/js/{frontend,editor} and src/css/{frontend,editor} that does not start
 * with `_` is an entry, written to assets/build/{js,css}/<area>/<name>.
 */
const path = require( 'path' );
const fs = require( 'fs' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const MiniCssExtractPlugin = require( 'mini-css-extract-plugin' );
const RemoveEmptyScriptsPlugin = require( 'webpack-remove-empty-scripts' );

const AREAS = [ 'frontend', 'editor' ];

const entries = ( type, extensions ) => {
	const result = {};

	AREAS.forEach( ( area ) => {
		const dir = path.resolve( __dirname, 'src', type, area );

		if ( ! fs.existsSync( dir ) ) {
			return;
		}

		fs.readdirSync( dir )
			.filter(
				( file ) =>
					extensions.includes( path.extname( file ) ) &&
					! file.startsWith( '_' )
			)
			.forEach( ( file ) => {
				const name = path.basename( file, path.extname( file ) );
				result[ `${ type }/${ area }/${ name }` ] = path.join(
					dir,
					file
				);
			} );
	} );

	return result;
};

module.exports = {
	...defaultConfig,
	entry: {
		...entries( 'js', [ '.js' ] ),
		...entries( 'css', [ '.scss' ] ),
	},
	output: {
		...defaultConfig.output,
		path: path.resolve( __dirname, 'assets/build' ),
		clean: false,
	},
	module: {
		...defaultConfig.module,
		rules: defaultConfig.module.rules,
	},
	plugins: [
		...defaultConfig.plugins.filter(
			( plugin ) =>
				! [ 'MiniCssExtractPlugin', 'CleanWebpackPlugin' ].includes(
					plugin.constructor.name
				)
		),
		new RemoveEmptyScriptsPlugin(),
		new MiniCssExtractPlugin( { filename: '[name].css' } ),
	],
};
