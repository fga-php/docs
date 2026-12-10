@extends('hyde::layouts.app')

@section('title', 'Melange + PHP Vanilla — FGA PHP')
@section('content')
    @php
        $tool = \App\Support\DocsContext::tool('melange');
        $framework = $tool['frameworks']['vanilla'];
    @endphp
    @include('fga.framework-home', [
        'toolSlug' => 'melange',
        'frameworkSlug' => 'vanilla',
        'tool' => $tool,
        'framework' => $framework,
    ])
@endsection
