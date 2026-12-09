@extends('hyde::layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-24 text-center">
        <p class="text-sm font-bold uppercase tracking-widest text-gray-500">404</p>
        <h1 class="text-4xl font-extrabold mt-4">Page not found</h1>
        <p class="mt-4 text-gray-600 dark:text-gray-300">
            That page does not exist, or it moved.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="/" class="px-5 py-3 rounded-lg bg-gray-900 text-white font-bold dark:bg-white dark:text-gray-900">Home</a>
            <a href="/docs/index.html" class="px-5 py-3 rounded-lg border border-gray-300 font-bold dark:border-gray-600">Documentation</a>
        </div>
    </div>
@endsection
