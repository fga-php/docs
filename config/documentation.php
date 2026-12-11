<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Documentation map
|--------------------------------------------------------------------------
|
| This is the source of truth for the documentation shell. Adding a tool,
| framework, or version here makes it available to the tool and framework
| selectors without changing the Blade layout.
|
| The `latest` entry is a real documentation tree:
|   _docs/<tool>/<framework>/latest/docs/
|
| Older versions are added as sibling trees and entries in `versions`.
|
*/

return [
    'tools' => [
        'melange' => [
            'name' => 'Melange',
            'icon' => 'melange',
            'tagline' => 'Authorization inside PostgreSQL.',
            'description' => 'Melange compiles an OpenFGA authorization model into PostgreSQL functions. No HTTP service, no tuple synchronization, and checks see uncommitted rows in the current transaction.',
            'status' => 'available',
            'status_label' => 'Available',
            'links' => [
                ['label' => 'Melange documentation', 'url' => 'https://melange.sh/docs'],
                ['label' => 'OpenFGA: Fine-grained authorization', 'url' => 'https://openfga.dev/docs/fga'],
            ],
            'packages' => [
                ['name' => 'fga-php/fga', 'url' => '/packages/fga', 'description' => 'The framework- and backend-neutral contracts and value objects.', 'label' => 'Core package'],
                ['name' => 'fga-php/melange', 'url' => '/packages/melange', 'description' => 'The PDO client for Melange generated PostgreSQL functions.', 'label' => 'Client package'],
                ['name' => 'fga-php/melange-laravel', 'url' => '/packages/melange-laravel', 'description' => 'The Melange driver and Artisan workflow for Laravel.', 'label' => 'Laravel integration'],
            ],
            'frameworks' => [
                'laravel' => [
                    'name' => 'Laravel',
                    'package' => 'fga-php/melange-laravel',
                    'package_docs' => '/packages/melange-laravel',
                    'icon' => 'laravel',
                    'features' => [
                        'A Laravel manager, facade, and config-driven driver resolution.',
                        'Eloquent identity with HasFgaIdentity and an access-filtered query scope.',
                        'Policies, gates, batch evaluation, search, explain, expand, and commands.',
                        'A test fake that does not require PostgreSQL.',
                    ],
                    'quickstart' => [
                        'composer require fga-php/melange-laravel',
                        'php artisan melange:install',
                        'php artisan melange:validate',
                        'php artisan melange:migration',
                        'php artisan migrate',
                    ],
                    'docs_links' => [
                        ['label' => 'Installation', 'path' => 'installation'],
                        ['label' => 'Configuration', 'path' => 'configuration'],
                        ['label' => 'Authorization', 'path' => 'authorization'],
                        ['label' => 'Querying & search', 'path' => 'querying-and-search'],
                    ],
                    'versions' => [
                        'latest' => [
                            'label' => 'latest',
                            'package_version' => '0.6.0',
                        ],
                    ],
                ],
                'vanilla' => [
                    'name' => 'PHP Vanilla',
                    'package' => 'fga-php/melange',
                    'package_docs' => '/packages/melange',
                    'icon' => 'php',
                    'features' => [
                        'A PDO client for any PHP application with PostgreSQL.',
                        'Single and batch evaluation with contextual tuples.',
                        'Resource and subject search, explain, and expand.',
                        'SQL access filters for query-level authorization.',
                    ],
                    'quickstart' => [
                        'composer require fga-php/fga fga-php/melange',
                        '$client = new Melange\\Client($pdo);',
                    ],
                    'docs_links' => [
                        ['label' => 'Configuration', 'path' => 'configuration'],
                        ['label' => 'Evaluation', 'path' => 'evaluation'],
                        ['label' => 'Search & debugging', 'path' => 'search-and-debug'],
                        ['label' => 'Limits & errors', 'path' => 'limits-and-errors'],
                    ],
                    'versions' => [
                        'latest' => [
                            'label' => 'latest',
                            'package_version' => '0.4.0',
                        ],
                    ],
                ],
            ],
        ],
        'openfga' => [
            'name' => 'OpenFGA',
            'tagline' => 'A centralized authorization service.',
            'description' => 'OpenFGA is the CNCF relationship-based authorization service inspired by Google Zanzibar. It stores tuples and a model, and answers checks through a centralized HTTP and gRPC API.',
            'status' => 'wanted',
            'status_label' => 'Client wanted',
            'links' => [
                ['label' => 'OpenFGA documentation', 'url' => 'https://openfga.dev/docs/fga'],
                ['label' => 'OpenFGA authorization concepts', 'url' => 'https://openfga.dev/docs/authorization-concepts'],
            ],
            'frameworks' => [],
        ],
        'authzen' => [
            'name' => 'AuthZEN',
            'tagline' => 'A standard decision boundary.',
            'description' => 'AuthZEN is the OpenID Foundation standard for the API between a Policy Enforcement Point and a Policy Decision Point. It standardizes the request and the decision, not the policy engine.',
            'status' => 'wanted',
            'status_label' => 'Adapter wanted',
            'links' => [
                ['label' => 'AuthZEN Authorization API 1.0', 'url' => 'https://openid.github.io/authzen/'],
                ['label' => 'OpenID AuthZEN working group', 'url' => 'https://openid.net/wg/authzen/'],
            ],
            'frameworks' => [],
        ],
        'spicedb' => [
            'name' => 'SpiceDB',
            'tagline' => 'A Zanzibar-inspired authorization database.',
            'description' => 'SpiceDB is an open-source authorization database with its own schema language, relationship model, gRPC API, and consistency controls.',
            'status' => 'wanted',
            'status_label' => 'Client wanted',
            'links' => [
                ['label' => 'SpiceDB documentation', 'url' => 'https://authzed.com/docs'],
                ['label' => 'SpiceDB on GitHub', 'url' => 'https://github.com/authzed/spicedb'],
            ],
            'frameworks' => [],
        ],
    ],

    'sections' => [
        'guides' => [
            'name' => 'Guides',
            'description' => 'Learn FGA, choose a stack, and understand the models behind the PHP packages.',
        ],
        'packages' => [
            'name' => 'Packages',
            'description' => 'The four packages, their contracts, and their extension points.',
        ],
        'contribute' => [
            'name' => 'Contribute',
            'description' => 'Add a client, add a framework integration, and follow the roadmap.',
        ],
        'project' => [
            'name' => 'Project',
            'description' => 'How this documentation site is built and deployed.',
        ],
    ],
];
