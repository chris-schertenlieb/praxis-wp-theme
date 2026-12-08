# praxis-wp-theme

Open source WordPress block theme. Built entirely on Gutenberg (Full Site Editing) with a set of custom blocks.

**Designing a site with Praxis?** Read the [designer guide](docs/designer-guide.md): it covers everything you can change in wp-admin, with no code. This README is for developers.

## Repository layout

```
praxis/         Parent block theme (templates, theme.json, custom blocks)
praxis-child/   Starter child theme for site-specific customisation
docs/           Designer guide
tests/php/      PHP unit tests
```

## Requirements

- WordPress 6.9+
- PHP 7.4+
- Node.js 20+ (for building custom blocks)

## Getting started

```bash
npm install          # installs root + praxis workspace deps
npm run build        # builds custom blocks into praxis/build/
npm run start        # watch mode while developing blocks
npm run start:js --workspace=praxis  # watch the settings page and editor scripts
npm run lint         # lint block JS + SCSS
composer lint        # lint PHP (after `composer install`)
composer test        # PHP unit tests (PHPUnit + Brain Monkey, no WordPress needed)
```

See [CONTRIBUTING.md](CONTRIBUTING.md) for coding standards and the PR workflow.

### Local WordPress

Any local WordPress install works. Point its `wp-content/themes/praxis` and `wp-content/themes/praxis-child` at the two folders in this repo, so edits show up on reload with nothing to copy. With [Lando](https://lando.dev/), from a site that sits next to this repo:

```yaml
# .lando.yml
services:
  appserver:
    overrides:
      volumes:
        - ../praxis-wp-theme/praxis:/app/wp-content/themes/praxis
        - ../praxis-wp-theme/praxis-child:/app/wp-content/themes/praxis-child
```

Run `lando rebuild -y`, then activate **Praxis Child** (or **Praxis**) under Appearance → Themes. Run `npm run build`, or keep `npm run start` running, so custom block changes are compiled.

## Header, footer & sample content

The header and footer are template parts (`praxis/parts/`) that load the `praxis/header` and `praxis/footer` patterns, so they are fully editable in **Appearance → Editor → Patterns → Template Parts**.

### Switching header and footer designs

Praxis ships several designs for each:

| Header | Footer |
|---|---|
| Classic: logo, centered menu, call to action | Dark: call-to-action band with link and social columns |
| Centered: logo and title above the menu | Minimal: one row with title, menu and copyright |
| Minimal: title and a full-screen menu button | Columns: pages, topics and recent posts |

To switch, open a template in **Appearance → Editor**, select the header or footer, and pick a design from the block's sidebar or the **Replace** option in its toolbar. Each design is also a template part (`header-centered`, `footer-columns` and so on), so different templates can use different headers or footers.

To make your own, go to **Appearance → Editor → Patterns → Template Parts → Add new**, choose the Header or Footer area, and build it from blocks. It then appears alongside the built-in designs.

### Page templates

Besides the default templates, pages and posts can pick one of these in the editor's **Template** panel:

- **Page (No Title)**: the default page without its title.
- **Hero**: opens with a full-width Cover showing the featured image (a solid band in the palette's Contrast color without one) and the title, then the content. Made for the overlay header.
- **Landing (No Header or Footer)**: just the content, for pages that bring their own hero and call to action.
- **Wide**: the content column widens to the theme's wide size.
- **With Sidebar**: content beside a sidebar (search, recent posts, topics). The sidebar is its own template part, so it can be edited in the Site Editor.

Single posts end with an **Author bio** (photo, name and biography from the author's profile) and **Related posts**: three posts that share the post's categories, or its tags when it only has the default category. Related posts come from a Query block with the `praxisRelated` flag in its query, which `praxis/inc/blocks.php` turns into the related query; insert the Related posts pattern to use it elsewhere. Author archives (`author.html`) show the author's biography under the title.

The dark footer band is the **Inverse** section style (`praxis/styles/sections/section-inverse.json`). Apply it to any Group, Columns or Cover block from the block's Styles panel, and style variations such as Dark recolor it automatically. Three more section styles follow the palette the same way: **Surface** and **Tint** (the Surface and Secondary colors, for soft bands) and **Primary** (the brand color, with Base text, links and buttons).

When the theme is activated on an empty site, `praxis/inc/starter-content.php` runs once and creates:

- A **Home** page built from the Landing page pattern, set as the static front page
- **About** and **Contact** pages built from their page patterns, and an empty **Blog** page set as the posts page
- A private **Pattern demo** page, visible only to logged-in editors, that previews the Logo wall, Testimonials, Block showcase and Style variations patterns with placeholder content, so the real-looking pages don't show made-up logos, quotes or theme showcases
- **Primary** and **Footer** Navigation menus, used by the header and footer

It never runs on a site that already has content, menus or a static front page. All sample posts carry the `_praxis_sample_content` meta key so they can be found and removed later. To turn this off:

```php
add_filter( 'praxis_install_sample_content', '__return_false' );
```

To install it on demand, for example on a development site that isn't empty, use WP-CLI:

```bash
wp praxis starter-content                # same rules as activation
wp praxis starter-content --force --yes  # install anyway, or reset the sample pages
```

`--force` reuses the sample pages and menus if they still exist, resets their content to the theme's current patterns, and makes Home the front page. It doesn't touch anything else.

## Patterns

Praxis ships a pattern library under **Praxis: …** categories in the inserter (each pattern also appears in the matching core category):

| Category | Patterns |
|---|---|
| Heroes | Centered, Aurora (dark, animated glows), Text and image |
| Features | Features grid, Image and checklist, Process steps |
| Social proof | Logo wall, Stats, Testimonials |
| Pricing, FAQ, Team, Contact | Pricing table, FAQ (core Accordion block), Team grid, Contact details |
| Calls to action | Banner, Split, Newsletter |
| Posts | Latest posts, Related posts, Author bio |
| Pages | Landing, About, Services and pricing, Contact |
| Demo | Block showcase (bento grid), Style variations showcase, Pattern demo page: showcases of the theme itself, for exploring Praxis rather than client pages |

Page patterns appear in the **Choose a pattern** dialog when you add a new page. They're built from the section patterns, so every section can also be inserted on its own. Use them with the **Page (No Title)** template so the page opens with its hero. Images are bundled in `praxis/assets/images/`. The Logo wall and Testimonials patterns ship with obvious placeholders ("LOGO" boxes, "Customer name"); the Team pattern's people are fictional. All copy is neutral placeholder text for a small studio, to be replaced. The footer patterns' copyright line ("© 2026 Site name") is bound to the **Site info** block bindings source, so its year stays current; it can also be connected to any Paragraph or Heading from the editor's Attributes panel. Replace it with a plain Paragraph to write your own line.

### Styles used by the patterns

- **Card** (Group, Column) and **Eyebrow** (Paragraph) block styles, defined as JSON in `praxis/styles/blocks/` so they can be restyled in **Styles → Blocks**.
- **Checklist** block style for the List block, and **Plain list** for Categories and Latest Posts (no bullets, tight spacing).
- An **Effects** panel in the Styles tab of Groups and Columns:
  - **Animate on scroll** (Groups and Columns): the contents fade and rise in as they scroll into view on the published site. This is pure CSS and only runs in browsers that support scroll-driven animations.
  - **Aurora background** (Groups): slowly drifting color glows and a faint grid. Made for full-width sections with the Inverse section style.

  Both stop moving for visitors who prefer reduced motion. The switches add the `praxis-reveal` and `praxis-aurora` classes, so typing those under Advanced → Additional CSS class(es) still works.

## Theme settings & block accents

**Appearance → Praxis** (administrators only) holds the theme behaviour that has no home in the Site Editor. Design stays in **Styles**. The page has seven sections:

- **Getting started:** six short steps for a new site, with links, and a link to the [designer guide](docs/designer-guide.md).
- **Block accents:** see below.
- **Header:** the overlay header, see below.
- **Sample content:** lists the sample pages that still exist, with view and edit links, and has a button to install or reset them. Resetting does the same as `wp praxis starter-content --force`: the sample pages and menus go back to the theme's current patterns (edits to them are lost), missing ones are recreated and Home becomes the front page. Nothing else on the site changes. It asks for confirmation first.
- **Recommended plugins:** see below.
- **Site Editor and docs:** shortcuts to Styles, Templates, Patterns and Navigation, plus links to the designer guide, this README and the [child theme guide](praxis-child/README.md), all for the installed version's tag.
- **Versions:** Praxis, the active child theme (if any) and WordPress.

### Block accents

With **Add accent colors to core blocks** on (the default), core blocks pick up a palette color in their details:

- quote and pullquote rules, separators, list bullets and numbers, Checklist marks
- table header rules, Details and Accordion toggles, the selected tab
- an edge on Code, Preformatted and Verse blocks, and link underlines in running text
- Icon blocks, the Note callout and the Table of Contents rule

Text colors never change, so readability doesn't depend on the accent. The **Default accent color** on the settings page picks the color (Primary to start). Every supported block also gets an **Accent color** setting in the editor (block settings → Styles) to choose its own palette color. Set it on a Group, Columns or Column and every block inside inherits it. On dark Inverse sections the accent switches to a lighter blend of the palette's Accent color, so it stays visible.

Turn accents off and blocks go back to the theme's plain styling; per-block choices are kept but ignored until you turn accents back on. Block choices are stored only in the block's settings, never in its HTML, so content stays valid if you switch themes.

For developers: everything reads the `--praxis-accent` CSS custom property (`praxis/inc/accents.php`, `praxis/assets/css/accents.css`). Filters: `praxis_block_accents` (bool, on/off) and `praxis_accent_blocks` (the block names that get the setting).

### Overlay header

Turn on **Overlay the header on pages that open with a hero** (off by default) and the header floats on top of a page's opening section instead of sitting above it. There's nothing else to set up, with any header design: the theme looks at what each page opens with and decides.

- **What counts as a hero:** a full-width Cover, or a full-width Group with a background color, gradient or image, or a section style (Inverse, Primary, Surface, Tint). The template's opening block is checked first; the Hero template, for example, opens with its Cover. When the template starts with the post content, as Page (No Title) does, the post's first block decides. Empty paragraphs are skipped, and plain wrapper Groups and patterns are looked inside. Templates that open with the title, like the default Page and Single templates, keep the normal header.
- **Light or dark text:** the header's text and button follow the hero. A dark Cover, a dark background or the Inverse style gives light text; a light Cover or background gives dark text. Header colors come from the palette's Base and Contrast, whichever reads on the hero. A soft scrim behind the header keeps it readable over busy images; set its strength (None, Light, Normal, Strong) under Appearance → Praxis → Header.
- **Sticky header style:** the header starts transparent over the hero and fades into its normal frosted bar over the first 40% of the screen. Browsers without scroll-driven animations get a header that scrolls away instead, never a transparent one over the page content.
- **Per page:** every page and post gets a **Header** panel in the editor's sidebar with an **Overlay header** switch (on by default) and a note saying what will happen and why, for example "make the first block a full-width Cover…". If the overlay doesn't suit a page, turn the switch off or change the first block.
- **Per post type:** the **Post types** list under the setting covers every public post type, all ticked to start. Untick one to keep the normal header on all of its posts and hide the switch from its editor.

While the setting is off, the editor panel is hidden. Contrast over photos depends on the photo: the scrim helps, but check busy or mid-tone images, or raise the Cover's overlay opacity.

For developers: the body gets `has-overlay-header` plus `has-overlay-header--dark` or `--light` (`praxis/inc/overlay-header.php`, the overlay section at the end of `praxis/assets/css/theme.css`). The per-post switch is the `praxis_header_overlay` post meta (boolean, default `true`, in the REST API). The `praxis_header_overlay` filter has the final say for each page view.

### Recommended plugins

A curated list of plugins to set up a new site with: spam protection, cookie consent, forms, redirects, search, image optimization, an activity log, an announcement bar, security, email delivery, post duplication and SEO. Praxis isn't affiliated with any of them, and none is required. Each row shows a short description, a WordPress.org link and the plugin's status (Not installed, Installed but not active, or Active). Tick the ones you want and click **Install & activate selected**. They're installed from WordPress.org and activated one at a time, with progress and any error shown on each row. Nothing is installed until you click.

It uses core's plugins REST endpoint (`/wp/v2/plugins`), so core's rules apply:
- Installing needs the `install_plugins` capability. With only `activate_plugins`, installed plugins can still be activated.
- With `DISALLOW_FILE_MODS`, the section explains why installing is off.

Praxis Environment Indicator shows as "Coming soon" until it's published. Child themes can add, remove or change plugins with the `praxis_recommended_plugins` filter (`praxis/inc/plugins.php`).

## Custom blocks

Praxis adds blocks only where core falls short, under the **Praxis** inserter category:

| Block | What it does |
|---|---|
| **Callout** | Highlights a Note, Tip, Warning or Success message. Holds any blocks; switch the type from the block card in the sidebar. Each type has its own icon and accent color, and screen readers hear the type ("Warning:") first. Note uses Primary; Tip, Warning and Success use the **Info**, **Warning** and **Success** palette colors, so change them in Styles → Colors → Palette, per style variation. |
| **Table of Contents** | Lists the post's headings (H2 down to a level you choose, nested), linking to each one. Shows nothing until the post has two headings to list. |

Heading blocks in post content get an `id` generated from their text (`inc/headings.php`), unless you've set an HTML anchor, so the Table of Contents and shared links can point at them.

Core blocks cover the rest. Accordion, Tabs, Icon and Time to Read (shown in the post meta) are styled to match in `theme.json` and `praxis/assets/css/blocks/`.

Blocks live in `praxis/src/blocks/<block-name>/` and are auto-registered from the compiled `praxis/build/blocks/` directory via a block manifest. Dynamic blocks render with a `render.php` next to their `block.json`. To add a block, create a new folder alongside `callout/` with a `block.json` and rebuild.

## Search with Typesense

Praxis doesn't ship its own search engine. For fast, typo-tolerant search with filters, install the free [Search with Typesense](https://wordpress.org/plugins/search-with-typesense/) plugin by CodeManas. Praxis detects it and fits it into the theme. Without the plugin, core search works as before.

Setup, all in wp-admin under **Typesense**:

1. **Settings:** enter your Typesense server's protocol, host and port, plus two API keys: the **admin key** and a **search-only key**. The search key is printed in every page, so never paste the admin key into the search-key field. Create a search-only key with the `documents:search` action in Typesense Cloud or the Typesense API.
2. **Search config:** tick the post types to index. Praxis lists every public post type here, custom ones included. Then index each one. Taxonomies and custom fields of custom post types still need the plugin's own filters.
3. Pick **Instant search** (a popup that opens when a Search block is clicked) or **Autocomplete** (suggestions under each Search block). **Appearance → Customize → Typesense Search** picks which post types the popup searches.

What Praxis adjusts:

- **Privacy:** the plugin indexes password-protected posts in full and keeps posts made private in the index, and anyone can query the index with the public search key. Praxis keeps password-protected, private and scheduled posts out of it, both on save and during bulk indexing (the settings screen and `wp typesense index`). If you indexed before activating Praxis, delete and re-index each post type once.
- **Look:** the popup, instant search and autocomplete use the theme's palette, fonts and radii, so they follow Styles and every style variation (`praxis/assets/css/typesense.css`).
- **Accessibility:** the popup is a modal dialog that keeps focus inside and returns it on close, and the filter panels' collapse buttons are named.
- **Search results page:** the results become the plugin's instant search, prefilled with the visitor's query, with post-type tabs, filters and sorting. Everything else in the Search template stays as designed in the Site Editor: the heading, the layout and width, spacing, and any blocks you add. Inside the Group with the `praxis-search` class, Praxis swaps only the first Query Loop (the results) for instant search. The Search block is kept only for visitors without JavaScript, because instant search brings its own search box. Core's results are kept for them too. Results per page and columns follow that Query Loop: its own items per page (or Settings → Reading when it inherits the query) and its Post Template's grid columns. Remove the class (Advanced → Additional CSS class(es)) to keep core search, or use the `praxis_typesense_search_page` filter.

Collection names are the post type slugs (`post`, `page`, …). If several sites share one Typesense server, give each its own server or cluster, or rename collections with the plugin's `cm_typesense_schema` filter.

The code is `praxis/inc/typesense.php`. Each part uses the plugin's own filters or checks the plugin is set up first, so nothing runs without it.

## Child themes

Build sites on **Praxis Child** (`praxis-child/`) rather than editing Praxis, so Praxis can be updated. The child can restyle any core or Praxis block, replace templates, parts and patterns, add block styles, and even replace a Praxis block's `render.php`, all without a build step. [praxis-child/README.md](praxis-child/README.md) explains each mechanism and the order in which they apply, and `praxis-child/examples/` has a working, switched-off example of each.

The child theme is distributed as its own zip, because WordPress installs one theme per uploaded zip.

## Hooks

Filters:

| Filter | Value | Use it to |
|---|---|---|
| `praxis_install_sample_content` | `bool` | Turn the starter content on or off (default: only on an empty site) |
| `praxis_starter_pages` | `array` of pages keyed by name, each with `title` and `pattern` | Drop, rename or rebuild the starter pages |
| `praxis_block_accents` | `bool` | Force block accents on or off, whatever the settings page says |
| `praxis_accent_blocks` | `string[]` block names | Choose which blocks get the Accent color setting |
| `praxis_header_overlay` | `'dark'`, `'light'` or `null`, plus the `WP_Post` (or `null`) | Force the overlay header on (`'dark'`: light text, `'light'`: dark text) or off (`null`) for a page view |
| `praxis_recommended_plugins` | `array[]` plugins, each with `slug` (WordPress.org), `name`, `description` and optional `coming_soon` | Add, remove or reword the Recommended plugins on Appearance → Praxis (a plugin without a slug shows as "Coming soon") |
| `praxis_typesense_search_page` | `bool` | Turn off Typesense instant search on the search results page (default: on when Search with Typesense is set up) |
| `praxis_preload_fonts` | `string[]` font URLs | Change the preloaded fonts (empty array: no preloading) |
| `praxis_block_metadata` | `array` block.json data, plus the block name | Change a Praxis block's supports or attributes before it's registered |
| `praxis_block_render_template` | `string` path (`''` = the block's own), plus the block name | Render a dynamic Praxis block from another `render.php` (a child theme's `blocks/<name>/render.php` is picked up without it) |
| `praxis_github_updates` | `bool` | Stop the theme checking GitHub Releases for updates (default: on) |

Actions:

| Action | Arguments | Fires |
|---|---|---|
| `praxis_starter_content_installed` | `$starter` (IDs of the sample pages and menus), `$reset` | After the starter content is installed or reset, e.g. to add your own sample content |

Core's hooks work as usual, for example `render_block_praxis/callout` to tweak the Callout's HTML.

## Accessibility, performance & translations

- **Accessibility:** aims for WCAG 2.2 AA in every style variation and color preset: text and focus rings meet contrast on light and Inverse sections, every interactive element has a visible keyboard focus ring, form fields follow the palette, and motion stops when visitors ask for reduced motion. Core adds the "Skip to content" link, which jumps to each template's `main`.
- **Performance:** CSS loads per block, and the theme's own small stylesheets are printed inline instead of as render-blocking files (core's `styles_inline_size_limit` decides how much). The regular latin face of the active body and heading fonts is preloaded. Change that list with the `praxis_preload_fonts` filter (an array of font URLs; return an empty array to turn preloading off).
- **Translations:** strings use the `praxis` text domain, and `praxis/languages/praxis.pot` is the template. Translations in `praxis/languages/` are used for PHP, `theme.json`, patterns and the block editor scripts. Right-to-left languages are supported.

## Releasing

Each release ships two installable zips, attached to a [GitHub Release](https://github.com/chris-schertenlieb/praxis-wp-theme/releases): `praxis-<version>.zip` and `praxis-child-<version>.zip`. They're separate because WordPress installs one theme per uploaded zip.

```bash
npm run release      # build, then write both zips to dist/
npm run zip          # zips only, from the current praxis/build/
npm run bump -- minor   # or major, patch, or an exact version such as 0.3.0
```

- **What goes in a zip:** everything in the theme folder except what its `.distignore` lists (gitignore syntax; `wp dist-archive` reads the same file). The parent ships the compiled `build/` but not `src/`, `node_modules/` or `package.json`. The child ships its `README.md` and `examples/`. `npm run zip` refuses to run without a build, or when the two themes' versions differ.
- **Versions:** `npm run bump` updates every place the version is written, so they never disagree: the `Version` header in both `style.css` files, `Stable tag` and a changelog entry in both `readme.txt` files, `praxis/package.json` and its `package-lock.json` entry, and the `.pot` header. In `CHANGELOG.md` it turns **Unreleased** into the new version, dated today, and updates the links at the bottom. It only edits files, so review the diff and commit it yourself.
- **Publishing:** push a tag that matches the version (`git tag v0.3.0`, then `git push origin v0.3.0`). The [Release workflow](.github/workflows/release.yml) checks that the tag matches both `style.css` headers, runs `npm ci`, lint and `npm run release`, and publishes a GitHub Release with both zips and that version's `CHANGELOG.md` section as its notes. Tags with a suffix (`v1.0.0-rc.1`) are published as pre-releases.

To check a zip before you tag, install it on a test site from **Appearance → Themes → Add New → Upload Theme**.

### Updates on client sites

Sites running Praxis get updates from GitHub Releases like any other theme: **Dashboard → Updates** and **Appearance → Themes** show "Update available", and the theme's auto-update switch works. No plugin is needed.

- **How:** the `Update URI` header in `praxis/style.css` tells WordPress the theme isn't from WordPress.org. Core then asks `inc/updates.php`, which reads the repository's latest release from the GitHub API and offers its `praxis-<version>.zip` when the tag is newer than the installed `Version`. Drafts and pre-releases are skipped, so a `-rc` tag never reaches client sites.
- **Requests:** at most one unauthenticated GitHub API request per site every six hours (one hour after a failure). **Check again** on Dashboard → Updates skips the wait. Only the active theme is checked.
- **Forks:** point `Update URI` at your own repository (`https://github.com/<owner>/<repo>`) and publish releases with the same workflow. Remove the header, or return `false` from `praxis_github_updates`, to turn updates off.
- **Praxis Child** has no `Update URI` and is never updated: it's the site's own theme.
- **WordPress.org:** a build submitted to the theme directory must drop the `Update URI` header and `inc/updates.php`, since WordPress.org delivers its own updates.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
