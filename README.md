# FGA PHP documentation

The documentation site for the [fga-php](https://github.com/fga-php) packages, built with
[HydePHP](https://hydephp.com). The landing page is a Blade page at `/`; documentation
is published at `/<tool>/<framework>/<version>/docs/`.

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

`composer build` compiles the site, rebuilds the nested search index, and writes legacy
redirects. `composer check-links` validates internal links and anchors, including clean URLs.

## URL structure

```text
/                                           Landing
/melange                                    Tool home
/melange/laravel                            Framework home
/melange/laravel/latest/docs                Documentation home
/melange/laravel/latest/docs/installation   Documentation page
/melange/vanilla/latest/docs                PHP Vanilla documentation
/guides                                     Global FGA guides
/packages                                   Package reference
/contribute                                 Contribution guides
/project                                    Documentation / deployment
```

## Content structure

```text
_docs/
├── melange/
│   ├── laravel/latest/docs/       Laravel + Melange docs
│   └── vanilla/latest/docs/       PHP Vanilla + Melange docs
├── guides/                        Tool-independent FGA guides
├── packages/                      Package reference
├── contribute/                    Contribution guides
└── project/                       Site documentation

_pages/
├── index.blade.php                Landing
├── melange/                       Tool and framework homes
├── openfga/
├── authzen/
└── spicedb/

_media/fga.css                     Design system
resources/views/fga/               Topbar, sidebar, TOC, and landing partials
resources/views/vendor/hyde/       Hyde layout overrides
config/documentation.php           Tool, framework, and version map
app/Support/DocsContext.php        Route context and sidebar navigation
bin/build-search.php               Nested search index
bin/build-redirects.php            Legacy /docs/... redirects
```

The tool/framework/version map in `config/documentation.php` drives the topbar, landing
cards, framework selector, and version selector. Adding a tool or framework is a content
+ config change; the shell reads the map at build time.

## Clean URLs

Hyde is configured with `pretty_urls`. GitHub Pages serves the generated `.html` files at
extensionless URLs, so links are written as:

```text
/melange/laravel/latest/docs/installation
```

## Deployment

GitHub Actions installs PHP and Composer dependencies, runs `composer build`, checks links,
and deploys `_site/` to GitHub Pages.

Repository: `fga-php/fga-php.github.io`  
Site: `https://fga-php.github.io/`

## License

MIT. See [LICENSE](LICENSE).
