@extends('layouts.base')

@section('title', $journal->name)

@section('content')
    

    <div class="container py-4">
        <div>{!! $page->content !!}</div>
    </div>
@endsection
