@extends('layouts.dashboard')

@section('title', 'Editor Dashboard')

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

        /* --- Stat Cards --- */
        .stat-card {
            background-color: var(--card-bg-color);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .stat-card .stat-icon {
            font-size: 2rem;
            margin-right: 1.5rem;
            padding: 1rem;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
        }

        .stat-card .stat-info .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stat-card .stat-info .stat-label {
            font-size: 0.9rem;
            color: var(--subtle-text-color);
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

        .status-badge {
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 20px;
            color: white;
            min-width: 100px;
            text-align: center;
        }

        .status-published {
            background-color: #6f42c1;
        }

        .status-accepted {
            background-color: #28a745;
        }

        .status-under_review {
            background-color: #17a2b8;
        }

        .status-submitted {
            background-color: #ffc107;
            color: #333;
        }

        .status-rejected {
            background-color: #dc3545;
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

        .page-link[rel='prev']::before {
            /* content: ; */
            /* Bootstrap Icon Chevron Left */
            font-family: 'bootstrap-icons';
        }

        .page-link[rel='next']::before {
            /* content: '\\F285'; */
            /* Bootstrap Icon Chevron Right */
            font-family: 'bootstrap-icons';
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
    </style>

    <div class="dashboard-wrapper" id="dashboardWrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            @include('journals.editors.navbar')
        </nav>

        <!-- Mobile Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Main Content -->
        <div class="main-content">
            <header class="main-content-header">
                <button class="sidebar-toggle-btn" id="sidebarToggleBtn">
                    <i class="bi bi-list"></i>
                </button>
                <h1>Editor Dashboard</h1>
                <!-- You can add user profile dropdown here -->
            </header>

            <main class="main-content-body">
                <!-- Stat Cards -->
                <div class="row">
                    @php
                        // Calculate counts here to avoid multiple queries if possible
                        $totalCount = $stats['total'] ?? 0;
                        $reviewCount = $stats['under_review'] ?? 0;
                        $acceptedCount = $stats['accepted'] ?? 0;
                        $rejectedCount = $stats['rejected'] ?? 0;
                        $publishedCount = $stats['published'] ?? 0;
                    @endphp
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <a href="{{ route('editor.submissions.list', ['journalSlug' => $journal->slug, 'status' => 'all']) }}"
                            class="text-decoration-none">
                            <div class="stat-card"><i class="bi bi-journal-text stat-icon"></i>
                                <div class="stat-info">
                                    <div class="stat-number">{{ $totalCount }}</div>
                                    <div class="stat-label">Total Submissions</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <a href="{{ route('editor.submissions.list', ['journalSlug' => $journal->slug, 'status' => 'under_review']) }}"
                            class="text-decoration-none">
                            <div class="stat-card"><i class="bi bi-hourglass-split stat-icon"></i>
                                <div class="stat-info">
                                    <div class="stat-number">{{ $reviewCount }}</div>
                                    <div class="stat-label">In Review</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <a href="{{ route('editor.submissions.list', ['journalSlug' => $journal->slug, 'status' => 'accepted']) }}"
                            class="text-decoration-none">
                            <div class="stat-card"><i class="bi bi-check2-circle stat-icon"></i>
                                <div class="stat-info">
                                    <div class="stat-number">{{ $acceptedCount }}</div>
                                    <div class="stat-label">Accepted</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <a href="{{ route('editor.submissions.list', ['journalSlug' => $journal->slug, 'status' => 'rejected']) }}"
                            class="text-decoration-none">
                            <div class="stat-card"><i class="bi bi-x-circle stat-icon"></i>
                                <div class="stat-info">
                                    <div class="stat-number">{{ $rejectedCount }}</div>
                                    <div class="stat-label">Rejected</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <a href="{{ route('editor.submissions.list', ['journalSlug' => $journal->slug, 'status' => 'published']) }}"
                            class="text-decoration-none">
                            <div class="stat-card"><i class="bi bi-book-fill stat-icon"></i>
                                <div class="stat-info">
                                    <div class="stat-number">{{ $publishedCount }}</div>
                                    <div class="stat-label">Published</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Submissions Table -->
                <div class="submissions-table-card">
                    <div class="table-controls">
                        <h3>{{ $pageTitle ?? 'Recent Submissions' }}</h3>
                        <form action="{{ url()->current() }}" method="GET" class="filter-form">
                            <label for="per_page" class="form-label mb-0">Show:</label>
                            <select name="per_page" id="per_page" class="form-select form-select-sm" style="width: auto;"
                                onchange="this.form.submit()">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            </select>
                            <label for="per_page" class="form-label mb-0">entries</label>
                        </form>
                    </div>

                    @if ($manuscripts->isEmpty())
                        <p class="text-muted text-center mt-4">No submissions found.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Email</th>
                                        <th>Section</th>
                                        <th>Status</th>
                                        <th>Submitted</th>
                                        <th>File</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($manuscripts as $manuscript)
                                        <tr>
                                            <td>{{ $manuscript->title }}</td>
                                            <td>{{ $manuscript->author->name ?? 'N/A' }}</td>
                                            <td>{{ $manuscript->author->email ?? 'N/A' }}</td>
                                            <td>{{ $manuscript->sectionType->name ?? 'N/A' }}</td>
                                            <td><span
                                                    class="status-badge status-{{ $manuscript->status }}">{{ Str::of($manuscript->status)->replace('_', ' ')->title() }}</span>
                                            </td>
                                            <td>{{ $manuscript->created_at->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ asset('storage/' . $manuscript->file_path) }}" target="_blank"
                                                    class="btn btn-sm btn-outline-secondary" title="View in new tab">
                                                    <i class="bi bi-eye-fill"></i> View
                                                </a>
                                            </td>
                                            <td>
                                                @if ($manuscript->status === 'published')
                                                    <span class="fw-semibold text-success">Published</span>
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('editor.submission.status', ['journalSlug' => $journal->slug, 'id' => $manuscript->id]) }}">
                                                        @csrf
                                                        <div class="input-group">
                                                            <select name="status" class="form-select form-select-sm">
                                                                <option value="submitted" @selected($manuscript->status === 'submitted')>
                                                                    Submitted</option>
                                                                <option value="under_review" @selected($manuscript->status === 'under_review')>
                                                                    Under Review</option>
                                                                <option value="accepted" @selected($manuscript->status === 'accepted')>
                                                                    Accepted</option>
                                                                <option value="rejected" @selected($manuscript->status === 'rejected')>
                                                                    Rejected</option>
                                                                <option value="published" @selected($manuscript->status === 'published')>
                                                                    Published</option>
                                                            </select>
                                                            <button type="submit"
                                                                class="btn btn-sm btn-primary">Update</button>
                                                        </div>
                                                    </form>
                                                @endif
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Section -->
                        <div class="pagination-wrapper">
                            <div class="pagination-info">
                                Showing {{ $manuscripts->firstItem() }} to {{ $manuscripts->lastItem() }} of
                                {{ $manuscripts->total() }} results
                            </div>
                            <nav>
                                {{-- This will now render the Bootstrap 5 pagination view --}}
                                {!! $manuscripts->appends(request()->query())->links() !!}
                            </nav>
                        </div>

                    @endif
                </div>
            </main>
        </div>
    </div>

    {{-- Toast container --}}
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1080">
        <div id="mailToast"
            class="toast align-items-center text-bg-{{ session('mail_ok') === true ? 'success' : 'danger' }} border-0"
            role="status" aria-live="polite" aria-atomic="true" data-bs-delay="3500">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('mail_msg') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if (session()->has('mail_ok'))
                const el = document.getElementById('mailToast');
                if (el) {
                    const t = new bootstrap.Toast(el);
                    t.show();
                }
            @endif
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
            const dashboardWrapper = document.getElementById('dashboardWrapper');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            // Function to toggle the sidebar
            const toggleSidebar = () => {
                dashboardWrapper.classList.toggle('sidebar-open');
            };

            if (sidebarToggleBtn) {
                sidebarToggleBtn.addEventListener('click', toggleSidebar);
            }

            if (sidebarOverlay) {
                // Close sidebar when clicking on the overlay
                sidebarOverlay.addEventListener('click', toggleSidebar);
            }
        });
    </script>

@endsection
