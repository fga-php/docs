# FGA PHP documentation

The documentation site for the [fga-php](https://github.com/fga-php) packages, built with
[HydePHP](https://hydephp.com). The landing page is a Blade page at `/`; the guides are Markdown
files in `_docs/` and are published under `/docs/`.

## Local development

Requirements: PHP 8.2+ and Composer.

```bash
composer install
php hyde serve
```

The site is available at `http://localhost:8080`.

## Build and verify

```bash
composer build
composer check-links
```

`composer build` writes the static site to `_site/`. `composer check-links` validates internal
links and anchors in the compiled output.

## Content structure

```text
_docs/               documentation pages (Markdown)
_pages/              landing page and 404 (Blade)
_media/              logo, favicon, and social image
config/              Hyde and documentation configuration
resources/views/fga/ custom topbar, sidebar, and table-of-contents partials
_media/fga.css       documentation design system
resources/views/     small Hyde overrides for branding and layout
bin/                 link checker
```

The documentation sidebar is generated from `_docs/`. Ordering and grouping come from front
matter:

```yaml
navigation:
  group: "Start Here"
  priority: 10
  label: "Getting started"
```

The public docs URL is `https://fga-php.github.io/docs/`. Internal links use the compiled `.html`
paths, for example `/docs/getting-started.html`.

## Deployment

GitHub Actions installs PHP and Composer dependencies, runs `php hyde build`, checks the generated
links, and deploys `_site/` to GitHub Pages.

Repository: `fga-php/fga-php.github.io`  
Site: `https://fga-php.github.io/`

## License

MIT. See [LICENSE](LICENSE).
