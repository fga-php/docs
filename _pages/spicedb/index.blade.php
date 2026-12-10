@extends('hyde::layouts.app')

@section('title', 'SpiceDB — FGA PHP')
@section('content')
    @include('fga.tool-home', ['slug' => 'spicedb', 'tool' => \App\Support\DocsContext::tool('spicedb')])
@endsection
