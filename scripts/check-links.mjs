import { readdir, readFile } from 'node:fs/promises';
import { existsSync } from 'node:fs';
import { join, relative } from 'node:path';

const base = (process.env.DOCS_BASE ?? '/docs').replace(/\/$/, '');
const dist = 'dist';

async function* walk(directory) {
  for (const entry of await readdir(directory, { withFileTypes: true })) {
    const path = join(directory, entry.name);

    if (entry.isDirectory()) {
      yield* walk(path);
    } else {
      yield path;
    }
  }
}

function targetFor(href) {
  if (href === base || href === `${base}/`) return join(dist, 'index.html');
  if (!href.startsWith(`${base}/`)) return null;

  const path = href.slice(base.length + 1).split('#')[0].split('?')[0];

  if (path === '' || path.endsWith('/')) return join(dist, path, 'index.html');

  const lastSegment = path.split('/').at(-1) ?? '';
  if (lastSegment.includes('.')) return join(dist, path);

  return join(dist, path, 'index.html');
}

function anchorsIn(html) {
  return new Set([...html.matchAll(/\sid="([^"]+)"/g)].map((match) => match[1]));
}

const pages = [];
for await (const path of walk(dist)) {
  if (path.endsWith('.html')) pages.push(path);
}

const broken = new Set();
const missingAnchors = new Set();
const cache = new Map();

for (const page of pages) {
  const html = await readFile(page, 'utf8');

  for (const match of html.matchAll(/href="([^"]+)"/g)) {
    const href = match[1];

    if (!href.startsWith('/')) continue;

    const target = targetFor(href);
    if (target === null) {
      broken.add(`${relative(dist, page)} -> ${href} (outside ${base})`);
      continue;
    }

    if (!existsSync(target)) {
      broken.add(`${relative(dist, page)} -> ${href}`);
      continue;
    }

    const hash = href.split('#')[1];
    if (hash) {
      let targetHtml = cache.get(target);
      if (targetHtml === undefined) {
        targetHtml = await readFile(target, 'utf8');
        cache.set(target, targetHtml);
      }

      if (!anchorsIn(targetHtml).has(hash)) {
        missingAnchors.add(`${relative(dist, page)} -> ${href}`);
      }
    }
  }
}

if (broken.size > 0 || missingAnchors.size > 0) {
  if (broken.size > 0) {
    console.error(`Broken internal links (${broken.size}):`);
    for (const link of broken) console.error(`  ${link}`);
  }

  if (missingAnchors.size > 0) {
    console.error(`Missing anchors (${missingAnchors.size}):`);
    for (const link of missingAnchors) console.error(`  ${link}`);
  }

  process.exit(1);
}

console.log(`Checked ${pages.length} pages; no broken internal links or anchors.`);
