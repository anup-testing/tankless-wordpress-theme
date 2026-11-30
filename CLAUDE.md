# Tankless site reproduction context

## Goal

Reproduce the static Tankless website as closely as possible inside this WordPress block theme. The companion static Tankless reference project defines the expected pages and assets; inspect it directly before making visual decisions.

## Current theme structure

- `patterns/tk-page-*.php` contains reusable page starter patterns; the published pages render their saved page content.
- `templates/front-page.html` and `templates/homev2.html` render the page's saved content through `core/post-content`.
- Home, Home V2, Installation, Repair, Zero Maintenance, and About page content is stored in each page as native Gutenberg blocks. Update that content with `python3 scripts/materialize-tankless-pages.py --force` after changing the bundled source markup; back up page content first because `--force` replaces it.
- Headings, paragraphs, images, lists, buttons, and layout containers are visual blocks. JavaScript-driven controls and shared synced sections remain embedded blocks so their behavior and shared editing stay intact.
- `patterns/tk-header.php` and `patterns/tk-footer.php` provide the Tankless header and footer.
- `assets/tankless/tankless.css` contains the Tankless visual styles.
- `assets/tankless/tankless.js` contains Tankless front-end behavior.
- `assets/tankless/images/` holds Tankless-specific image assets.
- `assets/tankless/homev2/` contains the source CSS, markup, and scripts needed only by the alternate homepage.
- Blog articles are native WordPress posts edited in Gutenberg and rendered by `templates/single.html`; `blog.js` links cards to their WordPress permalinks.
- `theme.json` defines the block theme's shared settings and design tokens.

The theme is a WordPress Full Site Editing theme. Preserve that architecture when translating source pages; use the existing WordPress patterns, helpers, and asset URL conventions rather than turning the theme into a standalone static site.

## Working approach

1. Inspect the reference site's page markup, styles, assets, fonts, and responsive states.
2. Map each source page and shared section to the existing theme patterns and templates.
3. Implement source content and local assets, retaining working WordPress links, forms, and interactions.
4. Compare rendered pages against the reference at corresponding viewport sizes and refine until the layout and styling match.
5. Run relevant checks and report anything that could not be verified.

If the reference project cannot be accessed, pause before making speculative visual changes and request the missing source or screenshots.
