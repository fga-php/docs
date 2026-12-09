---
title: "Documentation & deployment"
description: "Run this site locally, add pages, and publish it to GitHub Pages."
navigation:
  priority: 90
  label: "Documentation & deployment"
---

# Documentation & deployment

This site is a [HydePHP](https://hydephp.com) project. The landing page is a Blade page at `/`; the guides live in `_docs/` and are published under `/docs/`. The site is deployed to GitHub Pages at `https://fga-php.github.io/`.

## Requirements

- PHP 8.2 or newer
- Composer
- No Node.js requirement for the default theme

## Local development

```bash
composer install
php hyde serve
```

The site is available at `http://localhost:8080`.

## Build

```bash
php hyde build
```

The static site is written to `_site/`. The build generates:

- the Blade landing page at `_site/index.html`
- documentation pages under `_site/docs/`
- the documentation search index
- the sitemap

## Content structure

```text
_docs/
├── getting-started.md
├── start/            onboarding and compatibility
├── integrations/     framework guides
├── clients/          client and engine pages
├── concepts/         FGA concepts
├── packages/         package reference
├── extending/        contribution guides
└── project/          this page

_pages/
├── index.blade.php   landing page
└── 404.blade.php     not-found page

_media/               logo, favicon, and social image
config/               Hyde and documentation configuration
resources/views/      optional Blade overrides
```

The documentation sidebar is generated from `_docs/`. Page order and grouping come from front matter:

```yaml
navigation:
  group: "Start Here"
  priority: 10
  label: "Getting started"
```

Lower priority numbers appear first. Use a page's front matter rather than a hand-written sidebar.

## Links

Internal links point at the compiled `.html` files:

```md
[Roles to FGA](/docs/concepts/roles-to-fga.html)
```

Use the full public path (`/docs/...`) so links work from the landing page and from nested documentation pages.

## Deployment

The GitHub Actions workflow:

1. Installs PHP and Composer dependencies.
2. Runs `php hyde build`.
3. Uploads `_site` as a Pages artifact.
4. Deploys to GitHub Pages.

Create the repository as `fga-php.github.io`, set **Settings → Pages → Source** to **GitHub Actions**, and push `main`.

## Custom domain

To move to a custom domain later:

1. Set `SITE_URL` to the new domain in the deploy workflow.
2. Add `_media/CNAME` or configure the domain in GitHub Pages.
3. Rebuild and verify the sitemap and canonical URLs.

## Theme customization

The documentation shell has its own design system:

- `_media/fga.css` contains the palette, typography, topbar, sidebar, article, and right-hand table-of-contents styles.
- `resources/views/fga/` contains the topbar, left navigation, and right TOC partials.
- `resources/views/vendor/hyde/layouts/docs.blade.php` assembles the three-column documentation layout.
- `_pages/index.blade.php` is the landing page.
- `resources/views/vendor/hyde/` contains small overrides for the site head and landing navigation.

The docs layout has:

1. A fixed topbar with primary navigation, search, and theme toggle.
2. A sticky left sidebar with grouped documentation navigation.
3. A sticky right sidebar generated from the current page's headings.
4. A scroll-spy script that highlights the active section in the right sidebar.

The organization avatar lives in `_media/logo.jpg`; the favicon and social image are in `_media/`.

Hyde's views can be published and customized further with `php hyde publish:views`. Prefer configuration and small overrides over copying the entire theme.
