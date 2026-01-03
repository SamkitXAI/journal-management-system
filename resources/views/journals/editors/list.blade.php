@extends('layouts.dashboard')

@section('title', $pageTitle)

@section('content')
    <style>
        :root {
            --primary-color: #003C48;
            --secondary-color: #F0F8FF;
            --text-color: #333;
            --subtle-text-color: #555;
            --border-color: #e0e0e0;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --danger-color: #dc3545;
            --published-color: #6f42c1;
            --body-bg: #f4f7f6;
        }
        .dashboard-wrapper { display: flex; }
        .main-content { flex-grow: 1; background-color: var(--body-bg); padding: 2rem; }
        .page-header { padding-bottom: 1.5rem; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); }
        .page-header h1 { font-weight: 700; color: var(--text-color); }
        .page-header .breadcrumb-item a { color: var(--primary-color); text-decoration: none; }
        .page-header .breadcrumb-item.active { color: var(--subtle-text-color); }
        .submissions-table-card { background-color: #ffffff; border: 1px solid var(--border-color); border-radius: 12px; padding: 2rem; margin-top: 2rem; }
        .table { border-collapse: separate; border-spacing: 0 1rem; }
        .table thead th { border: none; color: var(--subtle-text-color); font-weight: 600; padding-bottom: 1rem; }
        .table tbody tr { background-color: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-radius: 10px; }
        .table tbody td { vertical-align: middle; padding: 1rem; border: none; }
        .table tbody td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
        .table tbody td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
        .status-badge { font-size: 0.8rem; font-weight: 600; padding: 0.4em 0.8em; border-radius: 20px; }
        .status-badge.status-success { background-color: var(--success-color); color: white; }
        .status-badge.status-warning { background-color: var(--warning-color); color: #333; }
        .status-badge.status-info { background-color: var(--info-color); color: white; }
        .status-badge.status-danger { background-color: var(--danger-color); color: white; }
        .status-badge.status-published { background-color: var(--published-color); color: white; }
    </style>

    <div class="dashboard-wrapper">
        @include('journals.editors.navbar')

        <main class="main-content">
            <div class="page-header">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('editor.dashboard', ['journalSlug' => $journal->slug]) }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $pageTitle }}</li>
                    </ol>
                </nav>
                <h1>{{ $pageTitle }}</h1>
            </div>

            <div class="submissions-table-card">
                @if ($manuscripts->isEmpty())
                    <p class="text-muted text-center mt-4">No submissions found with this status.</p>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Corresponding Author</th>
                                    <th>Section</th>
                                    <th>Status</th>
                                    <th>Submitted On</th>
                                    <th>File</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($manuscripts as $manuscript)
                                    <tr>
                                        <td>{{ $manuscript->title }}</td>
                                        {{-- UPDATED: Changed to 'author' to match the relationship --}}
                                        <td>{{ $manuscript->author->name ?? 'N/A' }}</td>
                                        <td>{{ $manuscript->sectionType->name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="status-badge 
                                                @if ($manuscript->status === 'published') status-published
                                                @elseif ($manuscript->status === 'accepted') status-success
                                                @elseif($manuscript->status === 'under_review') status-info
                                                @elseif($manuscript->status === 'submitted') status-warning
                                                @elseif($manuscript->status === 'rejected') status-danger
                                                @endif">
                                                {{ Str::of($manuscript->status)->replace('_', ' ')->title() }}
                                            </span>
                                        </td>
                                        <td>{{ $manuscript->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ asset('storage/' . $manuscript->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View in new tab">
                                                <i class="bi bi-eye-fill"></i> View
                                            </a>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('editor.submission.status', ['journalSlug' => $journal->slug, 'id' => $manuscript->id]) }}">
                                                @csrf
                                                <div class="input-group">
                                                    <select name="status" class="form-select form-select-sm">
                                                        <option value="submitted" @selected($manuscript->status === 'submitted')>Submitted</option>
                                                        <option value="under_review" @selected($manuscript->status === 'under_review')>Under Review</option>
                                                        <option value="accepted" @selected($manuscript->status === 'accepted')>Accepted</option>
                                                        <option value="rejected" @selected($manuscript->status === 'rejected')>Rejected</option>
                                                        <option value="published" @selected($manuscript->status === 'published')>Published</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </main>
    </div>
@endsection
