@extends('layouts.journal_landing')

@section('title', $journal->name)

@section('content')


    <!-- ======== SECONDARY JOURNAL NAVIGATION ======== -->
    <nav class="journal-nav navbar navbar-expand-lg sticky-top">
        @if (View::exists('navbars.' . $journal->slug))
            @include('navbars.' . $journal->slug)
        @else
            @include('navbars.default')
        @endif
    </nav>

    <!-- ======== MAIN CONTENT ======== -->
    <main>
        <!-- New Overview Section -->
        <div class="overview-section d-none">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <h2>Journal Information</h2>
                        <div>{!! $journal->description !!}</div>
                    </div>
                    <div class="col-lg-4">
                        <div class="logo-home mt-4 d-flex flex-column align-items-center mb-4">
                            <a href="https://doaj.org/toc/2349-0896" target="_blank" rel="noopener noreferrer"
                                class="w-auto">
                                <img src="{{ asset('assets/img/logos/doaj-logo.png') }}" alt="DOAJ Logo"
                                    class="mb-3 logo-image mx-auto d-block">
                            </a>
                            <a href="https://www.embase.com/" target="_blank" rel="noopener noreferrer" class="w-auto">
                                <img src="{{ asset('assets/img/logos/embase-logo.png') }}" alt="EMBASE Logo"
                                    class="logo-image mx-auto d-block">
                            </a>
                        </div>

                        {{-- <div class="card">
                            <div class="card-header">Journal metrics</div>
                            <div class="card-body">
                                <div class="metric-item mb-3">
                                    <i class="bi bi-graph-up-arrow icon"></i>
                                    <div>
                                        <div>Journal Impact Factor</div>
                                        <div class="text-muted">5.7 (2024)</div>
                                    </div>
                                    <div class="value">5.7</div>
                                </div>
                                <hr>
                                <div class="metric-item mb-3">
                                    <i class="bi bi-bar-chart-line icon"></i>
                                    <div>
                                        <div>5-year Journal Impact Factor</div>
                                        <div class="text-muted">4.4 (2024)</div>
                                    </div>
                                    <div class="value">4.4</div>
                                </div>
                                <hr>
                                <div class="metric-item mb-3">
                                    <i class="bi bi-calendar-check icon"></i>
                                    <div>
                                        <div>Submission to first decision (median)</div>
                                    </div>
                                    <div class="value">9 <span style="font-size: 0.9rem; font-weight: 400;">days</span>
                                    </div>
                                </div>
                                <hr>
                                <div class="metric-item">
                                    <i class="bi bi-download icon"></i>
                                    <div>
                                        <div>Downloads</div>
                                        <div class="text-muted">805.3k (2024)</div>
                                    </div>
                                    <div class="value">805.3k</div>
                                </div>
                            </div>
                        </div> --}}

                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Articles & Metrics Section -->
        <div class="container latest-articles-section">
            <div class="row">
                <!-- Left Column: Latest Articles -->
                <div class="col-lg-8">
                    <h2 id="latest-articles">Current Issue Highlights</h2>
                    <hr>

                    @if ($currentIssue && $sectionTypes->isNotEmpty())
                        @foreach ($sectionTypes as $section)
                            @php $articles = $articlesBySection[$section->id] ?? collect(); @endphp

                            @if ($articles->isNotEmpty())
                                <h4>{{ $section->name }}</h4>

                                @foreach ($articles as $article)
                                    <div class="article-item">
                                        <div class="article-content">
                                            <h5 class="article-title">
                                                <a href="{{ route('articles.show', ['journalSlug' => $journal->slug, 'articleSlug' => $article->slug]) }}">{{ $article->title }}</a>
                                            </h5>
                                            <p class="mb-0">{{ $article->authors }}</p>
                                            <p class="article-meta">
                                                {{ $section->name }} |
                                                {{ ucfirst($article->access_type) }} |
                                                {{ \Carbon\Carbon::parse($article->published_at)->format('d M Y') }}
                                            </p>
                                        </div>
                                        <div class="article-thumbnail">
                                            <img src="{{ asset($article->thumb_path) }}" alt="Article Thumbnail">
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        @endforeach
                    @endif

                </div>

                <!-- Right Column: Sidebar -->
                <div class="col-lg-4">
                        <div class="logo-home mt-4 d-flex flex-column align-items-center mb-4">
                            <a href="https://doaj.org/toc/2349-0896" target="_blank" rel="noopener noreferrer"
                                class="w-auto">
                                <img src="{{ asset('assets/img/logos/doaj-logo.png') }}" alt="DOAJ Logo"
                                    class="mb-3 logo-image mx-auto d-block">
                            </a>
                            <a href="https://www.embase.com/" target="_blank" rel="noopener noreferrer" class="w-auto">
                                <img src="{{ asset('assets/img/logos/embase-logo.png') }}" alt="EMBASE Logo"
                                    class="logo-image mx-auto d-block">
                            </a>
                        </div>

                        {{-- <div class="card">
                            <div class="card-header">Journal metrics</div>
                            <div class="card-body">
                                <div class="metric-item mb-3">
                                    <i class="bi bi-graph-up-arrow icon"></i>
                                    <div>
                                        <div>Journal Impact Factor</div>
                                        <div class="text-muted">5.7 (2024)</div>
                                    </div>
                                    <div class="value">5.7</div>
                                </div>
                                <hr>
                                <div class="metric-item mb-3">
                                    <i class="bi bi-bar-chart-line icon"></i>
                                    <div>
                                        <div>5-year Journal Impact Factor</div>
                                        <div class="text-muted">4.4 (2024)</div>
                                    </div>
                                    <div class="value">4.4</div>
                                </div>
                                <hr>
                                <div class="metric-item mb-3">
                                    <i class="bi bi-calendar-check icon"></i>
                                    <div>
                                        <div>Submission to first decision (median)</div>
                                    </div>
                                    <div class="value">9 <span style="font-size: 0.9rem; font-weight: 400;">days</span>
                                    </div>
                                </div>
                                <hr>
                                <div class="metric-item">
                                    <i class="bi bi-download icon"></i>
                                    <div>
                                        <div>Downloads</div>
                                        <div class="text-muted">805.3k (2024)</div>
                                    </div>
                                    <div class="value">805.3k</div>
                                </div>
                            </div>
                        </div> --}}

                    </div>
            </div>
        </div>
    </main>
@endsection
