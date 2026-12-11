@extends('hyde::layouts.app')

@section('title', 'FGA PHP — Fine-grained authorization for PHP')

@section('content')
    @push('styles')
        <style>
            .fga-hero {
                background:
                    radial-gradient(circle at 85% 10%, rgba(245, 197, 66, 0.16), transparent 32rem),
                    radial-gradient(circle at 15% 90%, rgba(255, 122, 69, 0.12), transparent 30rem),
                    #0b1c20;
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
            .fga-btn { display: inline-flex; align-items: center; gap: .5rem; padding: .8rem 1.1rem; border-radius: .5rem; font-weight: 700; text-decoration: none; }
            .fga-btn-icon { display: inline-flex; width: 1rem; height: 1rem; }
            .fga-btn-icon svg { display: block; width: 100%; height: 100%; }
            .fga-btn-primary { background: #f5c542; color: #111318; }
            .fga-btn-primary:hover { background: #ffd968; }
            .fga-btn-ghost { border: 1px solid rgba(255,255,255,.22); color: #f9fafb; }
            .fga-btn-ghost:hover { border-color: rgba(255,255,255,.5); }
            .fga-section { padding: 4rem 0; }
            .fga-section h2 { font-size: 1.75rem; font-weight: 800; letter-spacing: -.02em; margin: 0 0 .5rem; }
            .fga-section p.fga-lead { color: #6b7280; margin: 0 0 2rem; }
            .dark .fga-section p.fga-lead { color: #9ca3af; }
            .fga-grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(16rem, 1fr)); }
            .fga-card { display: flex; flex-direction: column; gap: .45rem; padding: 1.4rem; border: 1px solid #e5e7eb; border-radius: .75rem; text-decoration: none; color: inherit; background: #fff; transition: border-color .15s ease, transform .15s ease; }
            .fga-card:hover { border-color: #9ca3af; transform: translateY(-2px); }
            .dark .fga-card { background: #111827; border-color: #374151; }
            .dark .fga-card:hover { border-color: #6b7280; }
            .fga-card-top { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
            .fga-card-heading { display: flex; align-items: center; gap: .65rem; min-width: 0; }
            .fga-card-icon { display: inline-flex; flex: 0 0 auto; width: 1.45rem; height: 1.45rem; }
            .fga-card-icon svg { display: block; width: 100%; height: 100%; }
            .fga-card strong { display: block; font-size: 1.08rem; margin-bottom: 0; }
            .fga-card span { color: #6b7280; font-size: .95rem; line-height: 1.55; }
            .dark .fga-card span { color: #9ca3af; }
            .fga-card-status { flex: 0 0 auto; padding: .24rem .4rem; border: 1px solid currentColor; border-radius: .2rem; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .56rem; letter-spacing: .06em; text-transform: uppercase; color: #d9a72e; }
            .fga-card-status.is-wanted { color: #e8490f; }
            .fga-card-meta { margin-top: auto; padding-top: .65rem; color: #6b7280; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .62rem; letter-spacing: .03em; text-transform: uppercase; }
            .dark .fga-card-meta { color: #9ca3af; }
            .fga-code { background: #0d1f24; color: #e9f0ec; border-radius: .75rem; padding: 1.25rem; overflow-x: auto; font-family: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .82rem; line-height: 1.7; }
            .fga-code-label { display: block; margin-bottom: .5rem; color: #d9a72e; font-family: 'IBM Plex Mono', ui-monospace, monospace; font-size: .6rem; letter-spacing: .12em; text-transform: uppercase; }
            .fga-two { display: grid; gap: 2rem; grid-template-columns: repeat(auto-fit, minmax(18rem, 1fr)); }
            .fga-list { margin: 0; padding-left: 1.15rem; line-height: 1.8; }
            .fga-links a { color: #e8490f; text-decoration: underline; text-underline-offset: 2px; }
            .dark .fga-links a { color: #ff9c75; }
            @media (max-width: 640px) { .fga-hero-inner { padding: 3.5rem 0 3rem; } }
        </style>
    @endpush

    @php
        $tools = config('documentation.tools', []);
    @endphp

    <section class="fga-hero">
        <div class="fga-wrap">
            <div class="fga-hero-inner">
                <img class="fga-logo" src="/media/logo.jpg" alt="FGA PHP">
                <div class="fga-eyebrow">Fine-grained authorization for PHP</div>
                <h1 class="fga-title">One vocabulary for FGA.<br>Every framework and engine.</h1>
                <p class="fga-tagline">
                    Start with a tool and a framework, then follow the docs for that exact combination.
                    The same contracts connect Melange today and the next FGA engine tomorrow.
                </p>
                <div class="fga-actions">
                    <a class="fga-btn fga-btn-primary" href="/melange">
                        <span class="fga-btn-icon">@include('fga.icons.melange')</span>
                        Start with Melange
                    </a>
                    <a class="fga-btn fga-btn-ghost" href="/guides/fine-grained-authorization">Understand FGA</a>
                </div>
            </div>
        </div>
    </section>

    <section class="fga-section">
        <div class="fga-wrap">
            <h2>Choose your FGA tool</h2>
            <p class="fga-lead">Each tool has its own home, frameworks, versions, and documentation.</p>
            <div class="fga-grid">
                @foreach($tools as $slug => $tool)
                    @php
                        $frameworks = is_array($tool['frameworks'] ?? null) ? $tool['frameworks'] : [];
                        $frameworkNames = array_map(static fn(array $framework): string => $framework['name'] ?? '', $frameworks);
                        $status = ($tool['status'] ?? 'wanted') === 'available' ? '' : 'is-wanted';
                    @endphp
                    <a class="fga-card" href="/{{ $slug }}">
                        <div class="fga-card-top">
                            <div class="fga-card-heading">
                                @if(($tool['icon'] ?? null) && view()->exists('fga.icons.' . $tool['icon']))
                                    <span class="fga-card-icon">@include('fga.icons.' . $tool['icon'])</span>
                                @endif
                                <strong>{{ $tool['name'] }}</strong>
                            </div>
                            <span class="fga-card-status {{ $status }}">{{ $tool['status_label'] ?? '' }}</span>
                        </div>
                        <span>{{ $tool['description'] ?? '' }}</span>
                        @if($frameworkNames !== [])
                            <span class="fga-card-meta">{{ implode(' · ', $frameworkNames) }}</span>
                        @else
                            <span class="fga-card-meta">No framework integration yet</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="fga-section" style="padding-top: 0;">
        <div class="fga-wrap">
            <h2>Quick start</h2>
            <p class="fga-lead">The Melange path is available today in two integrations.</p>
            <div class="fga-two">
                <div>
                    <span class="fga-code-label">Laravel</span>
                    <pre class="fga-code"><code class="language-bash">composer require fga-php/melange-laravel
php artisan melange:install
# edit melange/schema.fga and the tuples view
php artisan melange:validate
php artisan melange:migration
php artisan migrate
php artisan fga:check user:alice can_read document:123</code></pre>
                </div>
                <div>
                    <span class="fga-code-label">PHP Vanilla</span>
                    <pre class="fga-code"><code class="language-php">use Fga;
use Melange;

$client = new Melange\Client($pdo);

$decision = $client->evaluate(Fga\Evaluation\request(
    Fga\Subject\of('user', 'alice'),
    Fga\Action\of('can_read'),
    Fga\Resource\of('document', '123'),
));</code></pre>
                    <p class="fga-lead" style="margin-top:1rem;">See the <a href="/melange/vanilla/latest/docs/">Vanilla guide</a> for database setup and configuration.</p>
                </div>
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
                        <li><a href="/guides/roles-to-fga">From roles and permissions to FGA</a> — a practical translation.</li>
                        <li><a href="/guides/fine-grained-authorization">FGA in 10 minutes</a> — subjects, tuples, and decisions.</li>
                        <li><a href="/guides/openfga-model">The OpenFGA model</a> — the vocabulary shared by OpenFGA and Melange.</li>
                    </ul>
                </div>
                <div>
                    <h2>Built to grow</h2>
                    <p class="fga-lead">The project is deliberately split between engines and frameworks.</p>
                    <ul class="fga-list fga-links">
                        <li><a href="/contribute/adding-a-client">Add an FGA client</a></li>
                        <li><a href="/contribute/adding-a-framework">Add a framework integration</a></li>
                        <li><a href="/contribute/roadmap">Read the roadmap</a></li>
                        <li><a href="/packages/">Browse the packages</a></li>
                    </ul>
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
            </ul>
        </div>
    </section>
@endsection
