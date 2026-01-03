@extends('layouts.dashboard')
@section('title', $pageTitle ?? 'Articles in Issue')

@section('content')
    <style>
        /* --- Base Styles & Variables --- */
        :root {
            --primary-color: #003C48;
            --secondary-color: #005f73;
            --accent-color: #0a9396;
            --background-color: #f8f9fa;
            --card-bg-color: #ffffff;
            --text-color: #212529;
            --subtle-text-color: #6c757d;
            --border-color: #dee2e6;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
            --border-radius: 0.75rem;
        }

        body {
            background-color: var(--background-color);
        }

        /* --- Main Layout --- */
        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background-color: var(--primary-color);
            color: white;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease-in-out;
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease-in-out;
        }

        .main-content-body {
            padding: 1.5rem 2rem;
        }

        /* --- Sidebar --- */
        .sidebar .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .sidebar-header h3 {
            margin: 0;
            font-weight: 700;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
            border-left: 4px solid transparent;
        }

        .sidebar .nav-link i {
            margin-right: 1rem;
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: #ffffff;
        }

        .sidebar .nav-link.active {
            background-color: var(--secondary-color);
            color: #ffffff;
            font-weight: 600;
            border-left-color: var(--accent-color);
        }

        .sidebar .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* --- Main Content Header --- */
        .main-content-header {
            background-color: var(--card-bg-color);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
        }

        .main-content-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }

        .sidebar-toggle-btn {
            display: none;
            /* Hidden on desktop */
            background: none;
            border: none;
            font-size: 1.75rem;
            color: var(--text-color);
            cursor: pointer;
        }


        /* --- Submissions Table Card --- */
        .submissions-table-card {
            background-color: var(--card-bg-color);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-top: 1rem;
            box-shadow: var(--shadow-sm);
        }

        .table-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-controls h3 {
            margin: 0;
            font-weight: 600;
        }

        .table-controls .filter-form {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table {
            border-collapse: separate;
            border-spacing: 0 0.75rem;
            margin-top: -0.75rem;
        }

        .table thead th {
            border: none;
            color: var(--subtle-text-color);
            font-weight: 600;
            padding: 0 1rem 0.5rem 1rem;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            background-color: #fff;
            box-shadow: var(--shadow-sm);
            border-radius: var(--border-radius);
            transition: box-shadow 0.2s ease;
        }

        .table tbody tr:hover {
            box-shadow: var(--shadow-md);
        }

        .table tbody td {
            vertical-align: middle;
            padding: 1rem;
            border: none;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .table tbody tr td:first-child {
            border-top-left-radius: var(--border-radius);
            border-bottom-left-radius: var(--border-radius);
            border-left: 1px solid var(--border-color);
        }

        .table tbody tr td:last-child {
            border-top-right-radius: var(--border-radius);
            border-bottom-right-radius: var(--border-radius);
            border-right: 1px solid var(--border-color);
        }


        /* --- ENHANCED Pagination --- */
        .pagination-wrapper {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .pagination-info {
            font-size: 0.9rem;
            color: var(--subtle-text-color);
        }

        .pagination {
            margin: 0;
        }

        .pagination .page-item .page-link {
            color: var(--secondary-color);
            border: none;
            background-color: transparent;
            border-radius: 0.5rem;
            padding: 0.6rem 1rem;
            margin: 0 2px;
            transition: all 0.2s ease-in-out;
            font-weight: 600;
        }

        .pagination .page-item .page-link:hover {
            background-color: #e9ecef;
            color: var(--primary-color);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            color: white;
            box-shadow: 0 4px 8px rgba(0, 60, 72, 0.2);
            z-index: 3;
        }

        .pagination .page-item.disabled .page-link {
            color: #adb5bd;
            background-color: transparent;
        }

        /* Use icons for prev/next text */
        .page-item:first-child .page-link,
        .page-item:last-child .page-link {
            font-size: 1.2rem;
        }


        .page-link .page-link-text {
            display: none;
            /* Hide default "Previous" and "Next" text */
        }


        /* --- Responsive Design --- */
        @media (max-width: 992px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                z-index: 1030;
                margin-left: -260px;
                /* Hidden by default */
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .dashboard-wrapper.sidebar-open .sidebar {
                margin-left: 0;
            }

            .sidebar-toggle-btn {
                display: block;
            }

            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 1020;
                display: none;
            }

            .dashboard-wrapper.sidebar-open .sidebar-overlay {
                display: block;
            }
        }

        @media (max-width: 576px) {
            .pagination-wrapper {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .pagination-wrapper {
                justify-content: center;
            }
        }

        /* Actions cell = right aligned, vertically centered, consistent gaps */
        .action-cell {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: .5rem;
            flex-wrap: wrap;
            /* keeps tidy on small widths */
        }

        /* Make small buttons equal height and center icon+text nicely */
        .action-cell .btn.btn-sm {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .35rem .55rem;
            /* consistent height */
            line-height: 1;
            /* avoid baseline wobble */
        }

        /* Nudge Bootstrap Icons so the pencil sits centered */
        .action-cell .bi {
            position: relative;
            top: 1px;
            /* tiny vertical correction */
        }
    </style>
    <div class="dashboard-wrapper">
        <nav class="sidebar d-none d-lg-flex">
            @include('journals.editors.navbar')
        </nav>

        <main class="main-content">
            <div class="main-content-header">
                <a class="btn btn-outline-secondary" href="{{ route('editor.show.issues', $journal->slug) }}">
                    <i class="bi bi-arrow-left"></i> Back to Issues
                </a>
            </div>

            <div class="main-content-body">
                <div class="submission-form-card mb-4">
                    <h3 class="mb-1">{{ $issue->title ?? 'Issue' }} {{ $issue->year ? '• ' . $issue->year : '' }}</h3>
                    <div class="text-muted">
                        @if ($issue->published_at)
                            Published: {{ \Illuminate\Support\Carbon::parse($issue->published_at)->format('M j, Y') }}
                        @endif
                    </div>
                </div>

                <div class="submissions-table-card">
                    <div class="table-controls">
                        <h3 class="m-0">Articles</h3>

                        <form method="get" class="filter-form">
                            <select name="section_type_id" class="form-select me-2" style="width:auto">
                                <option value="">All Sections</option>
                                @foreach ($sectionTypes as $st)
                                    <option value="{{ $st->id }}" @selected(request('section_type_id') == $st->id)>{{ $st->name }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="status" class="form-select me-2" style="width:auto">
                                <option value="">All Status</option>
                                <option value="published" @selected(request('status') == 'published')>Published</option>
                                <option value="ahead_of_print" @selected(request('status') == 'ahead_of_print')>Ahead of Print</option>
                                <option value="in_press" @selected(request('status') == 'in_press')>In Press</option>
                                <option value="draft" @selected(request('status') == 'draft')>Draft</option>
                            </select>

                            <input type="text" name="q" class="form-control me-2" value="{{ request('q') }}"
                                placeholder="Search title/authors…">

                            <button class="btn btn-primary">Filter</button>
                            @if (request()->hasAny(['section_type_id', 'status', 'q']))
                                <a href="{{ route('editor.issues.show', [$journal->slug, $issue->id]) }}"
                                    class="btn btn-outline-secondary ms-2">Reset</a>
                            @endif
                        </form>
                    </div>

                    @if ($articles->count())
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Section</th>
                                        <th>Title</th>
                                        <th>Authors</th>
                                        <th>Pages</th>
                                        <th>Status</th>
                                        <th>Access</th>
                                        <th style="width:140px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($articles as $a)
                                        <tr>
                                            <td>{{ $a->sectionType->name ?? '—' }}</td>
                                            <td class="fw-semibold">
                                                {{-- Change to your actual article route --}}
                                                <a
                                                    href="{{ route('articles.show', [$journal->slug, $a->slug]) }}">{{ $a->title }}</a>
                                            </td>
                                            <td>{{ $a->authors }}</td>
                                            <td>{{ $a->start_page }}@if ($a->end_page)
                                                    -{{ $a->end_page }}
                                                @endif
                                            </td>
                                            <td>
                                                <span
                                                    class="status-badge
                                            @if ($a->status == 'published') status-published
                                            @elseif($a->status == 'accepted') status-accepted
                                            @elseif($a->status == 'under_review') status-under_review
                                            @elseif($a->status == 'submitted') status-submitted
                                            @elseif($a->status == 'rejected') status-rejected @endif">
                                                    {{ str_replace('_', ' ', ucfirst($a->status)) }}
                                                </span>
                                            </td>
                                            <td class="text-capitalize">{{ $a->access_type ?? '—' }}</td>
                                            <td class="action-cell">
                                                @if (!empty($a->pdf_path))
                                                    <a class="btn btn-sm btn-outline-secondary"
                                                        href="{{ asset($a->pdf_path) }}" target="_blank">
                                                        <i class="bi bi-file-pdf"></i><span>PDF</span>
                                                    </a>
                                                @endif

                                                @if (!empty($a->epub_path))
                                                    <a class="btn btn-sm btn-outline-secondary"
                                                        href="{{ asset($a->epub_path) }}" target="_blank">
                                                        <i class="bi bi-book"></i><span>EPUB</span>
                                                    </a>
                                                @endif

                                                <a class="btn btn-sm btn-primary"
                                                    href="{{ route('editor.edit.article', ['journalSlug' => $journal->slug, 'article' => $a->id]) }}">
                                                    <i class="bi bi-pencil-square"></i><span>Edit</span>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="pagination-wrapper">
                            <div class="pagination-info">
                                Showing {{ $articles->firstItem() }}–{{ $articles->lastItem() }} of
                                {{ $articles->total() }}
                            </div>
                            {{ $articles->links() }}
                        </div>
                    @else
                        <div class="alert alert-info mb-0">No articles found for this issue.</div>
                    @endif
                </div>
            </div>
        </main>
    </div>
@endsection
