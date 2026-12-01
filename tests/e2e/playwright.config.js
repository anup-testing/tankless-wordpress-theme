/**
 * End-to-end tests against a running local site. SITE_URL overrides the address.
 */
const { defineConfig } = require( '@playwright/test' );

module.exports = defineConfig( {
	testDir: __dirname,
	outputDir: `${ __dirname }/results`,
	workers: 1,
	reporter: 'list',
	use: {
		baseURL: `${
			process.env.SITE_URL || 'http://localhost/TanklessBlock'
		}/`,
		viewport: { width: 1440, height: 900 },
	},
} );
