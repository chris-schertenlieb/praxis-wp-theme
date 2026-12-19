# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.4.0] - 2026-12-19

### Added

- Overlay header. A new **Header** section in Appearance → Praxis turns it on (off by default). On pages that open with a full-width Cover, or a full-width Group with a background color, gradient, image or the Inverse style, the header floats over that section, with light or dark text to match. The Sticky header fades into its solid bar as you scroll. Each page and post gets an **Overlay header** switch in a new Header panel in the editor, which also says why the header will or won't overlay. A Post types accordion on the settings page turns it off for whole post types. Filter: `praxis_header_overlay`.
- **Hero** template for pages and posts: a full-width Cover with the featured image and the title, then the content.
- The settings page's sections each save their own settings.
- Support for the free Search with Typesense plugin (CodeManas). Password-protected, private and scheduled posts stay out of the search index, which the plugin's public search key would otherwise expose. Every public post type is offered for indexing, with no code needed. The popup, instant search and autocomplete use the theme's palette, fonts and radii in every style variation. The popup is an accessible modal dialog. The search results page becomes the plugin's instant search, keeping core results for visitors without JavaScript. Filter: `praxis_typesense_search_page`.
- **Recommended plugins** section in Appearance → Praxis: a curated list of plugins for a new site, with each one's status and WordPress.org link. Tick the ones you want, and one click installs and activates them through core's plugins REST endpoint, which respects capabilities and `DISALLOW_FILE_MODS`. Filter: `praxis_recommended_plugins`.
- **Effects** panel in the Styles tab of Groups and Columns, with **Animate on scroll** and (Groups only) **Aurora background** switches, so these effects no longer need class names typed under Advanced. Blocks that already have the `praxis-reveal` or `praxis-aurora` class show the switch on.
- **Plain list** block style for Categories and Latest Posts, used by the footer and sidebar patterns. The `praxis-plain-list` class still works.
- **Designer guide** (`docs/designer-guide.md`) covering everything that can be changed in wp-admin, with no code: style variations and the palette, header and footer designs, the overlay header, pages and patterns, section and block styles, effects, accents, the Praxis blocks and plugins.
- **Getting started** section at the top of Appearance → Praxis: six short steps for a new site, with links to Styles, template parts, Pages and Navigation, and to the designer guide.
- **Primary**, **Surface** and **Tint** section styles for Groups, Columns, Column and Cover, alongside Inverse. They follow the palette in every style variation; Primary also recolors links, buttons, eyebrows, checklist marks and accents so they stay visible. The overlay header treats full-width Groups with them as heroes.
- New patterns: **Related posts** (posts sharing the current post's categories or tags, through a `praxisRelated` flag on the Query block), **Author bio**, **Newsletter** and **Process steps**.
- Single posts end with the Author bio and Related posts. A new **Author** archive template shows the author's biography under the title.
- **Create Block Theme** in the Recommended plugins list, for saving Site Editor changes into theme files or exporting a theme with no code.
- Theme updates from GitHub Releases. The new `Update URI` header in `style.css` and `inc/updates.php` make Dashboard → Updates and Appearance → Themes offer each new release's `praxis-<version>.zip`, with auto-updates, and no plugin. Drafts and pre-releases are skipped. Filter: `praxis_github_updates`.
- CI workflow (`.github/workflows/ci.yml`) that lints and builds the JS and CSS, lints the PHP and runs the unit tests on every push to `main` or a `feature/*` branch and on pull requests.
- PHP unit tests (`composer test`, PHPUnit with Brain Monkey, no WordPress install needed) for overlay header hero detection, heading ids and the Table of Contents list, settings sanitization and the update check.

### Changed

- The editor now looks like the front end for the Sticky header's frosted bar, the header navigation's underline and mobile menu, the Pills tags, plain footer and sidebar lists, the centered header on small screens, the Hero template's solid band, and form fields. Their rules moved from `theme.css` (front end only) into per-block stylesheets in `assets/css/blocks/` and a new `assets/css/elements.css`, which load in the editor too. `theme.css` keeps only front-end page layout. The empty `editor.css` is gone.
- Design values that were fixed in code now come from Styles or settings:
  - The palette has **Info**, **Warning** and **Success** colors, in every style variation, which the Callout's Tip, Warning and Success types use. Edit them in Styles → Colors → Palette. `settings.custom.callout` now points at them.
  - The overlay header's text, button and scrim colors follow the palette's Base and Contrast (swapped when Base is the dark one, as in Dark) instead of fixed white and near-black. A new **Scrim** setting under Appearance → Praxis → Header sets its strength.
  - The Hero template's overlay uses the Contrast color, with Base text, so it follows every style variation.
  - Pill-shaped buttons, badges and avatars in patterns use the Pill radius preset instead of `999px`.
  - With Search with Typesense, the search results page takes its results per page and columns from the template's Query Loop instead of fixed values.
- Sample content and patterns are ready for client sites:
  - The footer's copyright line is bound to a new **Site info** block bindings source (`praxis/site-info`, keys `copyright` and `year`), so its year stays current after the footer is saved in the Site Editor. It no longer says "Built with Praxis".
  - The Pattern demo page is created as a private page and is no longer in the Footer menu.
  - Sample content no longer sets the site tagline.
  - Pattern copy that described the theme (heroes, features, stats, FAQ, calls to action) is now neutral placeholder copy for a small studio.
  - The Block showcase and Style variations showcase patterns move to a new **Praxis: Demo** category and from the Landing page to the Pattern demo page. The Landing page shows the Image and checklist section in their place. The Pattern demo page pattern is no longer offered when creating a new page.

### Fixed

- Per-block accent colors are no longer lost when a post is edited and saved while block accents are turned off. The editor script that registers the `praxisAccent` attribute now always loads, and only shows the Accent color control while accents are on.
- The Search with Typesense integration checks for the plugin's settings methods, not just its class, so a plugin update that renames them turns the integration off instead of breaking search pages. Its popup and filter-panel scripts are now built and linted files (`src/js/typesense-popup.js`, `typesense-facets.js`) instead of inline PHP strings, and still load only where the plugin uses its own scripts.
- Translated attributes in the 404, Sidebar and Post navigation patterns are encoded properly, so a translation with quotes or other special characters can't break the block.
- `inc/plugins.php` and `inc/typesense.php` can no longer be loaded directly.
- The settings page's documentation links point at the installed version's tag instead of `main`, so they never describe unreleased features, and include the new designer guide.
- The settings page shows a notice instead of a blank page when its JavaScript build is missing.
- The theme version is read from the active parent theme's folder, so a renamed Praxis folder keeps its asset cache-busting.
- The FAQ pattern category says it uses the Accordion block, the coding standards check targets WordPress 6.9, and the theme's tags list RTL support, style variations and template editing.

## [0.3.0] - 2026-12-05

### Added

- Release tooling. `npm run release` builds the theme and writes installable `praxis-<version>.zip` and `praxis-child-<version>.zip` files to `dist/`, leaving out whatever each theme's `.distignore` lists. `npm run bump -- <major|minor|patch|x.y.z>` sets the version in both `style.css` headers, both `readme.txt` files, `package.json`, the `.pot` header and this changelog at once. Pushing a `v<version>` tag publishes a GitHub Release with both zips, through a new GitHub Actions workflow.
- Theme screenshots (`screenshot.png`, 1200×900) for the parent and child themes.
- Both `readme.txt` files now cover installation, an FAQ, and credits and licenses for the bundled fonts, images, screenshot and compiled scripts.

- Appearance → Praxis now also lists the sample pages with a button to install or reset them (with a confirmation; same as `wp praxis starter-content --force`), shortcuts to the Site Editor's Styles, Templates, Patterns and Navigation, links to the docs and child theme guide, and the Praxis, child theme and WordPress versions. Each section keeps its own notices, and the Save button sits with the Block accents settings it saves.

- Child theme guide (`praxis-child/README.md`) covering every way to override core and Praxis blocks, templates, parts and patterns, and the order they apply in. `praxis-child/examples/` has a switched-off example of each: restyled Button, Quote and Callout, a Soft button style, a Polaroid image style, a `single.html` with a Table of Contents, a Callout `render.php` with a visible label, and PHP and JS filter examples.
- A child theme's `blocks/<name>/render.php` replaces a dynamic Praxis block's own. Filter: `praxis_block_render_template`.
- `praxis_block_metadata` filter to change a Praxis block's `block.json` (supports, attributes) before registration.
- Per-block CSS in a child theme: `assets/css/blocks/core-<name>.css` and `praxis-<name>.css` load only on pages with that block, after Praxis's own.
- `praxis_starter_pages` filter and `praxis_starter_content_installed` action for the starter content.
- A Hooks reference in the README.

- Font preloading: the regular latin face of the active body and heading fonts is preloaded, following the style variation or fonts picked in Styles. Filter: `praxis_preload_fonts`.
- Form fields (search, comments) use the palette instead of the browser default, so they read well in Dark and other variations.
- A visible focus ring for form fields, checkboxes, menu buttons and other controls not styled by `theme.json`.
- `praxis/languages/praxis.pot` and a `composer make-pot` script (WP-CLI i18n command) to regenerate it. Block editor scripts also load translations from the theme's `languages/` folder.

- **Appearance → Praxis** settings page (admins only), built with `@wordpress/components` and saved through the REST API (`praxis_settings` option).
- Block accents: core blocks take a palette color on their details (quote and pullquote rules, separators, list markers, Checklist marks, table header rules, Details and Accordion toggles, the selected tab, code/preformatted/verse edges, link underlines, Icon, the Note callout and the Table of Contents rule). On by default with Primary; switch it off or change the default color on the settings page. Each supported block can choose its own palette color under Styles → Accent color, and Groups and Columns pass theirs to the blocks inside. Text colors never change. Filters: `praxis_block_accents`, `praxis_accent_blocks`.
- Pattern library under "Praxis: …" inserter categories: Aurora, Centered and Text-and-image heroes; Features grid, Image and checklist, Block showcase (bento grid) and Style variations showcase; Logo wall, Stats and Testimonials; Pricing table; FAQ; Team; Contact details; Banner and Split calls to action; and Latest posts.
- Page patterns (Landing, About, Services and pricing, Contact, Pattern demo) offered when creating a new page, built from the section patterns.
- Starter content now creates a Home page from the Landing page pattern and sets it as the static front page, builds About and Contact from their page patterns, and adds a Blog page as the posts page and a Pattern demo page that previews the Logo wall and Testimonials patterns with placeholder content. It still only runs on empty sites.
- `wp praxis starter-content [--force]` WP-CLI command to install the starter content on demand, or reset the sample pages and menus.
- Block styles: Card (Group, Column) and Eyebrow (Paragraph) as JSON style variations in `styles/blocks/`, and Checklist for the List block.
- `praxis-aurora` (animated glows behind a section) and `praxis-reveal` (fade in on scroll) CSS classes. Both are CSS only and respect reduced motion.
- Details block styling: dividers between items and a plus/cross toggle.
- Table of Contents block (`praxis/table-of-contents`): lists the post's headings, nested, from H2 down to a chosen level, with an optional title and numbered list. Dynamic, so it always matches the post.
- Heading blocks in post content get an `id` generated from their text, unless they have an HTML anchor, so they can be linked to.
- Styling for the core Accordion, Tabs and Icon blocks, to match the Details block and the palette.
- Core Time to Read in the post meta, after the date and author.
- In-page links scroll headings clear of the sticky header.
- Bundled, CC0 illustrations, avatars and logo placeholders in `assets/images/`.
- PHP coding standards tooling (`composer.json`, `phpcs.xml.dist`) using WordPress Coding Standards and PHPCompatibilityWP.
- `CONTRIBUTING.md` and this changelog.
- Committed `package-lock.json` and `composer.lock`.
- Design system in `theme.json`: an 8-color palette (deep teal `#003d3d` primary, lime accent) checked for WCAG AA contrast, a 7-step fluid type scale, a 7-step spacing scale, radius and shadow presets, and styles for buttons, quotes, pullquotes, tables, code, images, captions, separators, navigation, post titles and site titles.
- Self-hosted, OFL-licensed variable fonts in `assets/fonts/` (latin + latin-ext): Space Grotesk and Inter by default, plus Bricolage Grotesque, Figtree, Fraunces and Instrument Sans for the style variations.
- Style variations: Dark, High contrast and Warm, plus color presets (Indigo, Terracotta) and typography presets (Signal, Editorial).
- Per-block stylesheets for core blocks in `assets/css/blocks/core-<block>.css`, loaded only when the block is on the page.
- `home.html` template for the blog index, with a "Latest posts" heading.
- `post-meta` and `comments` template parts, editable in the Site Editor.
- "Pills" block style for Post Terms, used for tags on single posts.
- Previous/next post navigation on single posts.
- Switchable header and footer designs, each a pattern (pick it under Replace in the Site Editor) and a template part: Centered and Minimal headers, Minimal and Columns footers, alongside the existing Classic header and Dark footer.
- "Inverse" section style (`styles/sections/section-inverse.json`) for Group, Columns, Column and Cover blocks.
- Custom templates: Landing (no header or footer), Wide, and With Sidebar, plus a `sidebar` template part with search, recent posts and topics.

### Changed

- The theme's own stylesheets (`theme.css`, `accents.css`, and the child's `style.css`) are printed inline in the head while they're small, instead of as render-blocking files.
- The Quote rule moved from `theme.json` to `assets/css/blocks/core-quote.css` so it sits on the start edge in right-to-left languages. Its color is the new `settings.custom.quote.rule` token, which style variations set; a block accent still overrides it.
- Terracotta color preset: the Accent color is now a light sage (`#9fd3bd`) instead of dark green, like the other palettes' bright accents.

- With block accents on (the default), quote bars, separators, the pullquote top rule and other block details use the accent color (Primary) instead of their previous fixed colors. Turning accents off on Appearance → Praxis restores the previous look.
- Callout block: now holds any blocks instead of a single paragraph, and comes in Note, Tip, Warning and Success types, each with an icon, accent color and a label for screen readers. It's rendered on the server, adds border, typography and shadow settings, and callouts saved by 0.1 are migrated when opened in the editor (until then they still display correctly).
- The FAQ pattern uses the core Accordion block instead of Details.
- Requires WordPress 6.9 (for the core Accordion and Time to Read blocks); tested up to 7.1.
- Single, page and "Page (No Title)" templates: post content is now full width with its own constrained layout, so wide and full-width blocks inside a post break out of the text column.
- Single posts: category label above the title, date and author meta, wide 16:9 featured image, and comments with avatars. Comments fill whatever column they're in, so they line up in the Wide and With Sidebar templates.
- Blog, archive and index templates show posts as a responsive card grid; archives get a header with the term description.
- Search shows a compact results list with an empty-state message; the 404 page gets a larger heading, search and a link home.
- The dark footer uses the Inverse section style instead of fixed palette colors. The Dark variation recolors it, so its footer is no longer a light band with near-invisible labels.
- Redesigned header: sticky, frosted-glass bar with bold site title, centered navigation with an animated underline, a pill "Get in touch" button, and a large-type mobile menu. Stickiness is a "Sticky header" group block style, so it can be switched off in the Site Editor.
- Redesigned footer: dark band with a call-to-action headline, link and social columns, and a bottom bar with copyright and a back-to-top link.
- Buttons get a hover/focus color in `theme.json`.
- Font family presets now use role slugs (`heading`, `body`, `monospace`) instead of `system-sans`/`system-mono`, so variations can swap fonts without touching block styles.
- `theme.css` uses `theme.json` custom tokens for transitions instead of hardcoded values.
- `npm run lint:css` also checks `assets/css/`.

### Fixed

- Focus rings on Inverse sections were nearly invisible (Primary on a near-black background, 1.6:1). Links and buttons there now get a light ring, in every variation.
- Terracotta: buttons and link hovers on Inverse sections were dark on dark (2.3:1).
- Search template: the search label and button text were hard-coded in English; they now use core's translated defaults.
- The navigation underline grows from the right in right-to-left languages.

- The "Border" palette color (slug `border`) generated a `.has-border-color` text-color class that clashes with the class core adds to any block with a custom border color, so those blocks got pale text. The slug is now `line` ("Line"). Sites that used `var(--wp--preset--color--border)` in custom CSS need to switch to `--line`.
- Outline buttons on Inverse sections were nearly invisible; they now follow the section's text color.
- Warm variation: buttons on Inverse sections used dark text on a dark green background. They now use the primary color.
- The header's "Get in touch" button and the post meta separator saved markup the editor had to migrate on load ("block contains unexpected content" risk).
- No strip of background between the header and a page that opens with a full-width section, or between a closing full-width section and the footer.
- Stray separator line in the footer.
- Footer no longer stops partway up the screen on short pages.

### Removed

- `@wordpress/env` (`.wp-env.json`, `env:start`/`env:stop` scripts). Preview the themes by mounting them into any local WordPress site; the README has a Lando example.

### Fixed

- Pinned TypeScript to 5.x so `npm run lint` works; TypeScript 7 is incompatible with the ESLint setup in `@wordpress/scripts`.

## [0.1.0]

### Added

- Praxis parent block theme: `theme.json`, templates, header/footer template parts, patterns and starter content.
- `praxis/callout` custom block.
- Praxis Child starter theme.
- npm workspace with `@wordpress/scripts` build and `@wordpress/env` local environment.

[Unreleased]: https://github.com/chris-schertenlieb/praxis-wp-theme/compare/v0.4.0...HEAD
[0.4.0]: https://github.com/chris-schertenlieb/praxis-wp-theme/compare/v0.3.0...v0.4.0
[0.3.0]: https://github.com/chris-schertenlieb/praxis-wp-theme/releases/tag/v0.3.0
[0.1.0]: https://github.com/chris-schertenlieb/praxis-wp-theme/releases/tag/v0.1.0
