@extends('hyde::layouts.app')

@section('title', 'FGA PHP — Fine-grained authorization for PHP')

@section('content')
    @push('styles')
        <style>
            .fga-hero {
                background:
                    radial-gradient(circle at 85% 10%, rgba(245, 197, 66, 0.16), transparent 32rem),
                    radial-gradient(circle at 15% 90%, rgba(96, 165, 250, 0.12), transparent 30rem),
                    #0b0d10;
                color: #f9fafb;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .fga-wrap { max-width: 76rem; margin: 0 auto; padding: 0 1.5rem; }
            .fga-hero-inner { padding: 5rem 0 4.5rem; max-width: 52rem; }
            .fga-logo { width: 4.5rem; height: 4.5rem; border-radius: 1rem; display: block; margin-bottom: 2rem; }
            .fga-eyebrow { text-transform: uppercase; letter-spacing: .16em; font-size: .75rem; font-weight: 700; color: #f5c542; margin-bottom: 1rem; }
            .fga-title { font-size: clamp(2.5rem, 6vw, 4.75rem); line-height: 1.02; letter-spacing: -.04em; font-weight: 800; margin: 0; }
            .fga-tagline { font-size: 1.2rem; line-height: 1.7; color: #c7cbd1; margin: 1.5rem 0 0; max-width: 42rem; }
            .fga-actions { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 2rem; }
            .fga-btn { display: inline-flex; align-items: center; padding: .8rem 1.1rem; border-radius: .5rem; font-weight: 700; text-decoration: none; }
            .fga-btn-primary { background: #f5c542; color: #111318; }
            .fga-btn-primary:hover { background: #ffd968; }
            .fga-btn-ghost { border: 1px solid rgba(255,255,255,.22); color: #f9fafb; }
            .fga-btn-ghost:hover { border-color: rgba(255,255,255,.5); }
            .fga-section { padding: 4rem 0; }
            .fga-section h2 { font-size: 1.75rem; font-weight: 800; letter-spacing: -.02em; margin: 0 0 .5rem; }
            .fga-section p.fga-lead { color: #6b7280; margin: 0 0 2rem; }
            .dark .fga-section p.fga-lead { color: #9ca3af; }
            .fga-grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(16rem, 1fr)); }
            .fga-card { display: block; padding: 1.4rem; border: 1px solid #e5e7eb; border-radius: .75rem; text-decoration: none; color: inherit; background: #fff; transition: border-color .15s ease, transform .15s ease; }
            .fga-card:hover { border-color: #9ca3af; transform: translateY(-2px); }
            .dark .fga-card { background: #111827; border-color: #374151; }
            .dark .fga-card:hover { border-color: #6b7280; }
            .fga-card strong { display: block; font-size: 1.05rem; margin-bottom: .35rem; }
            .fga-card span { color: #6b7280; font-size: .95rem; line-height: 1.55; }
            .dark .fga-card span { color: #9ca3af; }
            .fga-code { background: #111827; color: #e5e7eb; border-radius: .75rem; padding: 1.25rem; overflow-x: auto; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: .9rem; line-height: 1.7; }
            .fga-two { display: grid; gap: 2rem; grid-template-columns: repeat(auto-fit, minmax(18rem, 1fr)); }
            .fga-list { margin: 0; padding-left: 1.15rem; line-height: 1.8; }
            .fga-links a { color: #2563eb; text-decoration: underline; text-underline-offset: 2px; }
            .dark .fga-links a { color: #93c5fd; }
            @media (max-width: 640px) { .fga-hero-inner { padding: 3.5rem 0 3rem; } }
        </style>
    @endpush

    <section class="fga-hero">
        <div class="fga-wrap">
            <div class="fga-hero-inner">
                <img class="fga-logo" src="/media/logo.jpg" alt="FGA PHP">
                <div class="fga-eyebrow">Fine-grained authorization for PHP</div>
                <h1 class="fga-title">One vocabulary for FGA.<br>Every framework and engine.</h1>
                <p class="fga-tagline">
                    Start with Laravel and Melange, use the PDO client in any PHP application,
                    or learn how relationships replace role explosion. The core contracts are
                    designed to grow with new engines and frameworks.
                </p>
                <div class="fga-actions">
                    <a class="fga-btn fga-btn-primary" href="/docs/getting-started.html">Get started</a>
                    <a class="fga-btn fga-btn-ghost" href="/docs/concepts/fine-grained-authorization.html">Understand FGA</a>
                </div>
            </div>
        </div>
    </section>

    <section class="fga-section">
        <div class="fga-wrap">
            <h2>Start with what you have</h2>
            <p class="fga-lead">Pick a framework integration or use the core packages directly.</p>
            <div class="fga-grid">
                <a class="fga-card" href="/docs/integrations/laravel-melange/index.html">
                    <strong>Laravel + Melange</strong>
                    <span>The batteries-included integration: PostgreSQL-native checks, policies, gates, and an Artisan workflow.</span>
                </a>
                <a class="fga-card" href="/docs/clients/melange/index.html">
                    <strong>Melange in any PHP app</strong>
                    <span>Use the PDO client directly when you want authorization checks inside your existing database.</span>
                </a>
                <a class="fga-card" href="/docs/clients/index.html">
                    <strong>Bring another engine</strong>
                    <span>OpenFGA, AuthZEN, and SpiceDB are welcome. See what exists and how a client fits the core contracts.</span>
                </a>
                <a class="fga-card" href="/docs/integrations/building-an-integration.html">
                    <strong>Build an integration</strong>
                    <span>The architecture and checklist for Symfony, Tempest, or any framework that should feel native.</span>
                </a>
            </div>
        </div>
    </section>

    <section class="fga-section" style="padding-top: 0;">
        <div class="fga-wrap">
            <div class="fga-two">
                <div>
                    <h2>Understand the model</h2>
                    <p class="fga-lead">If you know roles and permissions, you already know more about FGA than you think.</p>
                    <ul class="fga-list fga-links">
                        <li><a href="/docs/concepts/roles-to-fga.html">From roles and permissions to FGA</a> — a practical translation.</li>
                        <li><a href="/docs/concepts/fine-grained-authorization.html">FGA in 10 minutes</a> — subjects, tuples, and decisions.</li>
                        <li><a href="/docs/concepts/openfga-model.html">The OpenFGA model</a> — the vocabulary shared by OpenFGA and Melange.</li>
                    </ul>
                </div>
                <div>
                    <h2>Quick start</h2>
                    <p class="fga-lead">The Laravel path, in one block.</p>
                    <pre class="fga-code"><code class="language-bash">composer require fga-php/melange-laravel
php artisan melange:install
# edit melange/schema.fga and the tuples view
php artisan melange:validate
php artisan melange:migration
php artisan migrate
php artisan fga:check user:alice can_read document:123</code></pre>
                </div>
            </div>
        </div>
    </section>

    <section class="fga-section" style="padding-top: 0;">
        <div class="fga-wrap">
            <h2>Built to grow in two directions</h2>
            <p class="fga-lead">The project is deliberately split between engines and frameworks.</p>
            <div class="fga-two">
                <div>
                    <h3 style="font-weight: 700;">New FGA client?</h3>
                    <p>Implement the core evaluator contract, add the capabilities your backend supports, then publish a package.</p>
                    <p class="fga-links"><a href="/docs/extending/adding-a-client.html">Add a client</a></p>
                </div>
                <div>
                    <h3 style="font-weight: 700;">New framework integration?</h3>
                    <p>Build a thin framework layer and pair it with one or more clients.</p>
                    <p class="fga-links"><a href="/docs/extending/adding-a-framework.html">Add a framework integration</a></p>
                </div>
            </div>
        </div>
    </section>

    <section class="fga-section" style="padding-top: 0;">
        <div class="fga-wrap">
            <h2>Canonical reading</h2>
            <p class="fga-lead">These docs bridge the project and the sources that explain FGA in depth.</p>
            <ul class="fga-list fga-links">
                <li><a href="https://openfga.dev/docs/fga">OpenFGA: Fine-grained authorization</a></li>
                <li><a href="https://melange.sh/docs">Melange documentation</a></li>
                <li><a href="https://openid.github.io/authzen/">AuthZEN Authorization API 1.0</a></li>
                <li><a href="https://authzed.com/docs">SpiceDB documentation</a></li>
            </ul>
        </div>
    </section>
@endsection
