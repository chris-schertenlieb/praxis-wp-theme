=== Praxis Child ===
Requires at least: 6.9
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.0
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
