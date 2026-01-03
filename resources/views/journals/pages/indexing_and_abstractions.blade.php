@extends('layouts.base')

@section('title', 'Journal Information - ' . $journal->name)

@section('content')
    <div class="container py-4">

        <h2>{{ $page->heading }}</h2>
        <div class="page-content">
            {!! $page->content !!}
        </div>

    </div>
@endsection
