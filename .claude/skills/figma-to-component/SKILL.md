---
name: figma-to-component
description: Turn a Figma frame into a Tempo theme component (or update one, or re-sync color/type tokens from Figma variables) using the remote Figma MCP server. Use whenever the user pastes a figma.com/design link, asks to "implement this design/frame/section", build a component from Figma, or compare the theme's tokens with Figma's variables. In this repo it replaces the Figma plugin's generic implement-design skill, whose React-first output doesn't fit a PHP/ACF theme.
---

# Figma → Tempo component

Figma's MCP output is React + Tailwind with raw hex values and absolute positioning. Treat it as a **description of the design**, never as code to adapt line by line. The output of this workflow is a normal Tempo component that follows every rule in `CLAUDE.md`. Re-read the parts of CLAUDE.md you touch (Style field, theme scopes, spacing, motion, typography) if they're not already in context.

Worked example: `components/card-content/` (Figma node `2141:1580` in the "Portfolio" file). Its sticky intro, second scope picker, masked topo background and staggered grid all came out of this workflow.

## 0. Check the tools are there

You need the Figma MCP tools (`get_design_context`, `get_screenshot`, `get_variable_defs`, `get_metadata`), from the remote server `https://mcp.figma.com/mcp` installed by the official plugin (`figma@claude-plugins-official`). If they aren't loaded, **stop**: tell the user to run `/mcp` and authenticate `figma`, or to install the plugin with `/plugin install figma@claude-plugins-official`, then start a new session. Don't guess the design from a description, and don't fall back to the desktop server.

## 1. Parse the link

`https://www.figma.com/design/<fileKey>/<name>?node-id=2141-1580` gives you the fileKey and nodeId `2141:1580` (swap `-` for `:`). The remote server works **only from links**, not from what's selected in the Figma app. If the user's link has no `node-id`, ask for a "Copy link to selection" link to the specific frame.

One component per frame. If the link points at a whole page, use `get_metadata` to list its frames, then ask which section to build, or build them one at a time.

## 2. Fetch once and save everything

Make each call once per node and save the result to the session scratchpad, so later steps re-read the files instead of calling again (rate limits are per minute).

1. `get_metadata`, only if the frame is large or `get_design_context` comes back truncated. Then fetch the child nodes you need.
2. `get_design_context` with `clientLanguages: "php,css"` and `clientFrameworks: "wordpress,tailwind"`. This gives structure, copy, sizes, text styles, variable names and asset URLs.
3. `get_screenshot`, the visual reference you'll compare against in step 6. Look at it before reading the code: the picture shows the intent better than the absolute coordinates do.
4. `get_variable_defs` gives the Figma variable names and values used in the node. That's your input for step 3.

Also read any annotations or dev-mode notes in the context. Behavior the user describes in their message (sticky, scroll, hover) beats what a static frame can show.

## 3. Translate into Tempo

### Colors: never a hex, never a primitive

| Figma variable / value | Tempo |
|---|---|
| Section background (`background/fill`) | The **Style field**: `tempo_style_field( '<slug_underscored>' )` first in the Options tab (CLAUDE.md "Field tabs"), root gets `theme-<style> bg-background-fill text-foreground-fill`. Pick the field's `default_value` (`'light'`/`'dark'`/`'accent'`) to match the frame: `#EEF2F8` (light-1) = accent, `#165480` (dark-1) = dark, white = light. |
| A nested surface in a *different* mode than the section (e.g. dark cards on an accent section) | A second picker: `tempo_style_field( '<slug>', array( 'name' => 'card_style', 'label' => ..., 'default_value' => 'dark' ) )`. Put `theme-<card_style> bg-background-fill text-foreground-fill` on each card (see card-content). |
| `text/heading` | `text-heading-fill` |
| `text/body` | `text-foreground-fill` (or `text-muted-foreground-fill` for secondary copy) |
| `hex codes/<x>` used directly on an element | Find the `-fill` role that resolves to that primitive in the relevant scope (`assets/css/theme-*.css`). Never `--hex-codes-*` or the hex in a component. |
| `primary button/*`, `ghost button/*` | `<a class="tempo-btn tempo-btn-primary">` / `tempo-btn-ghost` (`assets/css/buttons.css`). Don't restyle buttons per component. |
| Black overlay on an image | `bg-black/<n>`, never a token (CLAUDE.md "Color tokens"). |
| Decorative line art / pattern in one color | Download the SVG and use it as a CSS `mask` over a `-fill` color in `<slug>.css`, so it follows the scope (`card-content.css`, `home-hero.css`). Figma's stroke color+opacity → `color-mix(in srgb, var(--color-<role>-fill) <n>%, transparent)`. |

If a variable has **no** matching role (a new hex, or a role missing from the scope files), stop and tell the user. Propose the `primitives.css` / `theme-*.css` / `tokens.css` change instead of hardcoding it. Same for a gap between Figma and code values, e.g. Figma's `Button Radius` is 4px while `.tempo-btn` uses `--radius-md` (8px). Flag it; don't fork the button for one component.

### Type: Figma text style → utility

| Figma style | Utility |
|---|---|
| Heading One (16px eyebrow) | `text-heading-1` |
| Heading Two…Six | `text-heading-2` … `text-heading-6` |
| Paragraph Default / Large | `text-paragraph` (the body default, usually no class) / `text-paragraph-lg` |
| Paragraph Small (Sora in Figma) | `text-paragraph-sm font-heading` |

Pick the **semantic level** from the document outline (section title `h2`, card title `h3`), separately from the visual style. Text set in a heading style that isn't a heading (e.g. a CTA tagline in a `<p>`) also gets `font-heading`. Don't use Tailwind's generic `text-xl font-bold` scale.

### Layout: rebuild the intent, not the coordinates

- **Outer frame padding → `.theme-spacing` + `.tempo-container`**, not pixel offsets. Figma frames are usually 1270–1440 wide with content inset about 50px. That's the container, not a margin to copy.
- **Absolute positions → a real grid.** Add up the widths: e.g. 369 + 32 + 368 + 32 + 368 = 1169 is `lg:grid-cols-3 gap-8`. Column gaps are always `gap-8` (32px).
- **Radii:** Figma `Card Radius` (8) is `rounded-md`.
- **Spacing between text blocks** comes from the base flow rule (20px below text, 32px before a button). Only add `mb-*`/`gap-*` where Figma clearly differs (e.g. 16px title→description becomes `mb-4`).
- **Fixed heights in Figma** (`h-[282px]` on a card) are almost always a layout artifact. Let content set the height.
- **Mobile:** Figma usually only has desktop. Stack to one column below `md`/`lg`, and say what you chose.
- **Uneven gaps / one-off sizes** (13px here, 60px there; one card at 16px text while the rest are 18px) are usually slips. Normalize to the system and list each one as a deliberate deviation in your final report.

### Content → ACF fields

- **A content block (eyebrow, headline, copy, buttons) is one WYSIWYG field**, not separate eyebrow/headline/intro/`cta_text`/`cta_url` fields. This is the user's standing preference. Editors build the block with the Formats menu. Color its headings with scoped `:where()` rules (`full-screen-left-right.css`). All fields are optional (no `required`). Repeated items become a repeater (`layout: block`).
- Derived content isn't a field. Step numbers (`01.`) come from the row index, and the list is an `<ol role="list">` with the visible number `aria-hidden`.
- Buttons go inside that WYSIWYG (Formats → Buttons), as in CTA Banner / Home Hero. The exception is a button that has to sit apart from the copy, e.g. pinned to the very bottom of a card: give it its own field(s) rendered after the WYSIWYG. Use an ACF `link` field for a plain link. Use text + `file` fields with `<a download>` for a download, as Scrolling Cards' sticky card does.
- Keys `field_tempo_<slug_underscored>_<name>`. Field **names** become DB schema once content exists, so choose them carefully (CLAUDE.md "Data-schema warning").

## 4. Assets

- Download every image/SVG from the asset URLs in `get_design_context` into `assets/img/` (or use a file the user points to). **Never hotlink a Figma asset URL**: they expire.
- Open SVGs before using them. Remove embedded metadata blobs (C2PA manifests, editor data) if the user agrees, and check a pattern actually tiles (render it repeated) before using `repeat`.
- Raster images that editors would change per site (photos, avatars, logos) are ACF image fields, not theme assets.

## 5. Build

Follow CLAUDE.md's "Adding a new component" checklist, plus:

- `npm run make:component -- <slug>`, then **set `'_draft' => false`** in `fields.php` right away (the user's standing preference; the scaffold defaults to `true`).
- Defensive rendering: read fields, filter blank repeater rows, `return;` before any markup if nothing meaningful is filled in.
- `.fade-in` on content wrappers only, never on the root, card backgrounds or `<img>`.
- Motion and scroll behavior in **CSS only** where possible. `position: sticky` needs no `overflow: hidden|auto|scroll` on any ancestor up to the viewport (use `overflow: clip` if you must clip). Offset sticky elements by `var(--nav-height)` plus the WP admin bar (32px at ≥782px, see `card-content.css`). No parallax or scroll-linked effects, ever.
- Delete `<slug>.js` if there's no behavior, and `<slug>.css` if utilities cover everything.

## 6. Verify (all of it, before reporting)

Use Node 18+ (`.nvmrc` says 22; the shell default may be 16, so run `nvm use` or put a newer node first on PATH).

1. `npm run build`
2. `composer exec phpcs -- components/<slug>` (plus any `inc/` file you touched)
3. **Browser preview** against the built CSS, no database needed. Write a fixture JSON to the scratchpad holding the Figma copy, including one blank repeater row to prove filtering, then run:
   ```bash
   node .claude/skills/figma-to-component/scripts/preview.mjs <slug> <fixture.json> \
     --out <scratchpad>/preview --widths 1280,390 [--scroll 0,900 --probe <selector>]
   ```
   The fixture format is documented in `scripts/render.php` (`_above`/`_below` set the neighbor sections' scopes, image fields take URLs). If the template calls a WP/theme function the harness doesn't stub, add a stub to `render.php`.
4. **Look at** the screenshots next to the Figma screenshot from step 2 at desktop width, then check mobile. For sticky/scroll behavior, use `--scroll` + `--probe` and check the logged `top` values (e.g. nav 117 + 80 = 197 at ≥1024px).
5. Also check the component in another Style (edit the fixture's `style`) so tokens, not hexes, are doing the work.

The harness doesn't cover the real header, `animate.js` reveals, or ACF in wp-admin. Tell the user to reload wp-admin (ACF registers layouts on `acf/init`) and place the component on a real page.

## 7. Report

Tell the user:
- What was built, and where.
- The fields editors get.
- How behavior was achieved.
- What you verified, with real numbers.
- **Every deliberate deviation from the Figma frame**, and why.
- Any token gaps you flagged.

Don't commit unless asked.
