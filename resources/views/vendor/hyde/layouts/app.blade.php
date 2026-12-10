<!DOCTYPE html>
<html lang="{{ config('hyde.language', 'en') }}">
<head>
    @include('hyde::layouts.head')
</head>
<body id="app" class="fga-app flex flex-col min-h-screen overflow-x-hidden dark:bg-gray-900 dark:text-white">
    @include('hyde::components.skip-to-content-button')
    @include('fga.site-header')

    <main id="content">
        @yield('content')
    </main>

    @include('hyde::layouts.footer')
    @include('hyde::layouts.scripts')
</body>
</html>
