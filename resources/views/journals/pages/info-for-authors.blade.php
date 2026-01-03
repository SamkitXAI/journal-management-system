@extends('layouts.base')

@section('title', $page->title ?? $journal->name)

@section('content')
<style>
    .page-header {
        background-color: #f8f9fa;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-bottom: 1px solid #dee2e6;
    }
    .page-header h1 {
        font-weight: 700;
    }
    .content-card {
        background-color: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 1rem;
        padding: 2rem 2.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    /* Styles for the content coming from the database */
    .content-card h1, .content-card h2, .content-card h3 {
        font-weight: 600;
        margin-top: 1.5rem;
        margin-bottom: 1rem;
        color: #212529;
    }
    .content-card p {
        line-height: 1.7;
        color: #495057;
    }
    .content-card a {
        color: #0d6efd;
        text-decoration: none;
    }
    .content-card a:hover {
        text-decoration: underline;
    }
    .content-card ul, .content-card ol {
        padding-left: 1.5rem;
    }
</style>



<div class="page-header">
    <div class="container">
        {{-- The $page variable should have a 'title' property --}}
        <h1>{{ $page->title ?? 'Journal Information' }}</h1>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="content-card">
                {{-- This will render the HTML content from your database --}}
                {!! $page->content !!}
            </div>
        </div>
    </div>
</div>
@endsection
