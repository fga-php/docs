<?php

declare(strict_types=1);

/**
 * Generate static redirects for the old /docs/... documentation URLs.
 *
 * GitHub Pages has no server-side redirect configuration, so a tiny HTML page
 * with a canonical URL and meta refresh is the portable option.
 */
$site = realpath(__DIR__ . '/../_site');

if ($site === false) {
    fwrite(STDERR, "The compiled site was not found. Run `php hyde build` first.\n");
    exit(1);
}

$base = rtrim(getenv('SITE_URL') ?: 'https://fga-php.github.io', '/');

$redirects = [
    '/docs' => '/guides/',
    '/docs/' => '/guides/',
    '/docs/index.html' => '/guides/',
    '/docs/getting-started.html' => '/guides/getting-started',
    '/docs/start/choose-your-stack.html' => '/guides/choose-your-stack',
    '/docs/start/project-map.html' => '/guides/project-map',
    '/docs/start/compatibility.html' => '/guides/compatibility',
    '/docs/concepts/fine-grained-authorization.html' => '/guides/fine-grained-authorization',
    '/docs/concepts/roles-to-fga.html' => '/guides/roles-to-fga',
    '/docs/concepts/openfga-model.html' => '/guides/openfga-model',
    '/docs/concepts/patterns.html' => '/guides/authorization-patterns',
    '/docs/clients/index.html' => '/melange',
    '/docs/clients/choosing-an-engine.html' => '/guides/choosing-an-engine',
    '/docs/clients/openfga.html' => '/openfga',
    '/docs/clients/authzen.html' => '/authzen',
    '/docs/clients/spicedb.html' => '/guides/choosing-an-engine',
    '/spicedb' => '/guides/choosing-an-engine',
    '/spicedb/' => '/guides/choosing-an-engine',
    '/docs/clients/melange/index.html' => '/melange/vanilla/latest/docs/',
    '/docs/clients/melange/configuration.html' => '/melange/vanilla/latest/docs/configuration',
    '/docs/clients/melange/evaluation.html' => '/melange/vanilla/latest/docs/evaluation',
    '/docs/clients/melange/search-and-debug.html' => '/melange/vanilla/latest/docs/search-and-debug',
    '/docs/clients/melange/limits-and-errors.html' => '/melange/vanilla/latest/docs/limits-and-errors',
    '/docs/integrations/index.html' => '/melange',
    '/docs/integrations/laravel.html' => '/melange/laravel/latest/docs/driver-agnostic',
    '/docs/integrations/building-an-integration.html' => '/contribute/building-an-integration',
    '/docs/integrations/laravel-melange/index.html' => '/melange/laravel/latest/docs/',
    '/docs/integrations/laravel-melange/installation.html' => '/melange/laravel/latest/docs/installation',
    '/docs/integrations/laravel-melange/configuration.html' => '/melange/laravel/latest/docs/configuration',
    '/docs/integrations/laravel-melange/schema-and-tuples.html' => '/melange/laravel/latest/docs/schema-and-tuples',
    '/docs/integrations/laravel-melange/migrations-and-generation.html' => '/melange/laravel/latest/docs/migrations-and-generation',
    '/docs/integrations/laravel-melange/authorization.html' => '/melange/laravel/latest/docs/authorization',
    '/docs/integrations/laravel-melange/querying-and-search.html' => '/melange/laravel/latest/docs/querying-and-search',
    '/docs/integrations/laravel-melange/commands.html' => '/melange/laravel/latest/docs/commands',
    '/docs/integrations/laravel-melange/testing.html' => '/melange/laravel/latest/docs/testing',
    '/docs/integrations/laravel-melange/production-and-troubleshooting.html' => '/melange/laravel/latest/docs/production-and-troubleshooting',
    '/docs/packages/index.html' => '/packages/',
    '/docs/packages/fga.html' => '/packages/fga',
    '/docs/packages/laravel.html' => '/packages/laravel',
    '/docs/packages/melange.html' => '/packages/melange',
    '/docs/packages/melange-laravel.html' => '/packages/melange-laravel',
    '/docs/extending/adding-a-client.html' => '/contribute/adding-a-client',
    '/docs/extending/adding-a-framework.html' => '/contribute/adding-a-framework',
    '/docs/extending/roadmap.html' => '/contribute/roadmap',
    '/docs/project/documentation.html' => '/project/documentation',
];

foreach ($redirects as $from => $to) {
    $path = $site . $from;

    if (str_ends_with($path, '/')) {
        $path .= 'index.html';
    }

    if (! str_ends_with($path, '.html')) {
        $path .= '.html';
    }

    $target = $base . $to;
    $targetJson = json_encode($target, JSON_UNESCAPED_SLASHES);
    $html = <<<HTML
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta http-equiv="refresh" content="0; url={$target}">
    <link rel="canonical" href="{$target}">
    <title>Redirecting…</title>
</head>
<body>
    <p>This page moved to <a href="{$target}">{$target}</a>.</p>
    <script>location.replace(__TARGET__);</script>
</body>
</html>
HTML;

    if (! is_dir(dirname($path))) {
        mkdir(dirname($path), 0777, true);
    }

    $html = str_replace('__TARGET__', $targetJson, $html);
    file_put_contents($path, $html . "\n");
    echo "Redirected {$from} -> {$to}\n";
}
