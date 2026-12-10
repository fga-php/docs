@extends('hyde::layouts.app')

@section('title', 'AuthZEN — FGA PHP')
@section('content')
    @include('fga.tool-home', ['slug' => 'authzen', 'tool' => \App\Support\DocsContext::tool('authzen')])
@endsection
