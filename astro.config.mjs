import starlight from '@astrojs/starlight';
import starlightThemeSix from '@six-tech/starlight-theme-six';
import tailwindcss from '@tailwindcss/vite';
import { defineConfig } from 'astro/config';

import { sidebar } from './src/sidebar.mjs';

const site = process.env.DOCS_SITE ?? 'https://fga-php.github.io';
const base = process.env.DOCS_BASE ?? '/docs';

function withBase(path) {
  const root = base.replace(/\/$/, '');
  return `${root}/${path.replace(/^\//, '')}`;
}

export default defineConfig({
  site,
  base,
  integrations: [
    starlight({
      title: 'FGA PHP',
      description:
        'Fine-grained authorization for PHP: framework integrations, FGA clients, and the ideas behind them.',
      logo: {
        light: './src/assets/logo.jpg',
        dark: './src/assets/logo.jpg',
        alt: 'FGA PHP',
      },
      head: [
        {
          tag: 'link',
          attrs: { rel: 'icon', type: 'image/png', href: withBase('/favicon.png') },
        },
        {
          tag: 'link',
          attrs: { rel: 'apple-touch-icon', href: withBase('/apple-touch-icon.png') },
        },
        {
          tag: 'meta',
          attrs: { property: 'og:image', content: `${site}${withBase('/og.png')}` },
        },
        {
          tag: 'meta',
          attrs: { property: 'og:image:width', content: '1200' },
        },
        {
          tag: 'meta',
          attrs: { property: 'og:image:height', content: '630' },
        },
        {
          tag: 'meta',
          attrs: { name: 'twitter:card', content: 'summary_large_image' },
        },
        {
          tag: 'meta',
          attrs: { name: 'theme-color', content: '#0b0d10' },
        },
      ],
      customCss: ['./src/styles/global.css'],
      lastUpdated: true,
      editLink: {
        baseUrl: 'https://github.com/fga-php/docs/edit/main/src/content/docs/',
      },
      tableOfContents: {
        minHeadingLevel: 2,
        maxHeadingLevel: 4,
      },
      plugins: [
        starlightThemeSix({
          navLinks: [
            { label: 'Docs', link: '/getting-started/' },
            { label: 'Integrations', link: '/integrations/' },
            { label: 'Clients', link: '/clients/' },
            { label: 'Packages', link: '/packages/' },
          ],
          footerText: 'MIT licensed. Built by the fga-php community.',
        }),
      ],
      social: [
        {
          icon: 'github',
          label: 'GitHub',
          href: 'https://github.com/fga-php',
        },
      ],
      sidebar,
    }),
  ],
  vite: {
    plugins: [tailwindcss()],
  },
});
