@extends('layouts.base')

@section('title', 'Ahead of Print - ' . $journal->name)

@section('content')

    <div class="container mt-4">
        <h2 class="mb-4">Latest Articles (Ahead of Print)</h2>

        @if ($articles->isEmpty())
            <div class="alert alert-info">
                <strong>Latest Articles</strong><br>
                Articles published online under the Ahead of Print model are considered published and can be cited and
                quoted using the DOI as the reference source. Wolters Kluwer Medknow policy stipulates that changes to
                published articles will not be made without following established procedures for correcting the scientific
                record.
                <br><br>
                <strong>Disclaimer:</strong> Articles appearing in this Latest Articles section have been peer-reviewed and
                accepted for publication in this journal and posted online before issue publication. Articles appearing here
                may contain statements, opinions, and information that have errors in facts, figures, or interpretation.
                Accordingly, Wolters Kluwer, the editors and authors and their respective employees are not responsible or
                liable for the use of any such inaccurate or misleading data, opinion or information contained in the
                articles in this section.
                <br><br>
                <strong>No articles available at this time. Please try again later.</strong>
            </div>
        @else
            <div class="row">
                @foreach ($articles as $article)
                    <div class="col-md-12 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">{{ $article->title }}</h5>
                                <p class="card-text">
                                    <small class="text-muted">{{ $article->authors }}</small>
                                </p>
                                <p>{{ Str::limit(strip_tags($article->abstract), 200) }}</p>
                                <a href="{{ route('articles.show', ['journalSlug' => $journal->slug, 'articleSlug' => $article->slug]) }}"
                                    class="btn btn-primary">View Article</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
