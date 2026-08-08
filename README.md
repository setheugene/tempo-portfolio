# Tempo

A component-driven WordPress starter theme. Pages are built from an ACF Pro Flexible Content field, where each layout is a self-contained component (fields.php + PHP template + scoped CSS + scoped JS). Styling is Tailwind CSS v4, built with Vite.

See [CLAUDE.md](./CLAUDE.md) for the full architecture reference and the "adding a new component" checklist — that document is kept up to date and is the source of truth for how this theme works.

## Requirements

- PHP 8.1+, WordPress 6.4+
- [ACF Pro](https://www.advancedcustomfields.com/pro/) active (flexible content fields require the Pro version)
- Node 22 (see `.nvmrc` — `nvm use`)

## Getting started

```bash
npm install
npm run dev      # Vite dev server + HMR
```

Activate the theme in wp-admin, then edit a Page and add rows to the "Components" field.

```bash
npm run build     # production build, run before shipping
npm run make:component -- <slug>   # scaffold a new component
```

## Reskinning for a new client

Edit `assets/css/tokens.css` — the theme's entire color palette lives in one `@theme` block. Keep the variable names as-is; only change the values.

## Coding standards

```bash
composer install
composer exec phpcs   # WordPress-Extra ruleset
```
