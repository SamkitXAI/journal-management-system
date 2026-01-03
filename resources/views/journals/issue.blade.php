@extends('layouts.base')

@section('title', 'Issue - ' . $issue->title)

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
    .page-header .issue-details {
        font-size: 1.1rem;
        color: #6c757d;
    }
    .section-title {
        font-weight: 700;
        color: #0d6efd;
        margin-top: 2rem;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #0d6efd;
    }
    .article-card {
        background-color: #fff;
        border: 1px solid #e9ecef;
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        transition: all 0.3s ease;
    }
     .article-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.07);
    }
    .article-card .article-title a {
        font-weight: 600;
        color: #212529;
        text-decoration: none;
    }
    .article-card .article-title a:hover {
        color: #0d6efd;
    }
    .article-card .article-authors {
        color: #495057;
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
    }
    .article-card .article-meta {
        color: #6c757d;
        font-size: 0.85rem;
    }
    .article-card .article-thumbnail img {
        height: 120px;
        width: 120px;
        object-fit: cover;
        border-radius: 0.75rem;
    }
</style>

<!-- ======== SECONDARY JOURNAL NAVIGATION ======== -->

<div class="page-header">
    <div class="container">
        <h1>{{ $issue->title }}</h1>
        <p class="issue-details">Volume {{ $issue->volume }} | {{ $journal->name }}</p>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-9">
            @if ($sectionTypes->isNotEmpty())
                @foreach ($sectionTypes as $section)
                    @php
                        $articles = $articlesBySection[$section->id] ?? collect();
                    @endphp

                    @if ($articles->isNotEmpty())
                        <h2 class="section-title">{{ $section->name }}</h2>

                        @foreach ($articles as $article)
                            <div class="article-card">
                                <div class="article-content flex-grow-1">
                                    <h5 class="article-title mb-2">
                                        <a href="{{ route('articles.show', ['journalSlug' => $journal->slug, 'articleSlug' => $article->slug]) }}">
                                            {{ $article->title }}
                                        </a>
                                    </h5>
                                    <p class="article-authors">{{ $article->authors }}</p>
                                    <p class="article-meta mb-0">
                                        {{ ucfirst($article->access_type ?? 'Open Access') }} | Published: {{ \Carbon\Carbon::parse($article->published_at)->format('d M Y') }}
                                    </p>
                                </div>
                                @if ($article->thumb_path)
                                    <div class="article-thumbnail ms-4 d-none d-md-block">
                                        <img src="{{ asset($article->thumb_path) }}" alt="Article Thumbnail">
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif
                @endforeach
            @else
                <div class="alert alert-info text-center mt-4">No articles found for this issue.</div>
            @endif
        </div>
        <div class="col-lg-3">
            <!-- Sidebar for future content -->
        </div>
    </div>
</div>
@endsection
