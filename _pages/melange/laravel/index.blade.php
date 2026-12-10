@extends('hyde::layouts.app')

@section('title', 'Melange + Laravel — FGA PHP')
@section('content')
    @php
        $tool = \App\Support\DocsContext::tool('melange');
        $framework = $tool['frameworks']['laravel'];
    @endphp
    @include('fga.framework-home', [
        'toolSlug' => 'melange',
        'frameworkSlug' => 'laravel',
        'tool' => $tool,
        'framework' => $framework,
    ])
@endsection
