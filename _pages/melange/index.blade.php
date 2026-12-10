@extends('hyde::layouts.app')

@section('title', 'Melange — FGA PHP')
@section('content')
    @include('fga.tool-home', ['slug' => 'melange', 'tool' => \App\Support\DocsContext::tool('melange')])
@endsection
