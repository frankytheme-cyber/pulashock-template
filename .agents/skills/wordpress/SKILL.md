---
name: wordpress
description: Work on this repository's WordPress installation and its themeshock block theme, especially templates, patterns, theme.json, PHP, CSS, and frontend behavior.
metadata:
  short-description: Maintain the Pulashock WordPress block theme
---

# WordPress project guidance

Use this skill for changes to the WordPress site or `wp-content/themes/themeshock/`. This repository is a WordPress Full Site Editing block theme for an Italian Hi-Fi and music review magazine.

For block-theme creation and maintenance workflows, also follow the official WordPress `wp-block-themes` skill in `.agents/skills/wp-block-themes/SKILL.md`; its `wp-project-triage` dependency is installed beside it. The upstream skill currently declares WordPress 7.0+ compatibility, while this project targets WordPress 6.7+ and PHP 7.4+. Treat 6.7 as the project constraint and verify every feature against that baseline before using it. The upstream skill files are kept as published; project-specific constraints are recorded here.

## Project facts

- Theme path: `wp-content/themes/themeshock/`.
- The site uses a block theme: HTML block templates in `templates/`, reusable template parts in `parts/`, PHP block patterns in `patterns/`, and global design configuration in `theme.json`.
- The theme currently targets WordPress 6.7+ and PHP 7.4+. Preserve compatibility unless the user asks to change the support target.
- There is no build step. Custom CSS and JavaScript are vanilla and enqueued by `functions.php`.
- `assets/css/pulashock.css` contains custom styling; `assets/js/pulashock.js` implements `PulashockSlider` and `PulashockCarousel`.
- `functions.php` registers the `recensioni` custom post type and owns enqueueing and SEO/structured-data behavior.
- Homepage composition in `templates/home.html`: header, hero slider, intro, latest posts, reviews carousel, footer.

## Local conventions

- Use the `--pls-` prefix for custom properties. Existing design tokens are in `theme.json`; retain their names and visual intent.
- Name custom classes `.pulashock-{component}` and `.pulashock-{component}-{element}`. Existing state classes include `.is-active`, `.is-scrolled`, and `.is-dragging`.
- Keep sharp corners (`--pls-radius: 0`) consistent with the current design.
- Reuse core blocks and theme facilities where they fit. Put global editor/front-end settings and shared block styling in `theme.json`; use CSS for behavior or presentation that the theme JSON system cannot express cleanly.
- Preserve block markup validity in `.html` templates and PHP patterns. Keep pattern registrations and pattern content consistent.
- Use WordPress APIs and escaping appropriate to output context in PHP (`esc_html`, `esc_attr`, `esc_url`, etc.); sanitize and validate input before using it. Use capabilities and nonces for privileged actions when adding admin mutations.
- Enqueue assets through WordPress rather than hardcoding script or stylesheet tags. Avoid adding dependencies or a build pipeline without a clear request and project need.
- Avoid editing WordPress core or bundled third-party plugin files for theme behavior.

## Implementation workflow

1. Inspect the relevant theme files and nearby patterns before changing behavior. Treat existing templates, styles, and user-authored Site Editor content as related inputs; avoid broad rewrites for a narrow request.
2. For `theme.json`, check the file's declared schema/version and the supported WordPress target before using a setting. Prefer the matching schema URL (`https://schemas.wp.org/wp/6.7/theme.json` for the current 6.7 target) and verify newer features against the official handbook when necessary.
3. For block markup, templates, patterns, and APIs whose behavior may vary by WordPress release, consult current official WordPress developer documentation instead of assuming newer features work on the stated baseline.
4. Make the smallest coherent changes across PHP, block markup, CSS, and JavaScript. Keep accessible names and keyboard behavior for interactive controls, including carousel navigation.
5. Do not run tests or verification commands unless the user asks to test or verify. If asked, use checks available in this repository and report exactly what ran.

## Official references

- [Block theme handbook](https://developer.wordpress.org/themes/)
- [Global settings and styles / theme.json](https://developer.wordpress.org/themes/global-settings-and-styles/)
- [Theme structure](https://developer.wordpress.org/themes/core-concepts/theme-structure/)
- [Block patterns](https://developer.wordpress.org/themes/patterns/)
