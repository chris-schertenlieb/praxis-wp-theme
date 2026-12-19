=== Praxis ===
Contributors: chrisschertenlieb
Requires at least: 6.9
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.4.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An open source block theme built on Gutenberg, with a pattern library, style variations and two custom blocks.

== Description ==

Praxis is a block theme: layout, templates and styles are all edited in the Site Editor (Appearance → Editor), so a site can be restyled without code.

* Design system in theme.json: an AA-checked color palette, fluid type and spacing scales, and self-hosted fonts.
* Style variations: Dark, High contrast and Warm, plus Indigo and Terracotta color presets and Signal and Editorial font pairings.
* Templates for posts, pages, archives, search and 404, plus Page (No Title), Landing (No Header or Footer), Wide and With Sidebar.
* Switchable header and footer designs, and an Inverse section style for dark bands.
* A pattern library under the "Praxis: …" inserter categories (heroes, features, social proof, pricing, FAQ, team, contact, calls to action, latest posts) and page patterns for new pages.
* Custom blocks: Callout (Note, Tip, Warning and Success) and Table of Contents.
* Appearance → Praxis: block accent colors, sample content install and reset, and shortcuts into the Site Editor.
* Accessible (WCAG 2.2 AA in every style variation), translation ready and right-to-left ready.

On an empty site, activating Praxis creates a Home page from the Landing pattern, About, Contact and Blog pages, and the menus. Existing sites are left alone; install the sample pages from Appearance → Praxis or with `wp praxis starter-content`.

A starter child theme, Praxis Child, is available as a separate download from the same release.

== Installation ==

1. In your admin panel, go to Appearance → Themes and click Add New.
2. Click Upload Theme and choose praxis-x.y.z.zip, then click Install Now.
3. Click Activate.
4. Optional: install praxis-child-x.y.z.zip the same way and activate it instead, to keep your own changes separate from Praxis updates.

== Frequently Asked Questions ==

= Where are the theme settings? =

Styles, templates and patterns are in Appearance → Editor. Block accent colors and the sample pages are in Appearance → Praxis.

= How do I override a template or block in a child theme? =

The Praxis Child download includes README.md and an examples/ folder covering every override, from theme.json and templates to a dynamic block's render.php.

= Where is the source code? =

On GitHub: https://github.com/chris-schertenlieb/praxis-wp-theme. The custom blocks are in praxis/src/ there; this zip contains the compiled build/.

== Changelog ==

= 0.4.0 =
* Released 2026-12-19. Full notes: https://github.com/chris-schertenlieb/praxis-wp-theme/blob/v0.4.0/CHANGELOG.md

= 0.3.0 =
* Released 2026-12-05. Full notes: https://github.com/chris-schertenlieb/praxis-wp-theme/blob/v0.3.0/CHANGELOG.md

= 0.1.0 =
* Initial scaffolding.

Full release notes are in CHANGELOG.md: https://github.com/chris-schertenlieb/praxis-wp-theme/blob/main/CHANGELOG.md

== Copyright ==

Praxis WordPress Theme, (C) 2026 Chris Schertenlieb
Praxis is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

Fonts are bundled from Fontsource (https://fontsource.org) as WOFF2 files and licensed under the SIL Open Font License 1.1 (https://openfontlicense.org). Each font folder in assets/fonts/ includes its license.

* Space Grotesk, (C) 2020 The Space Grotesk Project Authors
* Inter, (C) 2016 The Inter Project Authors
* Bricolage Grotesque, (C) 2022 The Bricolage Grotesque Project Authors
* Figtree, (C) 2022 The Figtree Project Authors
* Fraunces, (C) 2020 The Fraunces Project Authors
* Instrument Sans, (C) 2022 The Instrument Sans Project Authors

Images in assets/images/ (illustrations, avatars and logo placeholders) were made for Praxis and are released under CC0 (https://creativecommons.org/publicdomain/zero/1.0/). The people they show are fictional.

screenshot.png shows Praxis's own Landing page pattern with those images, (C) 2026 Chris Schertenlieb, CC0.

The compiled scripts in build/ include @wordpress/icons (https://github.com/WordPress/gutenberg), (C) the WordPress contributors, GPLv2 or later.
