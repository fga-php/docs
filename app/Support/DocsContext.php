<?php

declare(strict_types=1);

namespace App\Support;

use Hyde\Facades\Config;
use Hyde\Foundation\Facades\Routes;
use Hyde\Hyde;
use Hyde\Pages\DocumentationPage;

use function array_key_first;
use function explode;
use function is_array;
use function is_string;
use function str_starts_with;
use function substr;
use function trim;

/**
 * Resolve the current documentation section from a Hyde route key.
 *
 * A tool documentation route looks like:
 *   melange/laravel/latest/docs/installation
 *
 * Global documentation sections look like:
 *   guides/roles-to-fga
 */
final class DocsContext
{
    /** @return array<string, mixed> */
    public static function current(?string $routeKey = null): array
    {
        $routeKey = $routeKey ?? Hyde::currentRoute()?->getRouteKey() ?? '';
        $segments = array_values(array_filter(explode('/', trim($routeKey, '/'))));

        $tools = Config::getArray('documentation.tools', []);
        $sections = Config::getArray('documentation.sections', []);

        if (isset($segments[0], $tools[$segments[0]]) && is_array($tools[$segments[0]])) {
            $tool = $segments[0];
            $frameworks = $tools[$tool]['frameworks'] ?? [];

            if (isset($segments[1], $segments[2], $segments[3]) && $segments[3] === 'docs' && isset($frameworks[$segments[1]])) {
                $framework = $segments[1];
                $versions = $frameworks[$framework]['versions'] ?? [];

                if (isset($versions[$segments[2]])) {
                    return [
                        'type' => 'docs',
                        'tool' => $tool,
                        'framework' => $framework,
                        'version' => $segments[2],
                        'prefix' => "{$tool}/{$framework}/{$segments[2]}/docs",
                        'toolConfig' => $tools[$tool],
                        'frameworkConfig' => $frameworks[$framework],
                        'versionConfig' => $versions[$segments[2]],
                    ];
                }
            }

            return [
                'type' => 'tool',
                'tool' => $tool,
                'toolConfig' => $tools[$tool],
            ];
        }

        if (isset($segments[0], $sections[$segments[0]])) {
            return [
                'type' => 'section',
                'section' => $segments[0],
                'sectionConfig' => $sections[$segments[0]],
            ];
        }

        return ['type' => 'site'];
    }

    /** @param array<string, mixed> $context */
    public static function isDocs(array $context): bool
    {
        return ($context['type'] ?? null) === 'docs';
    }

    /** @param array<string, mixed> $context */
    public static function docsHome(array $context): string
    {
        return '/' . ($context['prefix'] ?? '') . '/';
    }

    /** @param array<string, mixed> $context */
    public static function toolHome(array $context): string
    {
        return '/' . ($context['tool'] ?? '');
    }

    /** @param array<string, mixed> $context */
    public static function frameworkHome(array $context): string
    {
        return '/' . ($context['tool'] ?? '') . '/' . ($context['framework'] ?? '');
    }

    /** @param array<string, mixed> $context */
    public static function pageSlug(array $context): string
    {
        if (! self::isDocs($context)) {
            return '';
        }

        $routeKey = Hyde::currentRoute()?->getRouteKey() ?? '';
        $prefix = ($context['prefix'] ?? '') . '/';

        if (! str_starts_with($routeKey, $prefix)) {
            return '';
        }

        $slug = substr($routeKey, strlen($prefix));

        return $slug === 'index' ? '' : $slug;
    }

    /**
     * Framework choices for the sidebar selector.
     *
     * @param array<string, mixed> $context
     * @return list<array{slug: string, name: string, icon: string, url: string, active: bool}>
     */
    public static function frameworkOptions(array $context): array
    {
        if (! self::isDocs($context)) {
            return [];
        }

        $toolConfig = $context['toolConfig'] ?? [];
        $frameworks = is_array($toolConfig['frameworks'] ?? null) ? $toolConfig['frameworks'] : [];
        $options = [];

        foreach ($frameworks as $slug => $framework) {
            if (! is_array($framework)) {
                continue;
            }

            $versions = is_array($framework['versions'] ?? null) ? $framework['versions'] : [];
            $targetVersion = array_key_first($versions) ?? 'latest';
            $url = self::alternateUrl($context, $slug, $targetVersion);

            $options[] = [
                'slug' => $slug,
                'name' => (string) ($framework['name'] ?? $slug),
                'icon' => (string) ($framework['icon'] ?? 'php'),
                'url' => $url,
                'active' => $slug === ($context['framework'] ?? null),
            ];
        }

        return $options;
    }

    /**
     * Version choices for the current framework.
     *
     * @param array<string, mixed> $context
     * @return list<array{slug: string, label: string, packageVersion: string, url: string, active: bool}>
     */
    public static function versionOptions(array $context): array
    {
        if (! self::isDocs($context)) {
            return [];
        }

        $frameworkConfig = $context['frameworkConfig'] ?? [];
        $versions = is_array($frameworkConfig['versions'] ?? null) ? $frameworkConfig['versions'] : [];
        $options = [];

        foreach ($versions as $slug => $version) {
            if (! is_array($version)) {
                continue;
            }

            $options[] = [
                'slug' => $slug,
                'label' => (string) ($version['label'] ?? $slug),
                'packageVersion' => (string) ($version['package_version'] ?? ''),
                'url' => self::alternateUrl($context, (string) ($context['framework'] ?? ''), $slug),
                'active' => $slug === ($context['version'] ?? null),
            ];
        }

        return $options;
    }

    /**
     * Build a target URL while preserving the current docs page when possible.
     *
     * @param array<string, mixed> $context
     */
    public static function alternateUrl(array $context, string $framework, string $version): string
    {
        $tool = (string) ($context['tool'] ?? '');
        $prefix = "{$tool}/{$framework}/{$version}/docs";
        $slug = self::pageSlug($context);

        if ($slug !== '' && Routes::has("{$prefix}/{$slug}")) {
            return "/{$prefix}/{$slug}";
        }

        return "/{$prefix}/";
    }

    /**
     * The sidebar groups for the current docs context.
     *
     * @param array<string, mixed> $context
     * @return list<array{label: string, priority: int, items: list<array{label: string, url: string, active: bool}>}>
     */
    public static function sidebarGroups(array $context): array
    {
        $prefix = match ($context['type'] ?? null) {
            'docs' => (string) ($context['prefix'] ?? ''),
            'section' => (string) ($context['section'] ?? ''),
            default => null,
        };

        if ($prefix === null) {
            return [];
        }

        $currentRoute = Hyde::currentRoute()?->getRouteKey() ?? '';
        $groups = [];

        foreach (DocumentationPage::all() as $page) {
            $routeKey = $page->getRouteKey();

            if (! str_starts_with($routeKey, "{$prefix}/") || ! $page->showInNavigation()) {
                continue;
            }

            $group = $page->matter('navigation.group');
            $group = is_string($group) && $group !== '' ? $group : 'Documentation';
            $priority = (int) ($page->matter('navigation.priority') ?? 999);
            $label = $page->matter('navigation.label');
            $label = is_string($label) && $label !== '' ? $label : $page->title;

            $url = $routeKey === "{$prefix}/index"
                ? "/{$prefix}/"
                : "/{$routeKey}";

            $groups[$group] ??= ['label' => $group, 'priority' => $priority, 'items' => []];
            $groups[$group]['priority'] = min($groups[$group]['priority'], $priority);
            $groups[$group]['items'][] = [
                'label' => $label,
                'priority' => $priority,
                'url' => $url,
                'active' => $routeKey === $currentRoute,
            ];
        }

        $groups = array_values($groups);
        usort($groups, static fn(array $a, array $b): int => $a['priority'] <=> $b['priority']);

        foreach ($groups as &$group) {
            usort($group['items'], static fn(array $a, array $b): int => ($a['priority'] ?? 999) <=> ($b['priority'] ?? 999));
        }
        unset($group);

        return $groups;
    }

    /**
     * Breadcrumb labels and links for the current documentation page.
     *
     * @param array<string, mixed> $context
     * @return list<array{label: string, url: string|null}>
     */
    public static function breadcrumbs(array $context): array
    {
        if (($context['type'] ?? null) === 'docs') {
            $crumbs = [
                ['label' => (string) ($context['toolConfig']['name'] ?? $context['tool']), 'url' => self::toolHome($context)],
                ['label' => (string) ($context['frameworkConfig']['name'] ?? $context['framework']), 'url' => self::frameworkHome($context)],
                ['label' => (string) ($context['versionConfig']['label'] ?? $context['version']), 'url' => self::docsHome($context)],
            ];

            $page = Hyde::currentRoute()?->getPage();
            if ($page !== null && $page->title !== '') {
                $crumbs[] = [
                    'label' => ($context['prefix'] ?? '') . '/index' === Hyde::currentRoute()?->getRouteKey() ? 'Overview' : $page->title,
                    'url' => null,
                ];
            }

            return $crumbs;
        }

        if (($context['type'] ?? null) === 'section') {
            $section = (string) ($context['section'] ?? '');
            $crumbs = [['label' => (string) ($context['sectionConfig']['name'] ?? $section), 'url' => "/{$section}/"]];
            $page = Hyde::currentRoute()?->getPage();
            if ($page !== null && $page->title !== '') {
                $crumbs[] = [
                    'label' => $page->title === ($context['sectionConfig']['name'] ?? null) ? 'Overview' : $page->title,
                    'url' => null,
                ];
            }

            return $crumbs;
        }

        return [];
    }

    /** @return array<string, mixed> */
    public static function tool(string $slug): array
    {
        $tools = Config::getArray('documentation.tools', []);

        return is_array($tools[$slug] ?? null) ? $tools[$slug] : [];
    }

    /** @return array<string, mixed> */
    public static function section(string $slug): array
    {
        $sections = Config::getArray('documentation.sections', []);

        return is_array($sections[$slug] ?? null) ? $sections[$slug] : [];
    }
}
