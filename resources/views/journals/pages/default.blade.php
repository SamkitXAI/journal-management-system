@extends('layouts.base')

@section('title', $journal->name)

@section('content')

    
    <div class="container p-4">
        <h3>Page Not Found</h3>
        <p>The requested page "{{ $pageSlug }}" could not be found for this journal.</p>
        <a href="{{ route('journals.landing', $journal->slug) }}" class="btn btn-primary">Back to Journal Home</a>
    </div>
@endsection
