# Tankless theme

A WordPress block theme. It has no `header.php` or `footer.php`.

## Where each part of a page comes from

| Output | Source |
| --- | --- |
| `<!DOCTYPE>`, `<html>`, `<head>`, `<body>` | WordPress core, `wp-includes/template-canvas.php` |
| `<header>` | `parts/header.html`, which loads `patterns/tk-header.php` |
| `<main>` | The page's template in `templates/` |
| `<footer>` | `parts/footer.html`, which loads `patterns/tk-footer.php` |

The two files in `parts/` hold one line each, pointing to a PHP pattern, because an `.html` file cannot run the PHP that
builds the logo and menu addresses.

To see the header or footer as blocks, open **Appearance → Editor → Patterns** and choose it under **Template Parts**.
A change saved there is stored in the database and replaces the theme file's version.

## Dark and light mode

The site opens in dark mode. Visitors can switch to light with the button in the footer, and their browser remembers
the choice. To keep every page dark for everyone, untick **Appearance → Theme Settings → Let visitors switch to light
mode**. If the host caches pages, clear the cache after changing it.

## Adding tracking scripts

WordPress core calls three hooks on every page. Use a plugin that writes to them; no theme file needs editing.

| Where the script must go | Hook | Position in the page |
| --- | --- | --- |
| Head | `wp_head` | Inside `<head>` |
| Body (for example the Google Tag Manager `<noscript>` code) | `wp_body_open` | Right after `<body>` |
| Footer | `wp_footer` | Before `</body>` |

- For any script: a header and footer script plugin, such as WPCode, which has Header, Body and Footer boxes.
- For Google Analytics or Tag Manager: Google's Site Kit plugin or the same script plugin. Use one of them, not both, or
  visits are counted twice.

Do not paste scripts into `parts/` or `patterns/` through the Theme File Editor. Those files are inside `<body>`, so the
script would not reach `<head>`, and a theme update would overwrite it.
