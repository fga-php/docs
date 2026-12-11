---
title: "Documentation & deployment"
description: "Run this site locally, add a tool/framework/version, and publish it to GitHub Pages."
navigation:
  group: "Project"
  priority: 10
  label: "Documentation & deployment"
---
# Documentation & deployment

This site is a [HydePHP](https://hydephp.com) project. It is deployed to GitHub Pages at `https://fga-php.github.io/`.

## URL structure

The documentation is organized around tools, frameworks, and versions:

```text
/                                           Landing
/melange                                    Tool home
/melange/laravel                            Framework home
/melange/laravel/latest/docs                Documentation home
/melange/laravel/latest/docs/installation   Documentation page
/melange/vanilla/latest/docs                Another framework
/guides                                     Global FGA guides
/packages                                   Package reference
/contribute                                 Contribution guides
```

`latest` is a real documentation tree. Older versions can be added as sibling trees
without changing the docs shell.

## Local development

Requirements: PHP 8.2+ and Composer.

```bash
composer install
php hyde serve
```

The site is available at `http://localhost:8080`.

## Build

```bash
composer build
composer check-links
```

`composer build` does three things:

1. Compiles the Hyde site into `_site/`.
2. Rebuilds `search.json` with full, nested destinations.
3. Generates redirects for the old `/docs/...` URLs.

The link checker understands Hyde's clean URLs.

## Content structure

```text
_docs/
├── melange/
│   ├── laravel/latest/docs/       Laravel + Melange docs
│   └── vanilla/latest/docs/       PHP Vanilla + Melange docs
├── guides/                        Tool-independent FGA guides
├── packages/                      Package reference
├── contribute/                    Contribution guides
└── project/                       This section

_pages/
├── index.blade.php                Landing
├── melange/                        Tool and framework homes
├── openfga/
├── authzen/
└── spicedb/

_media/fga.css                     Design system
resources/views/fga/               Topbar, sidebar, TOC, and landing partials
resources/views/vendor/hyde/       Hyde layout overrides
config/documentation.php           Tools, frameworks, and versions
app/Support/DocsContext.php         Route context and navigation
bin/build-search.php               Nested search index
bin/build-redirects.php            Legacy URL redirects
```

## Adding a tool

1. Add the tool to `config/documentation.php`.
2. Add a tool icon partial under `resources/views/fga/icons/` and set its
   `icon` key in the tool entry. The icon appears beside the tool name in the
   docs sidebar.
3. Add a tool home under `_pages/<tool>/index.blade.php`.
4. When a client exists, add framework entries and a docs tree under
   `_docs/<tool>/<framework>/latest/docs/`.
5. Add the framework home under `_pages/<tool>/<framework>/index.blade.php`.
6. Add legacy redirects if the tool replaces an old docs path.
7. Run `composer build` and `composer check-links`.

The topbar and landing cards read the tool map automatically.

## Adding a framework

1. Add the framework to the tool's `frameworks` entry with its name, package,
   icon, and version.
2. Add `_docs/<tool>/<framework>/latest/docs/` with the same front matter
   conventions.
3. Add a framework home page.
4. Add a `docs_links` array and quickstart if the framework home should link to
   specific pages.
5. Add an icon partial under `resources/views/fga/icons/` if the framework is new.
6. Build and check links.

## Adding a version

1. Copy the current docs tree to `_docs/<tool>/<framework>/<version>/docs/`.
2. Add the version to `config/documentation.php` with its package version.
3. Add version-specific redirects if URLs changed.
4. Build and check links.

`latest` remains the landing target for tool and framework homes.

## Legacy URLs

The old `/docs/...` URLs are generated as static HTML redirects by
`bin/build-redirects.php`. Add new entries to that map whenever an existing page
moves.

## Theme and shell

The site uses a custom Hyde documentation shell:

- fixed topbar with tool navigation, search, and theme toggle
- left sidebar with framework/version selectors and grouped navigation
- right sidebar with a scroll-spy table of contents
- editorial typography from Bricolage Grotesque and IBM Plex Mono

The palette, typography, and layout styles live in `_media/fga.css`. Shell
partials live in `resources/views/fga/`.
