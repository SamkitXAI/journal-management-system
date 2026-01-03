@extends('layouts.base')

@section('title', 'Previous Issues - ' . $journal->name)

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
        color: #212529;
    }
    .year-controls .form-select, .year-controls .btn {
        border-radius: 0.5rem;
        font-weight: 500;
    }
    .issue-card {
        background-color: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
        padding: 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .issue-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }
    .issue-card h5 {
        font-weight: 600;
        color: #0d6efd;
    }
    .issue-card .issue-meta {
        color: #6c757d;
        font-size: 0.9rem;
    }
    .issue-card .btn-primary {
        border-radius: 0.5rem;
        font-weight: 600;
    }
</style>



<div class="page-header">
    <div class="container">
        <h1>Previous Issues</h1>
        <p class="lead text-muted">Browse the archives of {{ $journal->name }}</p>
    </div>
</div>

<div class="container">
    <!-- Year Navigation -->
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center year-controls">
            <a href="{{ route('issues.show', ['journalSlug' => $journal->slug, 'year' => $year - 1]) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Previous Year
            </a>
            <form method="GET" class="d-flex align-items-center m-0">
                <label for="year" class="me-2 fw-bold">Year:</label>
                <select name="year" id="year" onchange="this.form.submit()" class="form-select w-auto">
                    @foreach ($availableYears as $yr)
                        <option value="{{ $yr }}" {{ $yr == $year ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('issues.show', ['journalSlug' => $journal->slug, 'year' => $year + 1]) }}" class="btn btn-outline-secondary">
                Next Year <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Issues List -->
    @forelse($issues as $issue)
        <div class="issue-card">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5>Volume {{ $issue->volume }}, {{ $issue->title }}</h5>
                    <p class="issue-meta mb-2">
                        <i class="bi bi-calendar-event"></i> {{ \Carbon\Carbon::parse($issue->publish_date)->format('F Y') }} | 
                        <i class="bi bi-journal-text"></i> {{ $issue->articles_count }} published articles
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('issue.show', [$journal->slug, $issue->slug]) }}" class="btn btn-primary">
                        View Issue <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle-fill me-2"></i>
            No issues found for the year {{ $year }}.
        </div>
    @endforelse
</div>
@endsection
