module.exports = {
	extends: [ 'plugin:@wordpress/eslint-plugin/recommended' ],
	env: { browser: true },
	ignorePatterns: [ 'assets/', 'vendor/', 'node_modules/' ],
	settings: {
		// Provided by WordPress at run time, so they are not installed.
		'import/core-modules': [
			'@wordpress/block-editor',
			'@wordpress/blocks',
			'@wordpress/compose',
			'@wordpress/data',
			'@wordpress/element',
			'@wordpress/hooks',
		],
	},
	overrides: [
		{
			files: [ 'tests/js/**/*.js' ],
			env: { jest: true },
		},
	],
};
