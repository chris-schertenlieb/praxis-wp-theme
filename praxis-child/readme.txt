=== Praxis Child ===
Contributors: chrisschertenlieb
Requires at least: 6.9
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.4.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Starter child theme for Praxis.

== Description ==

Override anything from the parent theme by adding a file with the same path:

* theme.json            - merged on top of the parent's theme.json
* templates/            - full-page templates (e.g. templates/single.html)
* parts/                - template parts (e.g. parts/header.html)
* patterns/             - block patterns; a pattern with a parent's slug replaces it
* styles/               - style variations, and block styles in styles/blocks/
* assets/css/blocks/    - per-block CSS (core-<block>.css, praxis-<block>.css)
* blocks/<name>/render.php - your own markup for a dynamic Praxis block

The examples/ folder holds a working example of each, switched off. README.md
explains every mechanism and the order in which they apply.

Requires the Praxis parent theme to be installed.

== Installation ==

1. Install the parent first: upload praxis-x.y.z.zip under
   Appearance → Themes → Add New → Upload Theme (no need to activate it).
2. Upload praxis-child-x.y.z.zip the same way and activate Praxis Child.

== Changelog ==

= 0.4.0 =
* Released 2026-12-19. Full notes: https://github.com/chris-schertenlieb/praxis-wp-theme/blob/v0.4.0/CHANGELOG.md

= 0.3.0 =
* Released 2026-12-05. Full notes: https://github.com/chris-schertenlieb/praxis-wp-theme/blob/v0.3.0/CHANGELOG.md

= 0.1.0 =
* Initial starter child theme.

Full release notes are in CHANGELOG.md: https://github.com/chris-schertenlieb/praxis-wp-theme/blob/main/CHANGELOG.md

== Copyright ==

Praxis Child WordPress Theme, (C) 2026 Chris Schertenlieb
Praxis Child is distributed under the terms of the GNU GPL v2 or later.

== Resources ==

screenshot.png shows the Praxis Landing page pattern, (C) 2026 Chris Schertenlieb, CC0.
