<?php

declare(strict_types=1);

/**
 * Check internal links and anchors in the compiled Hyde site.
 */
$site = realpath(__DIR__ . '/../_site') ?: __DIR__ . '/../_site';

if (! is_dir($site)) {
    fwrite(STDERR, "The compiled site was not found at {$site}. Run `php hyde build` first.\n");
    exit(1);
}

$files = [];
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($site, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'html') {
        $files[] = $file->getPathname();
    }
}

$broken = [];
$anchors = [];

$idsFor = static function (string $path) use (&$anchors): array {
    if (! isset($anchors[$path])) {
        $html = (string) file_get_contents($path);
        preg_match_all('/\sid="([^"]+)"/', $html, $matches);
        $anchors[$path] = array_fill_keys($matches[1], true);
    }

    return $anchors[$path];
};

$resolve = static function (string $base, string $link) use ($site): ?string {
    $link = html_entity_decode($link);
    $link = preg_split('/[?#]/', $link, 2)[0] ?? '';

    if ($link === '' || str_starts_with($link, 'http://') || str_starts_with($link, 'https://') || str_starts_with($link, '//') || str_starts_with($link, 'mailto:') || str_starts_with($link, 'tel:') || str_starts_with($link, 'data:')) {
        return null;
    }

    if (str_starts_with($link, '/')) {
        $path = $site . $link;
    } else {
        $path = dirname($base) . '/' . $link;
    }

    $path = str_replace('\\', '/', $path);

    // Normalize .. and . segments without requiring the file to exist.
    $parts = [];
    foreach (explode('/', $path) as $part) {
        if ($part === '' || $part === '.') {
            continue;
        }

        if ($part === '..') {
            array_pop($parts);
            continue;
        }

        $parts[] = $part;
    }

    $normalized = '/' . implode('/', $parts);

    if ($normalized === $site || $normalized === $site . '/') {
        return $site . '/index.html';
    }

    if (str_ends_with($normalized, '/')) {
        return $normalized . 'index.html';
    }

    if (is_file($normalized)) {
        return $normalized;
    }

    if (is_file($normalized . '.html')) {
        return $normalized . '.html';
    }

    if (is_file($normalized . '/index.html')) {
        return $normalized . '/index.html';
    }

    return $normalized;
};

foreach ($files as $file) {
    $html = (string) file_get_contents($file);

    preg_match_all('/(?<!:)(?:href|src)="([^"]+)"/', $html, $matches);

    foreach ($matches[1] as $link) {
        $target = $resolve($file, $link);

        if ($target === null) {
            continue;
        }

        if (! is_file($target)) {
            $broken[] = relative_path($file, $site) . ' -> ' . $link;
            continue;
        }

        if (preg_match('/#([^"#]+)$/', html_entity_decode($link), $anchor) === 1) {
            $ids = $idsFor($target);
            if (! isset($ids[$anchor[1]])) {
                $broken[] = relative_path($file, $site) . ' -> ' . $link . ' (missing anchor)';
            }
        }
    }
}

function relative_path(string $path, string $root): string
{
    return ltrim(str_replace($root, '', $path), '/');
}

if ($broken !== []) {
    fwrite(STDERR, "Broken internal links (" . count($broken) . "):\n");
    foreach (array_unique($broken) as $link) {
        fwrite(STDERR, "  {$link}\n");
    }
    exit(1);
}

echo 'Checked ' . count($files) . " pages; no broken internal links or anchors.\n";
