@extends('layouts.dashboard')

@section('title', 'My Submissions')

@section('content')
    <style>
        :root {
            --primary-color: #003C48;
            --secondary-color: #F0F8FF;
            --text-color: #333;
            --subtle-text-color: #555;
            --border-color: #e0e0e0;
            --body-bg: #f4f7f6;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --danger-color: #dc3545;
        }

        .dashboard-wrapper {
            display: flex;
        }

        .main-content {
            flex-grow: 1;
            background: var(--body-bg);
            padding: 2rem;
            width: 100%;
        }

        .author-sidebar {
            width: 280px;
            background: var(--primary-color);
            color: #fff;
            min-height: 100vh;
        }

        @media (max-width:991.98px) {
            .main-content {
                padding: 1rem;
            }
        }

        /* MOBILE topbar: logo left, hamburger absolute right */
        .mobile-topbar {
            position: relative;
            z-index: 1031;
            background: #fff;
            border-bottom: 1px solid var(--border-color);
            padding: .5rem .75rem;
        }

        .mobile-topbar .brand {
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .mobile-topbar .brand img {
            height: 28px;
            display: block;
        }

        .mobile-topbar .hamburger {
            position: absolute;
            top: 6px;
            right: 12px;
        }

        @media (min-width:992px) {
            .mobile-topbar {
                display: none !important;
            }
        }

        .page-header {
            padding-bottom: 1.5rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }

        .page-header h1 {
            font-weight: 700;
            color: var(--text-color);
        }

        .submissions-table-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 2rem;
        }

        .submissions-table-card h3 {
            font-weight: 600;
            color: var(--text-color);
        }

        /* Table polish + responsive header */
        .submissions-table-card .table thead {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f5fafc;
            box-shadow: 0 1px 0 rgba(0, 0, 0, .06);
        }

        .submissions-table-card .table thead th {
            background: inherit;
            color: var(--primary-color);
            font-weight: 700;
            font-size: .875rem;
            text-transform: uppercase;
            letter-spacing: .02em;
            white-space: nowrap;
            border-bottom: 2px solid var(--border-color);
            vertical-align: middle;
        }

        .submissions-table-card .table tbody td,
        .submissions-table-card .table tbody th {
            vertical-align: middle;
        }

        .submissions-table-card .table th:nth-child(2),
        .submissions-table-card .table td:nth-child(2) {
            min-width: 240px;
        }

        .manuscript-title {
            font-weight: 600;
            color: var(--text-color);
        }

        .manuscript-author {
            font-size: .9rem;
            color: var(--subtle-text-color);
        }

        .download-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .download-link:hover {
            text-decoration: underline;
        }

        .status-badge {
            font-size: .8rem;
            font-weight: 600;
            padding: .35em .7em;
            border-radius: 20px;
            color: #fff;
            white-space: nowrap;
        }

        .status-success {
            background: var(--success-color);
        }

        .status-warning {
            background: var(--warning-color);
            color: #333;
        }

        .status-info {
            background: var(--info-color);
        }

        .status-danger {
            background: var(--danger-color);
        }

        @media (max-width:575.98px) {
            .submissions-table-card .table thead th {
                font-size: .8rem;
                padding-top: .5rem;
                padding-bottom: .5rem;
            }

            .submissions-table-card .table tbody td,
            .submissions-table-card .table tbody th {
                font-size: .9rem;
            }
        }
    </style>

    {{-- MOBILE: logo left, hamburger right --}}
    <div class="mobile-topbar d-lg-none">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Parsvnath Publishing House" onerror="this.style.display='none'">
            <span class="fw-semibold text-dark">PARSVNATH Publishing House</span>
        </div>
        <button class="btn btn-outline-secondary hamburger" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Open menu">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <div class="dashboard-wrapper">
        {{-- Desktop sidebar (visible ≥ lg) --}}
        <aside class="author-sidebar d-none d-lg-flex flex-column">
            @include('journals.authors.navbar')
        </aside>

        {{-- Mobile offcanvas sidebar (< lg) --}}
        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar"
            aria-labelledby="mobileSidebarLabel" style="width:280px;">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="mobileSidebarLabel">Menu</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-0">
                @include('journals.authors.navbar')
            </div>
        </div>

        <main class="main-content">
            <div class="page-header">
                <h1>My Submissions</h1>
            </div>

            <div class="submissions-table-card">
                <h3 class="mb-4">Manuscript History</h3>
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-sm">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Title & Author</th>
                                <th scope="col">Manuscript File</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($manuscripts as $manuscript)
                                <tr>
                                    <td>{{ 'MS-' . $manuscript->id }}</td>
                                    <td>
                                        <div class="manuscript-title">{{ $manuscript->title }}</div>
                                        <div class="manuscript-author">{{ $manuscript->authors ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        @if ($manuscript->file_path)
                                            <a href="{{ asset('storage/' . $manuscript->file_path) }}" class="download-link"
                                                download>
                                                <i class="bi bi-file-earmark-arrow-down-fill"></i> Download
                                            </a>
                                        @else
                                            <span class="text-muted">No File</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $status = strtolower($manuscript->status_label);
                                            $badgeClass = match ($status) {
                                                'submitted', 'in review' => 'status-info',
                                                'revision required' => 'status-warning',
                                                'accepted' => 'status-success',
                                                'rejected' => 'status-danger',
                                                default => 'status-info',
                                            };
                                        @endphp
                                        <span
                                            class="status-badge {{ $badgeClass }}">{{ $manuscript->status_label }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <strong>No manuscripts submitted yet.</strong>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
@endsection
