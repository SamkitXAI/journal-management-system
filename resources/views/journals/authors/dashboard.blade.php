@extends('layouts.dashboard')

@section('title', 'Author Dashboard')

@section('content')
    <style>
        /* ---------- Theme ---------- */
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
            --body-bg: #f4f7f6;
        }

        /* ---------- Layout shell ---------- */
        .dashboard-wrapper {
            display: flex;
        }

        .main-content {
            flex-grow: 1;
            background-color: var(--body-bg);
            padding: 2rem;
            width: 100%;
        }

        .author-sidebar {
            width: 280px;
            background-color: var(--primary-color);
            color: #fff;
            min-height: 100vh;
        }

        @media (max-width:991.98px) {
            .main-content {
                padding: 1rem;
            }
        }

        /* Mobile top bar (kept as-is) */
        .mobile-topbar {
            position: relative;
            z-index: 1031;
            background: #fff;
            border-bottom: 1px solid var(--border-color);
        }

        .mobile-topbar .brand img {
            height: 28px;
            display: block;
        }

        @media (min-width:992px) {
            .mobile-topbar {
                display: none !important;
            }
        }

        /* ---------- Header (NEW markup) ---------- */
        .dashboard-header {
            padding-bottom: 1.5rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }

        .header-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            /* avatar pinned to the right at all sizes */
            gap: .75rem;
        }

        .header-line h1 {
            margin: 0;
            font-weight: 700;
            color: var(--text-color);
        }

        .header-meta {
            color: var(--subtle-text-color);
            margin-top: .25rem;
        }

        .header-actions {
            margin-top: .75rem;
        }

        @media (max-width:991.98px) {
            .header-line h1 {
                font-size: 1.25rem;
            }
        }

        /* Avatar */
        .avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.25rem;
            color: #fff;
            background: var(--primary-color);
            box-shadow: 0 6px 12px rgba(0, 0, 0, .12);
            flex: 0 0 auto;
        }

        @media (max-width:575.98px) {
            .avatar {
                width: 56px;
                height: 56px;
                font-size: 1rem;
            }
        }

        /* Submit button */
        .btn-submit-new {
            background-color: var(--primary-color);
            color: #fff;
            font-weight: 600;
            padding: .75rem 1.5rem;
            border-radius: 8px;
            transition: .3s;
        }

        .btn-submit-new:hover {
            background: #fff;
            color: #002a33;
            border: 1px solid #002a33;
            transform: translateY(-2px);
        }

        @media (max-width:991.98px) {
            .btn-submit-new {
                padding: .6rem 1rem;
                border-radius: .6rem;
            }
        }

        /* ---------- Stat cards (2-row layout) ---------- */
        .stat-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: .5rem;
            transition: .3s;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        .stat-top {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .stat-icon {
            font-size: 2.25rem;
            padding: .6rem;
            border-radius: 50%;
            background: var(--secondary-color);
            color: var(--primary-color);
            line-height: 1;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            line-height: 1;
        }

        .stat-label {
            font-size: .9rem;
            color: var(--subtle-text-color);
            margin-top: .25rem;
        }

        @media (min-width:768px) {
            .stat-icon {
                font-size: 2.5rem;
                padding: .8rem;
            }

            .stat-number {
                font-size: 2rem;
            }
        }

        /* ---------- Tables ---------- */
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

        .submissions-table-card .table {
            table-layout: auto;
        }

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

        .submissions-table-card .table tbody th,
        .submissions-table-card .table tbody td {
            vertical-align: middle;
        }

        .submissions-table-card .table th:nth-child(2),
        .submissions-table-card .table td:nth-child(2) {
            min-width: 220px;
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

        /* Status badges */
        .table .status-badge {
            font-size: .8rem;
            font-weight: 600;
            padding: .4em .8em;
            border-radius: 20px;
            white-space: nowrap;
        }

        .status-badge.status-success {
            background: var(--success-color);
            color: #fff;
        }

        .status-badge.status-warning {
            background: var(--warning-color);
            color: #333;
        }

        .status-badge.status-info {
            background: var(--info-color);
            color: #fff;
        }

        .status-badge.status-danger {
            background: var(--danger-color);
            color: #fff;
        }
    </style>


    {{-- MOBILE: logo left, hamburger right --}}
    <div class="mobile-topbar px-3 py-2 d-lg-none">
        <div class="d-flex align-items-center justify-content-between">
            <a class="brand d-flex align-items-center gap-2 text-decoration-none" href="#">
                {{-- Replace with your logo image/include if you have one --}}
                <img src="{{ asset('images/logo.png') }}" alt="Parsvnath Publishing House" onerror="this.style.display='none'">
                <span class="fw-semibold text-dark">PARSVNATH Publishing House</span>
            </a>
            <button class="btn btn-outline-secondary" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Open menu">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </div>

    <div class="dashboard-wrapper">
        {{-- Desktop sidebar (visible ≥ lg) --}}
        <aside class="author-sidebar d-none d-lg-flex flex-column">
            @include('journals.authors.navbar')
        </aside>

        {{-- Mobile offcanvas sidebar (hidden ≥ lg) --}}
        <div class="offcanvas offcanvas-start d-lg-none" style="width:280px;" tabindex="-1" id="mobileSidebar"
            aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="mobileSidebarLabel">Menu</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-0">
                @include('journals.authors.navbar')
            </div>
        </div>

        <main class="main-content">
            {{-- Header: line 1 title, line 2 hello, line 3 button --}}
            <div class="dashboard-header">
                <!-- Row 1: Title (left) + Avatar (right) -->
                <div class="header-line">
                    <h1 class="mb-0">Author Dashboard</h1>
                    <div class="avatar">
                        @if ($user->profile_path)
                            <img src="{{ asset('storage/' . $user->profile_path) }}" alt="Profile Picture"
                                class="rounded-circle" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            {{ strtoupper(Str::substr($user->name ?? 'U', 0, 1)) }}
                        @endif
                    </div>
                </div>

                <!-- Row 2: greeting -->
                <p class="lead mb-0 mt-1">Hello, {{ $user->name }}</p>

                <!-- Row 3: button -->
                {{-- <div class="mt-3">
                    <a href="https://www.parsvnath.in/journals/amit/submit-article" class="btn btn-submit-new">
                        <i class="bi bi-plus-circle-fill me-2"></i> Submit New Manuscript
                    </a>
                </div> --}}
            </div>



            <!-- Stats Cards -->
            <div class="row row-cols-2 row-cols-md-4 g-3">
                <div class="col">
                    <a href="https://www.parsvnath.in/journals/amit/submissions" class="text-decoration-none text-reset">
                        <div class="stat-card">
                            <div class="stat-top">
                                <i class="bi bi-journal-text stat-icon"></i>
                                <div class="stat-number">{{ $total }}</div>
                            </div>
                            <div class="stat-label">Total Submissions</div>
                        </div>
                    </a>
                </div>

                <div class="col">
                    <div class="stat-card">
                        <div class="stat-top">
                            <i class="bi bi-hourglass-split stat-icon"></i>
                            <div class="stat-number">{{ $inReview }}</div>
                        </div>
                        <div class="stat-label">In Review</div>
                    </div>
                </div>

                <div class="col">
                    <div class="stat-card">
                        <div class="stat-top">
                            <i class="bi bi-pencil-square stat-icon"></i>
                            <div class="stat-number">{{ $revision }}</div>
                        </div>
                        <div class="stat-label">Revisions Required</div>
                    </div>
                </div>

                <div class="col">
                    <div class="stat-card">
                        <div class="stat-top">
                            <i class="bi bi-check2-circle stat-icon"></i>
                            <div class="stat-number">{{ $accepted }}</div>
                        </div>
                        <div class="stat-label">Accepted</div>
                    </div>
                </div>
            </div>


            <div class="submissions-table-card mt-4">
                <h3 class="mb-4">Unpublished Manuscripts</h3>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Manuscript ID</th>
                                <th>Title</th>
                                <th>Submitted Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($unpublishedManuscripts as $m)
                                @php
                                    $statusClass = match (strtolower($m->status_label)) {
                                        'accepted' => 'status-success',
                                        'rejected' => 'status-danger',
                                        'in review' => 'status-info',
                                        'revision required' => 'status-warning',
                                        default => 'status-warning',
                                    };
                                @endphp
                                <tr>
                                    <td>MS-{{ $m->id }}</td>
                                    <td class="text-wrap" style="max-width:420px">{{ $m->title }}</td>
                                    <td>{{ $m->created_at->format('d M Y') }}</td>
                                    <td><span class="status-badge {{ $statusClass }}">{{ $m->status_label }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No manuscripts in progress.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end">
                    {{ $unpublishedManuscripts->appends(request()->query())->links() }}
                </div>
            </div>

            {{-- <div class="submissions-table-card mt-4">
                <h3 class="mb-4">Accepted</h3>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Manuscript ID</th>
                                <th>Title</th>
                                <th>Accepted On</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($acceptedManuscripts as $m)
                                <tr>
                                    <td>MS-{{ $m->id }}</td>
                                    <td class="text-wrap" style="max-width:420px">{{ $m->title }}</td>
                                    <td>{{ ($m->updated_at ?? $m->created_at)->format('d M Y') }}</td>
                                    <td><span class="status-badge status-success">Accepted</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No accepted manuscripts yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end">
                    {{ $acceptedManuscripts->appends(request()->query())->links('pagination::bootstrap-4', ['pageName' => 'accepted']) }}
                </div>
            </div> --}}

            <div class="submissions-table-card mt-4">
                <h3 class="mb-4">Published</h3>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Article ID</th>
                                <th scope="col">Title</th>
                                <th scope="col">Published On</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($publishedArticles as $a)
                                <tr>
                                    <th scope="row">AMI-{{ $a->id }}</th>
                                    <td class="text-wrap" style="max-width:420px">{{ $a->title }}</td>
                                    <td>{{ ($a->published_at ?? $a->created_at)->format('d M Y') }}</td>
                                    <td><span class="status-badge status-success">Published</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('articles.show', [$journal->slug, $a->slug ?? $a->id]) }}"
                                            class="btn btn-sm btn-outline-dark">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No published articles yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end">
                    {{ $publishedArticles->appends(request()->query())->links() }}
                </div>
            </div>


        </main>
    </div>

    {{-- Optional: close offcanvas when a link is clicked --}}
    <script>
        document.querySelectorAll('#mobileSidebar a').forEach(a => {
            a.addEventListener('click', () => {
                const oc = bootstrap.Offcanvas.getInstance(document.getElementById('mobileSidebar'));
                oc && oc.hide();
            });
        });
    </script>
@endsection
