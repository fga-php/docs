import { readdir, readFile, writeFile } from 'node:fs/promises';
import { join } from 'node:path';

const base = (process.env.DOCS_BASE ?? '/docs').replace(/\/$/, '');

if (base === '') {
  console.log('No base path configured; skipping link prefixing.');
  process.exit(0);
}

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

let changed = 0;

for await (const path of walk('dist')) {
  if (!path.endsWith('.html')) continue;

  const html = await readFile(path, 'utf8');
  const rewritten = html.replace(/href="(\/[^"]*)"/g, (match, href) => {
    if (href.startsWith('//')) return match;
    if (href === base || href.startsWith(`${base}/`)) return match;

    return `href="${base}${href === '/' ? '/' : href}"`;
  });

  if (rewritten !== html) {
    await writeFile(path, rewritten);
    changed++;
  }
}

console.log(`Prefixed internal links in ${changed} HTML file(s) with ${base}.`);
