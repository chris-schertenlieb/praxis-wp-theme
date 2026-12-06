# Praxis Child

A starter child theme for [Praxis](../README.md). Put everything that belongs to one site here: its colors and fonts, its own templates, patterns and block tweaks. Praxis can then be updated without losing any of it.

Praxis Child ships empty. The `examples/` folder holds a working example of every override mechanism below, switched off. To try one, copy its file from `examples/` to the same path in this folder, for example `examples/templates/single.html` to `templates/single.html`. To try them all, copy the whole contents of `examples/` here (its `theme.json` replaces the empty one). Delete what you don't need.

Everything here uses standard WordPress mechanisms, plus a few Praxis hooks for its own blocks. Nothing needs a build step.

## What wins: the load order

Each layer overrides the one before it.

| What | Order |
|---|---|
| Styles and settings | WordPress defaults → Praxis `theme.json` → child `theme.json` → the active style variation (`styles/*.json`) → changes made in **Appearance → Editor → Styles** |
| Templates and template parts | Praxis file → child file with the same name → the copy saved when someone edits it in the Site Editor |
| Patterns | A child pattern with the same `Slug:` as a Praxis pattern replaces it |
| Block CSS | WordPress block CSS → Praxis `assets/css/blocks/` → child `assets/css/blocks/` |
| PHP | The child's `functions.php` loads *before* Praxis's. Call Praxis functions and constants from hooks, not at the top of the file. |

Two things that often catch people out:

- **Site Editor changes beat your files.** If a template, part or style was edited in the Site Editor, that saved copy is used instead of the file. Open it in the Site Editor and choose **Reset** (or **Clear customizations**) to see your file again.
- **Style variations beat the child `theme.json`.** Praxis's Dark and High contrast variations set their own values (for example the Callout colors). To change a variation too, copy its file from `praxis/styles/` to the same path here; the child's copy replaces the parent's.

## Overriding core blocks

### `theme.json`: restyle any block

`styles.blocks["core/<name>"]` in the child `theme.json` is merged over Praxis's. Only list what you change. These styles show in **Styles → Blocks**, so editors can still adjust them.

```json
"styles": {
	"blocks": {
		"core/button": { "border": { "radius": "var:preset|border-radius|sm" } },
		"core/quote": { "typography": { "fontStyle": "italic" } }
	}
}
```

`settings.custom` values become CSS variables (`settings.custom.quote.rule` → `--wp--custom--quote--rule`). Praxis reads a few of these, so changing them recolors blocks without any CSS. Example: `examples/theme.json`.

### Block style variations: JSON in `styles/blocks/`

A file in `styles/blocks/` adds a choice to a block's **Styles** panel. Use it when the look can be written in `theme.json` terms. Example: `examples/styles/blocks/button-soft.json` adds a **Soft** button.

For the Button block, put the colors under `elements.button` (base and `:hover`), as the example does. WordPress prints a variation's own `:hover` before its base rule, so a hover color at the top level of the variation never shows.

### CSS that `theme.json` can't express: `assets/css/blocks/`

Praxis loads `assets/css/blocks/core-<name>.css` from the child for `core/<name>` (and `praxis-<name>.css` for `praxis/<name>`) only on pages that use that block, and in the editor, after its own CSS. For CSS elsewhere, call core's `wp_enqueue_block_style()` yourself; `examples/inc/overrides.php` shows how.

### CSS-based block styles: `register_block_style()`

For a style that needs real CSS, register it in PHP and put its CSS in `assets/css/blocks/`. Example: the **Polaroid** Image style in `examples/inc/overrides.php` with `examples/assets/css/blocks/core-image.css`.

`inc/overrides.php` is loaded by the child's `functions.php` as soon as the file exists.

### Templates, parts and patterns

Add a file with the same name to `templates/` or `parts/` and it replaces Praxis's, for example `templates/single.html`. Start from a copy of the Praxis file. Example: `examples/templates/single.html` adds a Table of Contents above the post.

A pattern in `patterns/` with the same `Slug:` header as a Praxis pattern (say `praxis/cta-banner`) replaces it everywhere it's used. A new slug adds a pattern.

When Praxis is updated, compare any template you copied with the new version and carry over the fixes you want.

## Overriding Praxis blocks

Everything above works for Praxis blocks too: `styles.blocks["praxis/callout"]` in `theme.json`, a `praxis-callout.css` in `assets/css/blocks/`, block styles and so on. Praxis also offers these:

| You want to… | Use | Example |
|---|---|---|
| Change a color the block uses | `settings.custom.callout.<type>` in `theme.json` | `examples/theme.json` makes Tip violet |
| Change supports or attributes | `praxis_block_metadata` filter (PHP) | `praxis_child_callout_metadata()` in `examples/inc/overrides.php` |
| Change a small bit of HTML | core `render_block_praxis/<name>` filter | `praxis_child_callout_markup()` adds a `data-callout-type` attribute |
| Change the markup completely | `blocks/<name>/render.php` in the child | `examples/blocks/callout/render.php` shows the type label |
| Change the editor only (title, icon, edit UI) | JS `blocks.registerBlockType` filter | `examples/assets/js/editor.js` renames the Callout to "Notice" |

### `praxis_block_metadata`

Runs on each Praxis block's `block.json` before it's registered. The editor gets its supports and attributes from the server, so changes show there too.

```php
add_filter( 'praxis_block_metadata', function ( $metadata, $name ) {
	if ( 'praxis/callout' === $name ) {
		$metadata['supports']['align'] = array( 'wide' );
	}
	return $metadata;
}, 10, 2 );
```

Changing an attribute's default also changes existing blocks that never set it. Adding attributes is safe.

### Your own `render.php`

The Callout and Table of Contents are dynamic: their HTML is built by `render.php` on every page view. Copy `praxis/src/blocks/<name>/render.php` (in an installed release zip, `praxis/build/blocks/<name>/render.php`) to `blocks/<name>/render.php` here and Praxis uses your copy instead. It gets the same `$attributes`, `$content` and `$block` variables. Saved content, block styles and the editor are unchanged, so you can switch back by deleting the file.

After a Praxis update, compare your copy with the new `render.php` and carry over any fixes. For small changes, the `render_block_praxis/<name>` filter is easier to maintain. The `praxis_block_render_template` filter picks the file from a plugin instead.

### Editor-only changes in JavaScript

`examples/inc/overrides.php` loads `assets/js/editor.js` in the block editor with `enqueue_block_editor_assets`. It's plain JavaScript using the `wp` globals, so there's nothing to build. Use it for the block's title, icon, keywords, variations or edit component. Change supports and attributes in PHP instead, so the server and editor agree.

## Hooks

Praxis's filters and actions are listed in the [main README](../README.md#hooks).

## Translations

Use the `praxis-child` text domain for the child's own strings. Strings copied from Praxis (such as the Callout labels in the example `render.php`) can keep the `praxis` domain, so they reuse its translations.
