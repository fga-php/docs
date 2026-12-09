# FGA PHP documentation

The documentation site for the [fga-php](https://github.com/fga-php) packages, built with
[Astro Starlight](https://starlight.astro.build) and the
[Six Starlight theme](https://github.com/six-tech/Six.StarlightTheme).

## Local development

Requirements: Node.js 22 and pnpm 9.

```bash
pnpm install
pnpm dev
```

The development server runs with a root base path so that links written as `/concepts/...`
work locally.

## Build and verify

```bash
pnpm check    # Astro and TypeScript checks
pnpm build    # production build for /docs/
pnpm links    # internal link and anchor check
pnpm verify   # all of the above
```

The production site is published at <https://fga-php.github.io/docs/>. The build defaults to
the `/docs` base path. A post-build script prefixes root-relative links, and the link checker
validates the generated site.

To build for a custom domain at the root, set `DOCS_SITE` and `DOCS_BASE`:

```bash
DOCS_SITE=https://docs.example.com DOCS_BASE=/ pnpm build
```

## Content structure

Pages live in `src/content/docs`. The sidebar is defined in `src/sidebar.mjs`.

- `start/` — onboarding, compatibility, project map
- `integrations/` — framework integration guides
- `clients/` — FGA client guides and engine/protocol introductions
- `concepts/` — FGA concepts and the roles-to-FGA translation
- `packages/` — package-level reference for application and package developers
- `extending/` — guides for adding clients and framework integrations
- `project/` — repository and documentation information

## Theme version

The theme is pinned to its tested Astro 5 / Starlight 0.35 stack. Upgrade the theme, Astro, and
Starlight together, then run `pnpm verify`.

## License

MIT. See [LICENSE](LICENSE).
