# Praxis designer guide

Everything in Praxis is designed in wp-admin, with no code. This guide covers where each design choice lives. Developers should read the [README](../README.md) instead.

Most of the work happens in the **Site Editor** (Appearance → Editor). Theme behaviour that has no home there is under **Appearance → Praxis**, which also has a short Getting started list.

## 1. Pick a look

Go to **Appearance → Editor → Styles**.

- **Style variations:** complete looks (Default, Dark, Warm, High contrast), plus separate color presets (Indigo, Terracotta) and font presets (Editorial, Signal). Pick one, then adjust what you like.
- **Colors → Palette:** the named colors every block uses:
  - Base and Surface: backgrounds
  - Contrast and Muted: text
  - Primary and Accent: brand colors
  - Secondary and Line: tints and borders
  - Info, Warning and Success: the Callout block's colors

  Change a color here and every page follows. Each style variation has its own palette.
- **Typography:** the heading and body fonts, and font sizes. Sizes scale smoothly between phone and desktop.
- **Blocks:** restyle a block everywhere it's used, such as all Buttons or all Quotes. This includes the theme's own block styles (Card, Eyebrow) and section styles (Inverse and the others).

## 2. Header and footer

The header and footer are template parts. Praxis has three designs of each:

| Header | Footer |
|---|---|
| Classic: logo, centered menu, call to action | Dark: call-to-action band with link and social columns |
| Centered: logo and title above the menu | Minimal: one row with title, menu and copyright |
| Minimal: title and a full-screen menu button | Columns: pages, topics and recent posts |

To switch, open a template in the Site Editor, select the header or footer, and choose **Replace** in its toolbar. To build your own, go to **Patterns → Template parts → Add new** and choose the Header or Footer area.

The **Sticky header** block style (on the header's outer Group) keeps it at the top of the screen with a frosted bar.

### Overlay header

Turn it on under **Appearance → Praxis → Header**. On pages that open with a full-width Cover, or a full-width Group with a background, the header floats over that first section, with light or dark text to suit it. The header's colors come from the palette's Base and Contrast.

- **Scrim:** a soft shade behind the header that keeps it readable over busy photos. Choose None, Light, Normal or Strong.
- **Per page:** each page and post has an **Overlay header** switch in the editor's Header panel, which also explains why the header will or won't overlay.
- **Hero template:** opens with the featured image and title in a full-width Cover. It's made for the overlay header.

### Copyright line

The footer's copyright line ("© 2026 Site name") updates its year by itself. It's connected to the **Site info** source, which you can also connect to any Paragraph or Heading from the block's **Attributes** panel. To write your own line, replace it with a plain Paragraph.

## 3. Pages and patterns

- **Page patterns:** when you add a page, the **Choose a pattern** dialog offers complete layouts (Landing, About, Services and pricing, Contact). Use them with the **Page (No Title)** template, so the page opens with its hero.
- **Section patterns:** in the inserter under **Praxis: …** (Heroes, Features, Social proof, Pricing, FAQ, Team, Contact, Calls to action, Posts). These include Process steps, Newsletter, Related posts and Author bio. Insert one, then change the words and images.
- **Posts:** single posts end with the author's bio (from their profile, under Users) and three related posts from the same category. Edit the Single template to move or remove them.
- **Praxis: Demo:** showcases of the theme itself. Use them for exploring, not on client pages.
- **Sample content:** a fresh site gets Home, About, Blog and Contact pages, menus, and a private Pattern demo page. **Appearance → Praxis → Sample content** can install or reset them. A reset loses any edits made to those pages.

Other page templates, chosen in the editor's **Template** panel: **Wide**, **With Sidebar**, and **Landing (No Header or Footer)**.

## 4. Styling sections and blocks

Select a block and open the **Styles** tab in its sidebar:

- **Section styles** on Groups, Columns and Covers recolor a whole band of a page in one click:
  - **Inverse:** the dark look used by the footer and banners.
  - **Primary:** your brand color.
  - **Surface** and **Tint:** soft background bands.

  They all follow the palette, so style variations recolor them too.
- **Block styles:**
  - **Card** (Group, Column)
  - **Eyebrow** (Paragraph)
  - **Checklist** (List)
  - **Plain list** (Categories, Latest Posts)
  - **Pills** (post tags and categories)
  - **Sticky header** (Group)
- **Effects** (Groups and Columns):
  - **Animate on scroll** fades the contents in as they come into view, on the published site.
  - **Aurora background** (Groups) adds drifting color glows. It's made for full-width sections with the Inverse style.

  Both stop moving for visitors who prefer reduced motion.
- **Accent color:** with block accents on (**Appearance → Praxis → Block accents**), quotes, separators, list markers, table headers, toggles and more pick up a palette color. Set the site-wide default there. To give one block its own accent, set it in the block's Styles tab. Blocks inside a Group or Columns inherit its accent.

## 5. Praxis blocks

- **Callout:** a highlighted Note, Tip, Warning or Success message. Switch the type from the block card in the sidebar. Colors come from the palette (Primary, Info, Warning, Success).
- **Table of Contents:** lists the headings of the post or page, with links. It updates as you write.

## 6. Plugins

**Appearance → Praxis → Recommended plugins** lists plugins that fit Praxis. Tick the ones you want and install and activate them in one click.

- **Create Block Theme:** saves your Site Editor changes into the theme's files, or exports the theme as a zip. Use it before handing a site over, or to reuse a design on another site.
- **Search with Typesense:** Praxis styles it to match the theme. Setup is covered in the [README](../README.md#search-with-typesense).

## 7. Keeping your work safe

New versions of Praxis appear under **Dashboard → Updates** like any other theme, and **Appearance → Themes** has an auto-update switch for it. Changes made in the Site Editor (styles, templates, template parts) are stored in the database, so theme updates don't overwrite them. To make them part of a theme, use Create Block Theme, ideally with the included **Praxis Child** theme active.
