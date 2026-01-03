@extends('layouts.base')

@section('title', $journal->name)

@section('content')


    <!-- ======== MAIN CONTENT ======== -->
    <main>
        <!-- Latest Articles & Metrics Section -->
        <div class="container latest-articles-section">
            <div class="row">
                <!-- Left Column: Latest Articles -->
                <div class="col-lg-8">
                    <h1 id="latest-articles">{{ $currentIssue->title }}</h1>
                    <hr>

                    @if ($currentIssue && $sectionTypes->isNotEmpty())
                        @foreach ($sectionTypes as $section)
                            @php $articles = $articlesBySection[$section->id] ?? collect(); @endphp

                            @if ($articles->isNotEmpty())
                                <h2 id="latest-articles">{{ $section->name }}</h2>

                                @foreach ($articles as $article)
                                    <div class="article-item">
                                        <div class="article-content">
                                            <h5 class="article-title">
                                                <a
                                                    href="{{ route('articles.show', ['journalSlug' => $journal->slug, 'articleSlug' => $article->slug]) }}">{{ $article->title }}</a>
                                            </h5>
                                            <p class="mb-0">{{ $article->authors }}</p>
                                            <p class="article-meta">
                                                {{ $section->name }} |
                                                {{ ucfirst($article->access_type) }} |
                                                {{ \Carbon\Carbon::parse($article->published_at)->format('d M Y') }}

                                                {{-- NEW DEBUG BLOCK --}}
                                                {{-- @if (!empty($article->pdf_path))
                                                    <span style="color: green; font-weight: bold; margin-left: 10px;">[PDF FOUND]</span>
                                                    | <a href="{{ route('articles.downloadPdf', ['journalSlug' => $journal->slug, 'articleSlug' => $article->slug]) }}"
                                                        class="btn btn-sm btn-danger" download>
                                                        <i class="bi bi-file-earmark-pdf"></i> PDF
                                                    </a>
                                                @else
                                                    <span style="color: red; font-weight: bold; margin-left: 10px;">[PDF PATH IS NULL]</span>
                                                @endif --}}
                                                {{-- END NEW DEBUG BLOCK --}}
                                            </p>
                                        </div>
                                        @if (isset($article->thumb_path))
                                            <div class="article-thumbnail">
                                                <img src="{{ asset($article->thumb_path) }}" alt="Article Thumbnail">
                                            </div>
                                        @endif

                                    </div>
                                @endforeach
                            @endif
                        @endforeach
                    @endif

                </div> 

                <!-- Right Column: Sidebar -->
                <div class="col-lg-4 sidebar">

                </div>
            </div>
        </div>
    </main>
@endsection
