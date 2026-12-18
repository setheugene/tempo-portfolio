# Tempo — Claude Code guide

Tempo is a component-driven WordPress starter theme. Pages are assembled entirely from a single ACF Flexible Content field; each "component" (Hero, Text Block, etc.) is a self-contained folder with exactly four files. Styling is Tailwind CSS v4, built with Vite. This theme gets forked per client site and sold, so code quality matters — this is not a throwaway prototype.

Read this whole file before making changes. It exists so you don't have to re-derive the architecture each session.

## Mental model

```
components/<slug>/
  fields.php     ACF flexible-content layout definition (PHP array, returned)
  <slug>.php     Render template — runs inside the flexible-content loop
  <slug>.css     Scoped styles (only what Tailwind utilities can't express)
  <slug>.js      Scoped behavior (progressive enhancement only)
```

A folder becomes a live, selectable component **the instant** it has a valid `fields.php` + `<slug>.php` — there is no central registry file to edit. `inc/components.php` discovers every `components/*/` folder at runtime (`tempo_get_registered_components()`) and registers one ACF flexible-content layout per folder on `acf/init`. `vite.config.js` discovers the same folders independently (via the same `<slug>/<slug>.{css,js}` naming convention) so the build and the PHP loader can never drift apart.

Only the CSS/JS of components actually *used on the current page* get enqueued (see "Conditional enqueue" below) — never a bundle for every component the theme happens to contain.

## Component roadmap

Agreed-on core set for a general/agency marketing site (front page, about, services, contact — not a SaaS or local-service-specific site). Build order:

1. ~~Hero~~ — shipped (`components/hero/`)
2. ~~Text Block~~ — shipped (`components/text-block/`)
3. ~~Feature Grid~~ — shipped (`components/feature-grid/`)
4. ~~Left Right~~ — shipped (`components/image-text/`)
5. ~~CTA Banner~~ — shipped (`components/cta-banner/`)
6. **Testimonials** (`testimonials`) — next up. Quote + name + role/company + optional avatar, single or repeater (carousel or static grid).
7. **Logo Cloud** (`logo-cloud`) — repeater of client/partner/press logos in a grid.
8. **FAQ Accordion** (`faq`) — repeater of question/answer pairs, expand/collapse.
9. **Stats / Numbers** (`stats`) — repeater of big number + label ("500+ clients", "10 years").
10. **Team Grid** (`team`) — repeater of photo, name, role, short bio, optional social links.
11. **Contact Section** (`contact`) — address/phone/email/hours alongside a form, pulling address/phone/email from `tempo_option()` (`inc/options.php`, see "Site options" below) rather than duplicating that data entry per-page.
12. **Post Grid** (`post-grid`) — latest N posts via `WP_Query` (title/excerpt/thumbnail/link). No new template files beyond the component's own render file.
13. **Gallery** (`gallery`) — ACF gallery field or repeater, responsive image grid/masonry.

Deliberately excluded for now (general/agency scope, not SaaS/local-service — revisit only if the theme starts getting forked for those verticals specifically): pricing tables, feature-comparison tables, service-area maps, booking widgets.

Every new component should follow the checklist below, plus the conventions the shipped components already establish: field tabs, the Style field, `.theme-spacing`, and `.fade-in` (content only, never backgrounds/images) — see their respective sections further down.

## Adding a new component — the checklist

1. `npm run make:component -- <slug>` (e.g. `npm run make:component -- testimonial-slider`). This stamps out the four files in `components/<slug>/` from `templates/scaffold/*.tpl`, with `_draft => true` already set in `fields.php`.
2. Edit `fields.php`: define the real ACF sub-fields. Prefix every sub-field key `field_tempo_<slug>_<field_name>` (already done for the stub field — follow the same pattern for new ones) to avoid key collisions with other components. Group them into tabs (see "Field tabs" below).
3. Build the markup in `<slug>.php` using `get_sub_field()` / `the_sub_field()`. **Always escape output** — `esc_html()`, `esc_url()`, `esc_attr()`. Style with Tailwind utility classes directly in the markup; that should cover the large majority of styling needs. Follow the "Optional fields, defensive rendering" rule below — it applies to every component, not just new ones.
4. Only add to `<slug>.css` what utility classes genuinely can't express — keyframe animations, or `:where()`-scoped rules for markup you don't control (e.g. WYSIWYG output — see `.tempo-prose` in `assets/css/app.css` for the existing pattern, don't duplicate it per-component). Write plain CSS referencing real CSS custom properties (`var(--color-primary)`, etc.) — never `@apply` (see "Coding standards" below).
5. Only add real behavior to `<slug>.js` — delete it if the component ends up needing none. Guard any DOM query with `document.querySelectorAll('[data-component="<slug>"]')` matching the `data-component` attribute on the component's root element (see `text-block.js` for the pattern). **No parallax or other scroll-linked motion effects on this project** — a past Hero version had scroll-linked parallax on its background image and it was deliberately removed; don't reintroduce it here or in future components.
6. Run `npm run dev`, then reload `wp-admin` once — ACF local field groups are evaluated on `acf/init`, so the new layout won't appear in the "Add Component" picker until the next admin page load.
7. When the component is ready to be client-visible, **remove `'_draft' => true` from `fields.php`**. Until then it's built but hidden from the picker — safe to leave mid-build across sessions.
8. Run `npm run build` before shipping/committing.

There is no other step. No array to append to, no manual enqueue call to add — folder convention is the only registration mechanism.

## Working from Figma

Designs come from Figma through the **remote** Figma MCP server (`https://mcp.figma.com/mcp`, installed via the official `figma@claude-plugins-official` plugin; authenticate with `/mcp`). Any Figma-driven build, including a pasted `figma.com/design/...node-id=` link, goes through the project skill `.claude/skills/figma-to-component/`. It holds the Figma-variable → token and text-style → utility tables, the asset rules, and a browser preview harness (`scripts/preview.mjs`, Playwright, a devDependency) that screenshots any component against the built CSS from a JSON fixture, no database needed. The harness works for non-Figma components too. Node 18+ is required (`.nvmrc`).

## Optional fields, defensive rendering

Three baseline rules for every component's `fields.php` + render file — not just new components, this is the standing convention the whole theme follows:

1. **Don't mark an ACF field `required` except in very special circumstances.** Different client sites fill out the same component differently, and a required field just moves the failure from "renders without that piece" to "editor can't save the page at all." Default every field to optional; only reach for `required` when leaving it empty would be a genuine content error, not just a stylistic gap.
2. **Guard every field read before it's used**, not just the ones that used to be required. `esc_html()` on a `null` sub-field value is a PHP 8.1+ deprecation notice, not a silent no-op; an unguarded `$feature['title']` in a repeater row is the same risk once that sub-field isn't required anymore. Wrap output in `if ( $value ) : ... endif;` (see `hero.php`'s subheadline/CTA, `image-text.php`'s headline/content/image) rather than assuming a field is populated.
3. **If nothing meaningful was filled in, don't render the component at all.** Each render file starts by reading its content fields, then bails (`return;`) before echoing any markup if all of them are empty — see `hero.php`, `text-block.php`, `feature-grid.php`, `image-text.php`, and `cta-banner.php` for the pattern. `return;` inside a render file is safe: `tempo_render_components()` (`inc/components.php`) loads each one via `include` inside its row loop, so returning early just skips that one row's output, same as PHP's normal `include` semantics. Cosmetic/behavioral fields (Style, alignment, column count, card placement, etc.) don't count toward "meaningful" — they only matter once there's real content for them to style. A repeater (Feature Grid's `features`) should also filter out individual rows an editor added but left completely blank, not just gate the repeater as a whole.

## Color tokens — three layers, one file to edit per client site

Colors are split into three layers, each with a single job:

1. **`assets/css/primitives.css`** — every raw hex value the palette uses, plain `:root` custom properties named neutrally by rough visual role (`--hex-codes-dark-1`, `--hex-codes-accent-1`, `--hex-codes-white`, ...), **not** by the hue they currently hold (no `--hex-codes-forest-green`). **Reskinning a client fork of this theme is editing this one file** — change the hex values here, never the names, and nothing downstream needs to change. Deliberately *not* wrapped in `@theme` — if it were, Tailwind would generate real utility classes straight off these names (`bg-hex-codes-white`) and let markup bypass the semantic layer entirely. Only `tokens.css` and the three `theme-*.css` files (below) should ever reference a `--hex-codes-*` variable; components and templates never should.
2. **`assets/css/tokens.css`** — the semantic layer. A single Tailwind v4 `@theme` block mapping semantic names (`--color-primary`, `--color-background`, `--color-muted`, ...) to primitives. Every variable here becomes both a real CSS custom property (`var(--color-primary)`) and a Tailwind utility class (`bg-primary`, `text-primary`, `border-primary`, `ring-primary`, ...). Components reference these semantic names, never a primitive directly and never a literal hex.
3. **`assets/css/theme-light.css` / `theme-dark.css` / `theme-accent.css`** — the scoped layer, see "Theme scopes" below.

Multiple semantic roles legitimately share the same primitive (e.g. `foreground` and `border` both point at `--hex-codes-charcoal` in the light scope) — that's fine and expected, but it should always be a deliberate choice you can see in the code, not a coincidence. Two invisible-link bugs happened this way before this split existed (`hyperlink-static` silently matching `primary`, then separately matching `accent` once scoped) — if you're adding a new semantic role, check whether it should share an existing primitive or needs its own.

**Exception: image overlays are always black, never a token.** A darkening overlay behind text on a background image (e.g. `components/hero/hero.php`'s `bg-black/50`) uses Tailwind's built-in `black` — not `--color-foreground`/`-fill` or any other theme token — deliberately, in the default theme. An overlay's job is purely photo legibility, not branding; tinting it with a semantic color ties its appearance to whatever that token happens to resolve to per client fork (this bit us once already — the overlay used to be `bg-foreground/50`, which was fine with the original dark-green foreground but would look wrong the moment a fork's foreground token became something like blue or purple). If a specific client genuinely wants a brand-tinted overlay, that's a deliberate per-fork deviation in that component's file, not a default-theme behavior.

## Theme scopes — light/dark/accent sections

`assets/css/theme-light.css`, `theme-dark.css`, and `theme-accent.css` (imported by `app.css`, one file per scope) add a second, *scoped* layer on top of the semantic tokens: every color role in `tokens.css` has a matching `-fill` custom property in each of these three files (`--color-primary-fill`, `--color-background-fill`, `--color-hyperlink-static-fill`, ...), with matching utilities (`bg-primary-fill`, `text-background-fill`, `text-hyperlink-static-fill`, ...). Each of the three files references `primitives.css` **directly** — none of them reads `tokens.css` — so each scope is fully self-contained and its actual color is visible without cross-referencing another file.

Use these `-fill` utilities instead of the raw `bg-background`/`text-foreground`/etc. tokens for anything inside a component that should adapt to context. Wrap the component's root element in one of three classes to set that context:

- **`.theme-light`** (`theme-light.css`) — the default look. Its block is `:root, .theme-light { ... }`, so unscoped content gets it automatically, and it's also usable explicitly to reset back to light when nested inside `.theme-dark`/`.theme-accent` (e.g. a light card in a dark section).
- **`.theme-dark`** (`theme-dark.css`) — inverted surface (`--hex-codes-dark-1` background, white text); its muted/muted-foreground roles are derived from the same primitives via `color-mix()`, not a separate hand-picked palette.
- **`.theme-accent`** (`theme-accent.css`) — a pale tinted surface (`--hex-codes-light-1`) for sections that should read as distinct from the default white without going dark. The name is historical: per the Figma design this scope's background is **not** the `--hex-codes-accent-1` brand swatch.

The three scope files (plus `primitives.css`) were synced from the Figma "Portfolio" variables export on 2026-12-12 — Figma's Light/Dark/Accent modes map to these three files, its "Mode 1" collection to `primitives.css`. Many Figma roles (forms, tables, accordion, radios, hyperlinks, most of the Accent mode) were still `#ffffff` placeholders at that point; those roles were filled with sensible values instead of copying the placeholders, and each scope file's header comment says which Figma values it took.

These are plain CSS custom property overrides, so they cascade normally — nesting one scope inside another (e.g. a `.theme-light` card inside a `.theme-dark` section) just works with no JS. Every scope defines every `-fill` token, even where the value is currently identical across all three (e.g. `accent`, `success`, `warning`, `danger` point at the same primitive in every scope today). That's deliberate: the seam already exists, so a scope's value can diverge later by changing one file, without restructuring. Components should still default to the plain, non-`-fill` token for brand/status colors unless a specific design need calls for scope-awareness.

**Element-level scoped roles (`-fill` only, no flat token).** Some roles exist only because the Figma design gives them a different color per mode, so they have no non-`-fill` version: `heading`, `keyphrase`, `background-hover`, `icon`/`icon-hover`, `button-primary*`/`button-ghost*` (read by `buttons.css` — buttons *do* follow their scope, e.g. a white button with dark-1 text in `.theme-dark`), `pill*`, `slider-button*` and `social-button*`. Use them as `text-heading-fill`, `bg-social-button-fill`, `hover:bg-slider-button-hover-fill` etc. when building those elements (Testimonials' carousel arrows, Team Grid's social links, ...). Like every other `-fill` role, each must be defined in all three scope files plus `tokens.css`'s registration copy.

`--color-hyperlink-static-fill`/`--color-hyperlink-hover-fill` are the one pair that already diverges per scope, and it's load-bearing, not cosmetic: the global `a`/`a:hover` rule (`app.css`) and `.tempo-prose a` both read the `-fill` variant, not the flat token, specifically so link color can never coincide with whatever `background-fill` that link happens to render on. Historically, `.theme-accent`'s `background-fill` *was* `--hex-codes-accent-1` — the same primitive the other scopes' hyperlink colors pointed at — which made links invisible in that scope until it got its own override. Today light/accent use `--hex-codes-dark-1`/`--hex-codes-mid-1` and dark uses `--hex-codes-white`/`--hex-codes-accent-1`. If you ever repoint a hyperlink primitive or a scope's `background-fill`, re-check that no scope's `hyperlink-*-fill` still collides with that scope's own `background-fill`.

`tokens.css`'s own `@theme` block also carries a copy of every `-fill` property (same primitive references as `theme-light.css`), purely so Tailwind has something to register the utility class against — `@theme` blocks can't self-reference (`--color-primary-fill: var(--color-primary-fill)` is invalid CSS, a custom property can't reference itself), so this is a deliberate duplicate of `theme-light.css`'s values, not a shortcut around writing them. If you change a `-fill` mapping in `theme-light.css`, update the matching line in `tokens.css` too.

Tailwind only generates a utility class if it's actually used somewhere in a scanned source file (JIT-style), so `bg-background-fill` etc. won't appear in compiled CSS until a component template actually uses it — that's expected, not a bug.

## Typography — self-hosted fonts

Body text is Inter, headings (`h1`–`h6`) are Sora. Both are **self-hosted** through the `@fontsource-variable/inter` / `@fontsource-variable/sora` npm packages, imported at the top of `assets/css/app.css`. Vite bundles the woff2 files into `dist/`, so the site makes no Google Fonts CDN request. `tokens.css` defines `--font-sans` (Inter) and `--font-heading` (Sora), which also gives you the `font-sans` / `font-heading` utilities. A base rule in `app.css` applies `--font-heading` to every `h1`–`h6`, so components get Sora automatically. Only use `font-heading` on non-heading elements that should look like headings. To change a client fork's fonts, swap the two Fontsource imports and the two font names in `tokens.css`.

**Type scale** (`tokens.css`, from the Figma text-styles export): `--text-heading-1`…`-6`, `--text-paragraph`, `--text-paragraph-lg`, `--text-paragraph-sm`. Each token also carries its line-height, weight and tracking, so one utility (`text-heading-6`) sets all four. `app.css`'s base layer applies `heading-N` to `hN` and `paragraph` to `body`, and `.tempo-prose` inherits from those rules rather than setting its own sizes. Two things aren't obvious:
- **`h1` is small on purpose.** Figma's "Heading One" is the 16px SEO keyphrase/eyebrow style. A big page title that's an `h1` gets `text-heading-2`/`-3` (see `hero.php`, `single.php`).
- **Keep semantic level and visual size separate.** A card title is an `h3` for document outline but styled `text-heading-6` (see `feature-grid.php`). Use the `text-heading-*`/`text-paragraph-*` utilities, not Tailwind's generic `text-xl font-bold` scale.

**WYSIWYG "Formats" → Typography** (`assets/js/admin/tinymce-formats.js`, styles in `app.css`'s `.tempo-prose :where(.tempo-type-*)` rules): it puts a `tempo-type-<style>` class on the current block and leaves the tag alone. Visual size and semantic level stay separate there too, so an `h1` can look like Heading Two. Picking a tag from WordPress's core Paragraph/Heading dropdown, or its Shift+Alt+1–9 shortcuts, clears any `tempo-type-*` class on the selected blocks so the tag's own style shows. That cleanup listens for the core dropdown's `ExecCommand` (`mceToggleFormat`/`FormatBlock`). The Typography items call `editor.formatter` directly so they never trigger it. Keep that split if you add more block-level formats. If you add or rename a type token, update `TYPE_STYLES` in the JS and the matching `.tempo-type-*` CSS rule.

**WYSIWYG "Formats" → Color** is an inline `<span class="tempo-text-<name>">` format, so it works on a few words or whole paragraphs. It offers fixed palette swatches that are the same color in every scope, labelled White, Charcoal, Blue and Light Blue. The class suffix is the primitive slot (`white`, `charcoal`, `dark-1`, `mid-1`), not the hue. It's stored in saved content, so never rename it. When a client fork changes a swatch's hue, change only the menu `label` in `tinymce-formats.js`. The colors come from `--color-swatch-*` in `tokens.css`, so the primitives stay behind the semantic layer. The menu used to offer `tempo-text-primary/-secondary/-accent/-success/-warning/-danger`. Those stay registered in `LEGACY_COLORS` and styled in `app.css` so saved content keeps rendering. Don't delete them on a site that might have used them.

Figma only gives desktop sizes. `heading-2`…`-5` use `clamp()` to shrink to a mobile floor, reaching the exact Figma size at 1280px. Paragraph Small is Sora in Figma, so pair it as `text-paragraph-sm font-heading`.

## Field tabs — Options / Content / Media

Any component with more than one field splits its `sub_fields` into ACF tabs with `tempo_tab_field( '<slug_underscored>', '<name>', __( '<Label>', 'tempo' ) )` (`inc/fields.php`; key `field_tempo_<slug>_tab_<name>`). The default split, in this order:

- **Options** — the Style field(s) and other component-wide settings (alignment, width, columns, image position, card placement).
- **Content** — the copy, usually a WYSIWYG, plus headline/CTA fields.
- **Media** — images.

Bend it when the content doesn't fit: Card Content and Feature Grid use a repeater tab (**Cards**, **Features**) instead of Media, and an image *inside* a repeater row (a feature icon) stays with its row rather than moving to Media. Vertical Marquee has Options / Content / Marquee / Media. Skip a tab that would be empty. Tabs store nothing, so adding, renaming or reordering them is safe on a live site; only field `name`s are schema (see "Data-schema warning"). They don't affect the WYSIWYG live sync either: tab panels are siblings inside the same `.layout` row, so `acf.getFields({ parent: $row })` still finds the Style field from the Content tab.

## The Style field — per-component theme picker (`inc/fields.php`)

`tempo_style_field( string $slug ): array` is a shared ACF field definition — a `button_group` (choices: light/dark/accent, default light) — reused across components rather than redefined per-component. A component includes it via `tempo_style_field( '<slug>' )` as the **first** field in its Options tab (see `components/text-block/fields.php`, `components/feature-grid/fields.php`, `components/image-text/fields.php`). It still gets a component-specific key (`field_tempo_<slug>_style`, generated from the `$slug` argument) to avoid the flexible-content key-collision problem described elsewhere in this file — the helper is shared, the registered field per layout is not.

An optional second argument (`array( 'name' => ..., 'label' => ..., 'instructions' => ..., 'default_value' => ... )`) adds a **second** scope picker to the same component, keyed `field_tempo_<slug>_<name>` — e.g. Card Content's `card_style`, which sets the scope of the cards inside the section so they always contrast with it. Every picker gets the colored admin preview (it keys off the `.tempo-style-field` wrapper class). The one named `style` drives the WYSIWYG live sync described below, unless a WYSIWYG names a different picker (see there).

**Template pattern** (see any of the three components above): read `get_sub_field('style')`, default to `'light'` if empty, then wrap the component's root element in `theme-<?php echo esc_attr($style); ?>` alongside `bg-background-fill text-foreground-fill` (or whatever `-fill` tokens the component needs). That's what actually makes the picked scope visible — the field alone does nothing until the template applies it.

**Admin preview**: `assets/css/admin-fields.css` (enqueued only on page-edit screens, via `inc/fields.php`'s own `admin_enqueue_scripts` hook, targeting the `.tempo-style-field` wrapper class the field sets via ACF's `wrapper` setting) colors each button (light/dark/accent) with its scope's real `background-fill`/`foreground-fill` — `assets/js/admin/fields.js` adds a `.theme-<value>` class to each button's `<label>`, so the preview reads the actual scope files rather than a hand-picked token pair, so an editor sees actual brand colors on the buttons instead of generic gray UI chrome. It imports Tailwind's theme layer only (`tailwindcss/theme.css`, no preflight/utilities) plus `primitives.css`/`tokens.css`/the three `theme-*.css` scope files, so real custom properties exist in the wp-admin document without dragging Tailwind's reset into wp-admin's own chrome.

**Hero is the deliberate exception** — it has no Style field and never carries a `.theme-*` class. Its background is always an image (with a fixed black overlay, see "Color tokens" above), not a flat scope color, so the light/dark/accent picker has nothing meaningful to apply. Don't add `.theme-spacing` to a component that skips the Style field either (see "Component spacing" below) — the two are meant to travel together.

## Live-themed WYSIWYG editor — `assets/js/admin/fields.js` / `inc/editor.php`

Any ACF WYSIWYG field (currently just Text Block's `content`) gets two things inside its TinyMCE iframe, purely as an editing-experience upgrade — neither touches the front end:

1. **Real `.tempo-prose` typography** — always applied, regardless of whether the component has a Style field.
2. **A live-synced `.theme-{light|dark|accent}` class** matching the value of a `style` field in the *same flexible-content row*, if one exists — so what an editor sees while typing already matches the section's actual front-end background/text colors, and updates immediately if they change the Style field without saving. A WYSIWYG that renders on a surface with its own picker follows that picker instead: give the WYSIWYG field `'wrapper' => array( 'class' => 'tempo-scope-from-<picker_name>' )` in `fields.php` (Vertical Marquee's card content uses `tempo-scope-from-card_style`). A WYSIWYG in a component with no picker, whose text always lands on one fixed scope, gets `'wrapper' => array( 'class' => 'tempo-scope-fixed-<light|dark|accent>' )` instead (Timeline: `intro` is `-dark`, the card entries' `content` is `-light`). **Every WYSIWYG must preview in the scope its text actually renders on** — a picker it follows, or a fixed class; never leave a WYSIWYG on a dark/accent surface previewing as the default light.

Mechanics: `inc/editor.php`'s `mce_css` filter (already used to load the theme's real compiled `app.css` into the iframe) additionally loads `admin-fields.css`, so the token/scope custom properties exist inside that document too. `assets/js/admin/fields.js` hooks ACF's JS action system — `wysiwyg_tinymce_init` (apply `.tempo-prose`, plus the current Style value if a sibling `style` field exists in the row), `ready_field/type=button_group` / `append_field/type=button_group` (initial sync, covering both fields present at page load and rows added later via "Add Component" — `change` isn't type-scoped by ACF the way `ready`/`append` are, so `change_field` is filtered manually instead), and `change_field` (live updates as an editor clicks a different Style button). Lookups are scoped to `acf.getFields({ parent: $row })` within the enclosing `.layout` row, so multiple Text Blocks on one page never cross-wire each other's preview.

This is unrelated to the front-end `.fade-in`/`.theme-spacing` systems below — none of that JS runs in wp-admin, and this WYSIWYG syncing never runs on the front end.

## Component spacing — `assets/css/spacing.css`

Two fixed spacing values, established so the vertical rhythm down a page stays consistent no matter which components a client stacks together:

- **32px column gaps** — any multi-column grid/flex layout inside a component (e.g. Feature Grid's card grid) uses Tailwind's `gap-8` utility (32px both directions) directly in markup. No custom CSS for this — just use `gap-8` consistently rather than picking an arbitrary gap per component.
- **80px component-to-component rhythm, opt-in via `.theme-spacing`** — add this class to a component's root element alongside its `.theme-light`/`.theme-dark`/`.theme-accent` class (see `components/text-block/text-block.php`/`components/feature-grid/feature-grid.php` for the pattern) and `spacing.css` handles the rest automatically: `padding-block: 80px` (48px below `md`/768px) by default, so a standalone component always reads as having 80px of breathing room above and below.

  When two `.theme-spacing` components with the **same** scope end up next to each other, there's no visible color seam between them — an unmodified 80+80 there would just look like an oversized dead zone in one continuous color field. `spacing.css` detects this with plain CSS adjacent-sibling selectors (`.theme-spacing.theme-dark + .theme-spacing.theme-dark` for the later element's top, `.theme-spacing.theme-dark:has(+ .theme-spacing.theme-dark)` for the earlier element's bottom) and halves both touching sides to 40px (24px mobile), so the combined gap still reads as one 80px rhythm unit instead of doubling. Different-scope neighbors keep the full 80px on each side, since the color seam already reads as a deliberate break. This only works because components render as true, unwrapped DOM siblings (`inc/components.php`'s `tempo_render_components()` loop echoes each component's root element directly into `<main class="site-main">`, no per-row wrapper) — don't introduce a wrapper div per component, it would break the sibling selectors.

  `.theme-spacing` is opt-in, not automatic, specifically so a component with no real "scope" concept can skip it — `hero.php` has no Style field (its background is always an image, not a flat color) and deliberately doesn't carry this class, keeping its own hand-tuned spacing instead. A future component should only add `.theme-spacing` if it also has the Style field driving a `.theme-*` class; adding one without the other means it'll never hit the halving rules, which is harmless but pointless.

### Text flow spacing (also `spacing.css`)

Inside `.site-main` and any `.tempo-prose` (including the WYSIWYG iframe's body), every text block (`h1`–`h6`, `p`, lists, `blockquote`, etc.) gets **20px below it, 0 if it's the last child**. A **button gets 32px from the text above it**. Don't add `mt-*`/`mb-*` between text elements in component markup, because the base rule already handles it (see `hero.php`, `feature-grid.php`). It's in `@layer base` inside `:where()`, so a utility class still overrides it when a design genuinely needs different spacing. It covers buttons in two forms:
- A `.tempo-btn` element right after text (component templates): the text's margin is zeroed and the button gets `margin-top: 32px`, which also works in flex columns.
- WYSIWYG output, where a button is a link inside its own `<p>`: that paragraph gets `margin-top: 32px` and relies on block-flow margin collapsing. Zeroing the text above it would need nested `:has()`, which CSS doesn't allow. Two button paragraphs in a row sit 20px apart.

Header/footer/nav aren't inside `.site-main`, so they're unaffected.

**WYSIWYG "Formats" → Buttons → Button group** toggles a `tempo-btn-group` class on the `<p>` holding the buttons. If the selection spans several button paragraphs (an editor pressed Enter between buttons), it first merges their contents into the first `<p>`. Styles live in `app.css`: a flex row with a 20px gap that wraps if needed, and a stacked column below `sm` (640px). The editor's align buttons, which put inline `text-align` on the `<p>`, map onto `justify-content`/`align-items`. Side-by-side CTAs are always this opt-in class, never an automatic per-component rule. Home Hero used to have its own automatic button row, and it was removed in favor of this.

## Motion — fade-up reveal (`assets/css/motion.css` / `assets/js/animate.js`)

Content fades up (10px translateY + opacity) into view as it's scrolled to. Opt-in via the `.fade-in` class, put on a specific piece of **content** — a heading, a paragraph, a card's title+description — never on a component's own root/background element and never on an `<img>`. A section's background color/image should already be solid the instant it's on screen; only the content sitting on top of it fades in. See `components/hero/hero.php` (`.fade-in` on `[data-hero-content]`, the text/CTA wrapper — not the background image or its overlay), `components/text-block/text-block.php` (`.fade-in` on the `.tempo-prose` div), and `components/feature-grid/feature-grid.php` (`.fade-in` on the headline/subheadline wrapper, and on each feature's title+description wrapper — deliberately a sibling to that feature's icon `<img>`, not wrapping it) for the pattern to follow in future components.

- **Tuning it for a client fork** — the only knobs you should need are the three custom properties at the top of `motion.css`: `--motion-fade-distance` (10px), `--motion-fade-duration` (600ms), `--motion-fade-easing` (ease-out). Change those, not the mechanism.
- **Turning it off** — since it's a plain class, removing `.fade-in` from an element (or never adding it) is the entire opt-out; there's no separate flag or setting.
- **This is a one-time reveal, not the banned scroll-linked pattern** — see the "no parallax or other scroll-linked motion effects" rule in the component checklist above. That rule is about continuous, scroll-position-driven transforms (the old Hero background parallax it names, and the old per-component `hero.css` keyframe this system replaced — both removed). This is different: each `.fade-in` element is observed once, gets `data-animate="visible"` the first time it should be shown, and is then unobserved — a single discrete transition, not motion that continues tracking scroll position. Don't blur this line in future work; if an effect needs to keep reading scroll position after its initial reveal, that's scroll-linked motion and it's out of bounds here.
- **Hiding and revealing are deliberately split across two different scripts, and that split is load-bearing, not incidental**:
  - **Hiding** happens purely in CSS, gated on a `js-fade-ready` class that a tiny *synchronous, blocking* inline `<script>` (`inc/enqueue.php`'s `wp_head` hook, priority 1 — deliberately not part of the Vite-built, deferred `app.js` bundle) adds to `<html>` before `<body>` ever paints. That script also does the `prefers-reduced-motion` check — reduced-motion visitors never get the class, so `.fade-in` never leaves its normal visible default at any point for them.
  - **Revealing** is the deferred `assets/js/animate.js`'s only job (loaded as part of the normal Vite bundle, runs after the DOM is ready). It never hides anything.
  - This split exists to fix a real flash-of-content bug: an earlier version had the deferred script responsible for *both* hiding and revealing. Since that script necessarily runs after first paint, `.fade-in` content would render visible (its natural, no-JS-safe default), then get hidden a moment later once the script caught up — a visible fade-out flash for exactly the content meant to fade in, followed later by the real fade-in. Moving the hide into a blocking pre-paint script closes that gap entirely: content starts hidden from its first pixel, so the deferred script only ever has to decide *when* to reveal it, never *whether* to hide it.
  - **Don't reintroduce the old shape** — e.g. don't move the hide back into the deferred script, and don't make the hidden state the server-rendered default in PHP either (that would make content invisible-by-default for anyone without working JS, the opposite failure mode). The hidden state must only ever come from the pre-paint inline script's class, and only ever get removed by the deferred script — never the other way around.
- **Reload partway down the page**: content already scrolled fully past (its bottom edge above the current viewport at load) is revealed instantly with its transition suppressed for that one change (`animate.js`'s `revealInstantly()` — sets `transitionDuration: '0s'`, applies the change, forces a layout flush, then releases it back to the normal transition for any future change). Content currently on screen or still below reveals through the normal transition instead — a reload halfway down the page doesn't show a pointless fade for content already behind the visitor, but also won't skip a fade for anything they haven't actually scrolled to yet, and scrolling back up to already-revealed content later won't replay anything either.

## Asset system — dev vs. production

`inc/vite.php` is the single choke point both the global bundle (`inc/enqueue.php`) and per-component conditional enqueuing (`inc/components.php`) flow through:

- `tempo_vite_is_dev()` — true when `dist/hot` exists (written by `vite` while the dev server is running, removed on exit).
- **Dev**: `tempo_vite_enqueue_style()`/`tempo_vite_enqueue_script()` point straight at `http://localhost:5173/<entry-path>`, and `@vite/client` is injected in `wp_head` for HMR.
- **Prod**: they resolve the hashed output filename from `dist/.vite/manifest.json`, keyed by the same relative entry path (e.g. `components/hero/hero.css`).

Commands:
- `npm run dev` — start the Vite dev server (HMR, no restart needed for new components — Vite transforms on demand).
- `npm run build` — production build; must be run before shipping (re-scans `components/` fresh each time, so nothing manual needs updating).
- `npm run make:component -- <slug>` — scaffold a new component (see above).

## Deploying — `.github/workflows/deploy.yml`

Hosting is SpinupWP on a DigitalOcean server. A push to `main` (or a manual "Run workflow") makes GitHub Actions run `npm ci && npm run build`, rsync the theme to the server over SSH, and then purge the SpinupWP page cache. **The server never builds anything and never runs `git pull`.** `dist/` is gitignored, so a checkout on the server would have no CSS/JS.

- **Secrets** (repo Settings → Secrets and variables → Actions): `SSH_PRIVATE_KEY` (a deploy key added to the SpinupWP *site* user, not a personal key), `SSH_KNOWN_HOSTS` (`ssh-keyscan -H <host>` output, pinned so the job can't be MITM'd), `SSH_HOST`, `SSH_USER`, `DEPLOY_PATH` (the theme folder, e.g. `/sites/example.com/files/wp-content/themes/tempo-portfolio`), and optionally `SSH_PORT`.
- **What ships**: everything except dev-only paths, which are listed as rsync `--exclude`s in the workflow (`node_modules/`, `vendor/`, `bin/`, `templates/`, `.claude/`, build/lint config, docs). `assets/` ships on purpose because `inc/editor.php` loads `assets/js/admin/tinymce-formats.js` from source, unbuilt. If you add another file that PHP reads straight from source, make sure it isn't excluded. If you add a new dev-only top-level file or folder, add it to the exclude list.
- **`dist/hot` must never reach the server.** If it does, `tempo_vite_is_dev()` returns true on the live site and every asset loads from `localhost:5173`, so the site renders unstyled. The workflow deletes it after building and excludes it from rsync. This is also the main reason not to deploy by zipping your local theme folder.
- **`--delete` plus the cache purge go together.** rsync removes the previous build's hashed files, so any cached HTML still pointing at them would break. That's why the cache purge (`wp spinupwp cache purge-site`) runs right after. It only warns if it fails, so check the job log.
- **Code only, never the database.** Pages, ACF values, Theme Options and menus live in the live site's DB and are edited there. The workflow touches nothing but the theme folder. A one-time DB migration at launch (SpinupWP's migrate plugin / WP Migrate) is a separate, manual step. ACF Pro has to be installed on the live site. Field groups come from PHP, so they don't need syncing.
- **Multiple client sites**: each client fork is its own repo with its own copy of this workflow and its own secrets, pointing at its own site. Upstream Tempo changes reach a client by `git pull upstream main` into that fork, then a normal push deploys it. Don't build a single pipeline that pushes one theme to every site: forks diverge by design, and fanning out would overwrite client-specific work.
- `phpcs` isn't run in CI yet. Run `composer exec phpcs` locally before pushing to `main`.

## Container system — two widths, on purpose

Don't hand-roll `mx-auto max-w-* px-4` for page chrome. `assets/css/container.css` (imported by `app.css`) defines the theme's structural width system:

- **`.tempo-container`** — a grid-based "bleed" container for page chrome (header, footer, section edges): `1fr minmax(0, var(--container-size)) 1fr`, where `--container-size` steps up at each breakpoint (capping at 1630px on very large screens — see the file for the exact schedule). Direct children default into the centered middle track. Give a direct child **`.tempo-bleed`** to let it span full width instead (e.g. a full-bleed image inside an otherwise-contained section). Only *direct* children are grid items — nested content is automatically contained, no extra work needed.
- This is deliberately a **second, wider** system alongside the existing narrower `max-w-2xl` / `max-w-3xl` / `max-w-5xl` reading-width pattern already used for body text (blog posts, Text Block content, Hero's headline/subhead column). Keep that distinction: page structure vs. reading width are different concerns. Don't collapse blog post text or Hero copy into `.tempo-container` — it's much wider than a good reading line length.
- Since `.tempo-container` sets `display: grid` on itself, anything that also needs `flex`/`flex-col` for its internal layout needs one extra nested wrapper div (see `header.php`/`footer.php` for the pattern: outer div is `.tempo-container`, inner div carries the `flex items-center justify-between` classes).
- Breakpoints: `sm`/`md`/`lg`/`xl` (640/768/1024/1280) match Tailwind's defaults unchanged. `2xl` is overridden to 1440px (from Tailwind's default 1536px) and a new `3xl` tier is added at 1728px, both declared in `container.css`'s own `@theme` block — this changes what `2xl:`/`3xl:` utility prefixes mean theme-wide, not just inside the container system. If you ever change a breakpoint, you must update it in **two** places in `container.css`: the `@theme` block and the matching `@media` rule for `--container-size` — CSS custom properties can't be referenced inside `@media` conditions, so this one spot can't be made DRY.

## Fixed nav — `assets/css/layout.css`

`header.php`'s `<header>` is `fixed inset-x-0 top-0 z-40` (Tailwind utilities, in markup). Two things a fixed header always needs, both handled in `layout.css` because neither is expressible as a plain utility class:

- **Content offset**: `--nav-height` (two values: 65px below `lg`/1024px and 72px from `lg`, each the bar's fixed `h-16`/`lg:h-[71px]` in `header.php` plus the header's 1px bottom border, measured in a browser) drives `.site-main { padding-top: var(--nav-height); }`, so every top-level template (they all share the `.site-main` class on their `<main>`) gets correct clearance without touching 6 separate files. Same DRY limitation as `container.css`'s `--container-size`: the breakpoint has to match Tailwind's `lg` by hand since custom properties can't be referenced inside `@media` conditions. **If you change the bar's height classes, update both `--nav-height` values to match** — they're not self-correcting.
- **WP admin bar**: WordPress' own front-end admin-bar CSS pushes normal document flow down via `html { margin-top }` (32px desktop / 46px below WP's *own* 782px breakpoint, unrelated to our `lg`), but that doesn't affect `position: fixed` elements — a fixed header at `top: 0` would render underneath the admin bar for logged-in users otherwise. `body.admin-bar .site-header { top: 32px }` (46px under 782px) corrects this; `.site-main`'s padding doesn't need a matching admin-bar adjustment since WP's own `html` margin already handles that part.

## Conditional enqueue mechanism

On `wp_enqueue_scripts`, for singular pages, `inc/components.php` reads the current post's flexible-content field **raw** (`get_field('page_components', $id, false)` — cheaper than the formatted version, safe outside the loop), collects the distinct `acf_fc_layout` values actually present, and enqueues only those components' CSS/JS. The global bundle (`assets/css/app.css` + `assets/js/app.js`, handle `tempo-app`) loads on every page regardless — that's where the color tokens, Tailwind base/reset, and site-wide chrome behavior (e.g. the nav toggle) live. Component-scoped assets declare `tempo-app` as a style dependency so they can rely on it.

## Coding standards

- Procedural functions, prefixed `tempo_`. No namespacing/PSR-4 — deliberate, keep it simple.
- WordPress Coding Standards via `composer exec phpcs` (`phpcs.xml.dist`, WordPress-Extra ruleset). Run it before committing.
- Escape all dynamic output. No raw `echo $field` — see any existing component's render file for the pattern.
- **ACF fields are PHP-only.** Never turn on ACF's "Local JSON" sync or export field groups through the UI — `fields.php` files are the single source of truth, they live in version control, and code review sees every field change.
- PHP 8.1+ target — feel free to use `match()`, typed properties, etc. where they genuinely simplify things (see `hero.php`'s alignment-to-class mapping). Don't reach for enums/readonly-heavy OOP in a theme this size just because the PHP version allows it.
- **Never use `@apply` in CSS files** — it's slower than plain CSS (Tailwind still has to resolve and expand every referenced utility at build time) and this theme's component `.css` files should stay minimal by design anyway (see "Adding a new component" above — utility classes belong in markup). When a component's `.css` file needs an actual design-token value, reference the real CSS custom property directly — `color: var(--color-primary);`, `font-size: var(--text-lg);`, `margin-top: calc(var(--spacing) * 4);` — never `@apply text-primary;`. Because these are plain custom properties (not a build-time-only construct), component `.css` files no longer need `@reference "../../assets/css/app.css";` either — that directive only exists to enable `@apply`/`theme()`, so drop it unless a file genuinely needs the `theme()` function for something `var()` can't express.

## Site options — `inc/options.php`

The theme has one ACF Options Page (`Theme Options` in wp-admin, menu slug `tempo-theme-options`) for site-specific content that isn't appropriate as a code-level token — currently the nav logo (Nav Settings tab), the footer's logo, tagline, and call-to-action title + link (Footer tab; `footer.php` is always `.theme-dark`, no Style picker), social links, address/phone/email, and an optional copyright override. Fields are declared in PHP via `acf_add_local_field_group()` on `acf/init`, the exact same pattern as component field groups (group key `group_tempo_options`, field keys `field_tempo_options_*`) — no Local JSON here either.

Always read options-page values through the `tempo_option( string $field, $default = '' )` helper, never `get_field( $field, 'option' )` directly — it returns `$default` both when ACF isn't active and when the field is genuinely empty, so call sites don't need their own `function_exists()` guards. This is the reference pattern for any future site-specific admin content (a phone number, a banner announcement, whatever) — add a field to this same group rather than inventing a second options page.

**This is different from colors/branding**, which deliberately stay code-level in `primitives.css`/`tokens.css` (see "Color tokens" above) — that decision hasn't changed. Options-page content is for things that are genuinely per-instance data (an address, a phone number), not design tokens a developer sets once per client fork.

Social link icons live in `inc/icons.php`: `tempo_get_social_platforms()` is the single source of truth for supported platform slugs/labels (reused by both the ACF select field's choices and the accessible link labels — can't drift apart), and `tempo_get_social_icon( string $platform ): string` returns trusted inline SVG (`fill="currentColor"`, so icons inherit whatever `text-*-fill` color is active in their scope — see "Theme scopes" above). To add a new platform: add it to `tempo_get_social_platforms()` and a new `match()` arm in `tempo_get_social_icon()`.

## Navigation — single-bar header, link styles, dropdowns

`header.php` renders one `.theme-light` bar (Figma node `2145:1633`): the nav logo on the left (`tempo_render_nav_logo()`: Theme Options → Nav Settings → Logo, field `nav_logo`, or the site name as a Sora wordmark), and the `primary` menu on the right with click-triggered dropdowns. It's inside `.tempo-container`, so the logo lines up with page content. Links are 24px apart (`gap-6`), and a button-styled item sits 32px from what comes before it (`ml-2`). Below `lg` (1024px, so a mega panel would still have room if one is swapped in) the menu collapses into a menu button that opens a full-screen panel with the same tree as accordions. There's only one header menu. The old Secondary Navigation location was removed when the header went from two rows to one.

**Button system** (`assets/css/buttons.css`): `.tempo-btn` + `.tempo-btn-primary`/`.tempo-btn-ghost`, plus `.tempo-link-arrow`. Reuse this for any future CTA — see `components/hero/hero.php`'s CTA link for the pattern. Reads the scoped `--color-button-*-fill` tokens, so buttons follow whichever `.theme-*` section they sit in (see "Element-level scoped roles" under "Theme scopes"). A button outside any `.theme-*` wrapper (e.g. the Hero CTA) gets the light scope via `:root`.

**Primary menu items** get a `link_style` field (`inc/navigation.php`, ACF field group `group_tempo_nav_item_style`, scoped to `nav_menu_item` location `location/primary`): Default, Primary Button, Ghost Button or Arrow Link, i.e. every option in `buttons.css`. `tempo_get_nav_link_style_class()` maps it to classes. It only applies to top-level items without children (desktop and mobile); dropdown triggers and dropdown links always render plain. If you add a button style to `buttons.css`, add it to this field's choices and that function's `match()` too.

**Panel type is a developer-only choice made by which file is `require`d, not a site setting, and not per-item.** `inc/navigation.php` requires exactly one of `inc/nav-panel-mega.php` or `inc/nav-panel-simple.php` (the other stays commented out right next to it) — this theme doesn't support mixing both panel types in the same nav. Both files define the same `tempo_render_nav_panel( WP_Post $item, array $children, string $panel_id, string $trigger_id ): void` function, so `tempo_render_primary_nav_item()` (in `inc/navigation.php`) always calls the same name regardless of which is active, and never branches on panel type itself.

**Primary menu items' CTA-card fields live inside `inc/nav-panel-mega.php`, not `inc/navigation.php`.** `group_tempo_nav_primary` (scoped to `location/primary`) — `use_as_cta_card`, `cta_card_image`, `cta_card_description` — is registered there specifically because those fields are meaningless with the simple dropdown: swap to `inc/nav-panel-simple.php` and the field group is never registered at all, so it simply doesn't appear in Appearance -> Menus. `inc/navigation.php` separately registers `group_tempo_nav_item_style` (the `link_style` field) unconditionally, since that one applies regardless of which panel file is active. The simple dropdown is the active panel today. ACF's `nav_menu_item` location support for `value => 'location/<key>'` is what scopes each group to the right menu; this only reflects correctly in a real wp-admin session — ACF sets the matching context (`acf_set_data('nav_menu_id', ...)`) itself when its own admin screen renders a specific menu, so testing this programmatically requires simulating that same context, not just calling `acf_get_field_groups()` cold.

**The nav tree isn't rendered by a `Walker_Nav_Menu`.** `tempo_get_primary_nav_tree()` / `tempo_build_nav_tree()` (`inc/navigation.php`) turn `wp_get_nav_menu_items()`'s flat array into a nested tree (request-cached via `static`), and `tempo_render_primary_nav_item()` / the active `tempo_render_nav_panel()` / `tempo_render_mobile_nav_item()` walk it directly — the mega panel's column-splitting/CTA-extraction logic doesn't fit the Walker's flat per-depth-level model.

**CTA card** (mega panel only, `inc/nav-panel-mega.php`): flag a level-2 item's `use_as_cta_card`, and it's pulled out of the left column and rendered as the right-column card instead, using its own **native** title/URL/target as the card's link (no separate CTA link fields) plus `cta_card_image`/`cta_card_description`. First-flagged-wins if more than one sibling under the same parent is flagged. On mobile, a flagged item just renders as an ordinary accordion link — no CTA treatment there, it only needs to stay reachable.

**CSS gotcha if you touch `navigation.css`**: `.tempo-nav-item` (the `<li>` wrapping a trigger) is only `position: relative` when it contains a `.tempo-nav-dropdown`, via `:has()` — never unconditionally. A mega panel needs `position: absolute` to resolve against `.tempo-nav-row` (the header's full-width bar), not the narrow trigger `<li>`; making `.tempo-nav-item` unconditionally relative breaks that and collapses the mega panel to trigger-width. (This exact bug happened once during this build — caught by an actual browser test, not by reading the markup, which is why one exists — see below.)

**Known v1 limitations, not oversights**: no arrow-key/roving-tabindex menu pattern (Tab-only keyboard operability, real `<button>`s so name/role/state is still correct); dropdowns are fully JS-dependent, no `<details>` fallback; the nav tree is only request-cached, not cached across requests — fine at typical marketing-site menu sizes, revisit only if it's actually measured as slow on a real client site.

**When you change anything in this system, verify it in a real browser, not just by reading the generated markup.** The mega-panel positioning bug above compiled clean, passed phpcs, and looked structurally correct in raw HTML — it only showed up as a collapsed, overlapping panel when actually rendered. A quick Playwright/`chromium-cli`-driven click-through (or just opening it in a browser) would have caught it immediately.

## Data-schema warning

Once a client site has real content, a component's `fields.php` sub-field **names** (not just keys) are effectively part of that site's database schema — ACF stores flexible-content row values keyed by field name. Renaming a sub-field's `name` after content exists means existing rows silently stop resolving (not a fatal error — the value is just gone). If a field genuinely needs renaming on a site with content, that requires a data migration, not just an edit to `fields.php`. The same applies to any other ACF field's `name` on a live site — options-page fields (`inc/options.php`) and the `nav_menu_item`-scoped fields (`inc/navigation.php`, `link_style`/`use_as_cta_card`/`cta_card_image`/`cta_card_description`) included, not just flexible-content sub-fields.

The same risk applies to `register_nav_menus()` location keys in `inc/setup.php` (currently `primary`, `footer_1`, `footer_2`): WordPress stores menu-to-location assignments keyed by that slug, so renaming one on a site that already has a menu assigned silently unassigns it — the menu itself survives, it just needs re-assigning in Appearance → Menus.

## What's deliberately out of scope (v1)

- No admin-editable brand colors — colors are code-level, developer-edited files by design (see "Color tokens" above). This is unrelated to the Theme Options page, which exists for site-specific content, not design tokens.
- No WooCommerce, no blog archive/category/tag template polish — this is a marketing-site core (front page, page, single, search, 404).
- No comments, anywhere. There's no `comments.php`, and `inc/comments.php` switches them off site-wide: post type support, open/count filters, comment feeds, the REST route, and the admin screens/menu/admin-bar bubble. Existing comments stay in the database, hidden. Don't add a comments template or `comments_template()` call back.
- No SEO meta tag output — the theme adds `add_theme_support('title-tag')` and otherwise defers entirely to whatever SEO plugin (Yoast/RankMath) the client site installs.
- No license-key/update-server infrastructure — this theme is distributed fork-per-client, not as a centrally-updated product.

If a task seems to require touching one of these areas, check with the person you're working with before building it — it may be an intentional v2 decision, not an oversight.
