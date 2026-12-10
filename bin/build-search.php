<?php

declare(strict_types=1);

/**
 * Build a search index for the nested documentation tree.
 *
 * Hyde's default index links by page basename, which is insufficient once docs
 * are nested under tool/framework/version paths. This script reads the compiled
 * HTML and writes a clean, full-destination index for the existing search UI.
 */
$site = realpath(__DIR__ . '/../_site');

if ($site === false) {
    fwrite(STDERR, "The compiled site was not found. Run `php hyde build` first.\n");
    exit(1);
}

$docConfig = require __DIR__ . '/../config/documentation.php';
$index = [];
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($site, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if (! $file->isFile() || $file->getExtension() !== 'html') {
        continue;
    }

    $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($site) + 1));

    if (! isDocumentationPage($relative)) {
        continue;
    }

    $html = (string) file_get_contents($file->getPathname());
    $dom = new DOMDocument();

    if (! @$dom->loadHTML($html)) {
        continue;
    }

    $xpath = new DOMXPath($dom);
    $titleNode = $xpath->query('//*[@id="document"]//h1')->item(0);
    $contentNode = $xpath->query('//*[@id="document-main-content"]')->item(0);

    if ($contentNode !== null) {
        foreach ($xpath->query('.//a[contains(@class, "heading-permalink")]', $contentNode) as $permalink) {
            $permalink->parentNode?->removeChild($permalink);
        }
    }

    $title = trim($titleNode?->textContent ?? '');
    $content = trim((string) preg_replace('/\s+/', ' ', $contentNode?->textContent ?? ''));

    if ($title === '' || $content === '') {
        continue;
    }

    $context = contextFor($relative);
    $destination = destinationFor($relative);
    $slug = str_replace(['.html', '/index'], ['', ''], $relative);

    $index[] = [
        'slug' => $slug,
        'title' => $context !== '' && $title !== $context ? "{$title} — {$context}" : $title,
        'content' => $content,
        'destination' => $destination,
    ];
}

usort($index, static fn(array $a, array $b): int => strcmp($a['slug'], $b['slug']));

file_put_contents(
    $site . '/search.json',
    json_encode($index, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
);

echo 'Wrote search.json with ' . count($index) . " documentation pages.\n";

function isDocumentationPage(string $relative): bool
{
    if ($relative === 'search.html' || $relative === '404.html') {
        return false;
    }

    if (str_starts_with($relative, 'melange/')) {
        return str_contains($relative, '/docs/');
    }

    return str_starts_with($relative, 'guides/')
        || str_starts_with($relative, 'packages/')
        || str_starts_with($relative, 'contribute/')
        || str_starts_with($relative, 'project/');
}

function destinationFor(string $relative): string
{
    $path = '/' . str_replace('.html', '', $relative);

    if (str_ends_with($path, '/index')) {
        return rtrim(substr($path, 0, -5), '/') . '/';
    }

    return $path;
}

function contextFor(string $relative): string
{
    if (preg_match('#^([^/]+)/([^/]+)/([^/]+)/docs/#', $relative, $matches) === 1) {
        global $docConfig;

        $tool = $docConfig['tools'][$matches[1]]['name'] ?? ucfirst($matches[1]);
        $framework = $docConfig['tools'][$matches[1]]['frameworks'][$matches[2]]['name'] ?? ucfirst($matches[2]);

        return "{$tool} / {$framework}";
    }

    return match (true) {
        str_starts_with($relative, 'guides/') => 'Guides',
        str_starts_with($relative, 'packages/') => 'Packages',
        str_starts_with($relative, 'contribute/') => 'Contribute',
        str_starts_with($relative, 'project/') => 'Project',
        default => '',
    };
}
