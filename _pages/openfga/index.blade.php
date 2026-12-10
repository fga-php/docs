@extends('hyde::layouts.app')

@section('title', 'OpenFGA — FGA PHP')
@section('content')
    @include('fga.tool-home', ['slug' => 'openfga', 'tool' => \App\Support\DocsContext::tool('openfga')])
@endsection
