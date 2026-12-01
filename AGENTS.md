# Agent instructions

## Project

This repository is the `Tankless` WordPress block theme. The static website to reproduce is referenced at:

the companion static Tankless reference project

Treat that project as the visual source of truth. Before changing the theme, inspect its pages, styles, fonts, images, and responsive behavior. If the source is unavailable, do not invent missing design details; ask for access or reference screenshots.

## Pixel-accurate implementation

- Preserve the source site's content, layout, typography, colors, spacing, imagery, and responsive behavior as closely as possible.
- Reuse the source assets and fonts where available; do not substitute placeholders or external image URLs when local assets can be used.
- Compare the rendered WordPress page with the source at matching viewport sizes. Check desktop and mobile layouts, and iterate on measurable differences.
- Keep interactions and accessibility intact, including working links, buttons, forms, keyboard focus, and meaningful image alternatives.

## Theme conventions

- Follow the existing WordPress block-theme architecture. Page sections belong in `src/blocks/`, page starter layouts in `patterns/`, theme templates in `templates/`, shared parts in `parts/`, and styles and scripts in `src/` (see `CLAUDE.md`; `assets/tankless/` only serves pages not yet converted).
- Reuse existing Tankless helpers and patterns before adding new ones. Keep PHP compatible with the theme's PHP 8.2 requirement and follow nearby namespacing, escaping, and formatting conventions.
- Keep changes focused. Do not overwrite or revert unrelated work already present in the worktree.
- Update directly related documentation and validate changes with the smallest relevant available check.
