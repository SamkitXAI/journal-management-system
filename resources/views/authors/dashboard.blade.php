@extends('layouts.author_dashboard')

@section('title', 'Parsvnath - Author Dashboard')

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

        body,
        html {
            padding-top: 30px;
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

        .submissions-table-card .nav-tabs .nav-link {
            border: none;
            border-bottom: 2px solid transparent;
            font-weight: 600;
        }

        .submissions-table-card .nav-tabs .nav-link.active {
            border-bottom-color: #212529;
            color: #000;
        }

        .submissions-table-card .tab-content {
            border-radius: 0 0 .75rem .75rem;
        }

        /* File column eye icon */
        .file-eye {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 50%;
            transition: background .2s ease;
            text-decoration: none;
        }

        .file-eye:hover {
            background: #f1f3f5;
        }

        .file-eye i {
            font-size: 1.2rem;
            line-height: 1;
        }

        /* swap closed → open on hover for hover-capable devices */
        .file-eye .icon-open {
            display: none;
        }

        .file-eye:hover .icon-closed {
            display: none;
        }

        .file-eye:hover .icon-open {
            display: inline;
        }

        /* Disabled eye */
        .file-eye.disabled {
            pointer-events: none;
            opacity: .35;
        }

        .kebab-btn {
            line-height: 1;
        }

        .dropdown-item i {
            width: 1.1rem;
        }
    </style>


    {{-- MOBILE: logo left, hamburger right --}}
    <div class="mobile-topbar px-3 py-2 d-lg-none">
        <div class="d-flex align-items-center justify-content-between">
            <a class="brand d-flex align-items-center gap-2 text-decoration-none" href="#">
                {{-- Replace with your logo image/include if you have one --}}
                <img src="{{ asset('/images/logo.png') }}" alt="Parsvnath Publishing House"
                    onerror="this.style.display='none'">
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
            @include('authors.navbar')
        </aside>

        {{-- Mobile offcanvas sidebar (hidden ≥ lg) --}}
        <div class="offcanvas offcanvas-start d-lg-none" style="width:280px;" tabindex="-1" id="mobileSidebar"
            aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="mobileSidebarLabel">Menu</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-0">
                @include('authors.navbar')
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
                    <a href="{{ route('author.submissions', array_filter(['journal' => request('journal')])) }}"
                        class="text-decoration-none text-reset">
                        <div class="stat-card">
                            <div class="stat-top">
                                <i class="bi bi-journal-text stat-icon"></i>
                                <div class="stat-number">{{ $total }}</div>
                            </div>
                            <div class="stat-label">Total Submissions</div>
                        </div>
                    </a>
                </div>

                <a href="{{ route('author.submissions', array_filter(['type' => 'in_review', 'journal' => request('journal')])) }}"
                    class="text-decoration-none text-reset">
                    <div class="col">
                        <div class="stat-card">
                            <div class="stat-top">
                                <i class="bi bi-hourglass-split stat-icon"></i>
                                <div class="stat-number">{{ $inReview }}</div>
                            </div>
                            <div class="stat-label">In Review</div>
                        </div>
                    </div>
                </a>

                <a href="{{ route('author.submissions', array_filter(['type' => 'revision', 'journal' => request('journal')])) }}"
                    class="text-decoration-none text-reset">
                    <div class="col">
                        <div class="stat-card">
                            <div class="stat-top">
                                <i class="bi bi-pencil-square stat-icon"></i>
                                <div class="stat-number">{{ $revision }}</div>
                            </div>
                            <div class="stat-label">Revisions Required</div>
                        </div>
                    </div>
                </a>

                <a href="{{ route('author.submissions', array_filter(['type' => 'accepted', 'journal' => request('journal')])) }}"
                    class="text-decoration-none text-reset">
                    <div class="col">
                        <div class="stat-card">
                            <div class="stat-top">
                                <i class="bi bi-check2-circle stat-icon"></i>
                                <div class="stat-number">{{ $accepted }}</div>
                            </div>
                            <div class="stat-label">Accepted</div>
                        </div>
                    </div>
                </a>
            </div>


            <div class="submissions-table-card mt-4">
                <h3 class="mb-4">Manuscripts</h3>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Manuscript ID</th>
                                <th>Title</th>
                                <th class="text-center">File</th> {{-- NEW --}}
                                <th>Journal</th>
                                <th>Submitted Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($unpublishedManuscripts as $m)
                                @php
                                    $statusClass = match (strtolower($m->status)) {
                                        'accepted' => 'status-success',
                                        'rejected' => 'status-danger',
                                        'in review' => 'status-info',
                                        'revision required' => 'status-warning',
                                        default => 'status-warning',
                                    };
                                @endphp
                                <tr>
                                    <td>MS-{{ $m->id }}</td>

                                    {{-- Title --}}
                                    <td class="text-wrap" style="max-width:420px">
                                        {{ $m->title }}
                                    </td>

                                    {{-- NEW: File column with eye icon --}}
                                    <td class="text-center">
                                        @php
                                            $fileUrl = !empty($m->file_path)
                                                ? asset('storage/' . ltrim($m->file_path, '/'))
                                                : null;
                                        @endphp

                                        @if ($fileUrl)
                                            <a href="{{ $fileUrl }}" class="file-eye"
                                                title="View (desktop) / Download (mobile)">
                                                <i class="bi bi-eye icon-closed"></i>
                                                <i class="bi bi-eye-fill icon-open"></i>
                                            </a>
                                        @else
                                            <span class="file-eye disabled" aria-disabled="true">
                                                <i class="bi bi-eye-slash icon-closed"></i>
                                            </span>
                                        @endif
                                    </td>

                                    <td>{{ $m->journal->name ?? 'N/A' }}</td>
                                    <td>{{ $m->created_at->format('d M Y') }}</td>
                                    <td><span class="status-badge {{ $statusClass }}">{{ $m->status }}</span></td>

                                    {{-- Actions: 3-dot menu --}}
                                    <td class="text-center">
                                        @php
                                            $fileUrl = !empty($m->file_path)
                                                ? asset('storage/' . ltrim($m->file_path, '/'))
                                                : null;
                                        @endphp

                                        <div class="dropdown">
                                            <button class="btn btn-link text-secondary p-0 kebab-btn"
                                                id="rowActions-{{ $m->id }}" data-bs-toggle="dropdown"
                                                aria-expanded="false" aria-label="Open actions menu">
                                                <i class="bi bi-three-dots-vertical" style="font-size:1.25rem;"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow"
                                                aria-labelledby="rowActions-{{ $m->id }}">
                                                @if ($fileUrl)
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                                            href="{{ $fileUrl }}" target="_blank" rel="noopener">
                                                            <i class="bi bi-eye"></i> <span>View manuscript</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center gap-2"
                                                            href="{{ $fileUrl }}" download>
                                                            <i class="bi bi-download"></i> <span>Download</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                @endif

                                                {{-- @if (strtolower($m->status) === 'accepted')
                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item d-flex align-items-center gap-2"
                                                            data-bs-toggle="modal" data-bs-target="#payModal"
                                                            data-mid="{{ $m->id }}"
                                                            data-title="{{ $m->title }}"
                                                            data-payee="ABC Publications"
                                                            data-upi="abc.publications@okicici">
                                                            <i class="bi bi-currency-rupee"></i> <span>Pay / NEFT</span>
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                @endif --}}

                                                @if (strtolower($m->status) === 'submitted')
                                                    <li>
                                                        <form action="{{ route('manuscripts.destroy', $m->id) }}"
                                                            method="POST" onsubmit="return confirm('Move to trash?')">
                                                            @csrf @method('DELETE')
                                                            <button type="submit"
                                                                class="dropdown-item text-danger d-flex align-items-center gap-2">
                                                                <i class="bi bi-trash"></i> <span>Move to trash</span>
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endif

                                            </ul>
                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No manuscripts in progress.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end">
                    {{ $unpublishedManuscripts->appends(request()->query())->links() }}
                </div>
            </div>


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

    <div class="modal fade" id="payModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="payModalTitle">Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body submissions-table-card">
                    {{-- Tabs --}}
                    <ul class="nav nav-tabs" id="paymentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="online-tab" data-bs-toggle="tab"
                                data-bs-target="#online" type="button" role="tab" aria-controls="online"
                                aria-selected="true">
                                Online (UPI/QR)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="neft-tab" data-bs-toggle="tab" data-bs-target="#neft"
                                type="button" role="tab" aria-controls="neft" aria-selected="false">
                                NEFT / IMPS
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content p-3 border border-top-0 rounded-bottom" id="paymentTabsContent"
                        style="background:#fff;">
                        {{-- Online --}}
                        <div class="tab-pane fade show active" id="online" role="tabpanel"
                            aria-labelledby="online-tab">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-5 d-flex justify-content-center">
                                    <div class="p-3 rounded-3 border" style="background:#f8f9fa;">
                                        <svg width="260" height="260" viewBox="0 0 260 260"
                                            xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Dummy QR Code"
                                            class="qr-svg">
                                            <rect width="260" height="260" fill="#fff" />
                                            <rect x="10" y="10" width="70" height="70" fill="#000" />
                                            <rect x="180" y="10" width="70" height="70" fill="#000" />
                                            <rect x="10" y="180" width="70" height="70" fill="#000" />
                                            <rect x="95" y="95" width="20" height="20" fill="#000" />
                                            <rect x="120" y="95" width="20" height="20" fill="#000" />
                                            <rect x="145" y="95" width="20" height="20" fill="#000" />
                                            <rect x="95" y="120" width="20" height="20" fill="#000" />
                                            <rect x="145" y="120" width="20" height="20" fill="#000" />
                                            <rect x="95" y="145" width="20" height="20" fill="#000" />
                                            <rect x="120" y="145" width="20" height="20" fill="#000" />
                                            <rect x="145" y="145" width="20" height="20" fill="#000" />
                                            <rect x="200" y="110" width="30" height="30" fill="#000" />
                                            <rect x="170" y="140" width="15" height="15" fill="#000" />
                                            <rect x="70" y="200" width="30" height="30" fill="#000" />
                                            <rect x="130" y="200" width="15" height="15" fill="#000" />
                                            <rect x="30" y="120" width="15" height="15" fill="#000" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="col-md-7">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label">Payee Name</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="payeeName"
                                                    value="ABC Publications" readonly>
                                                <button class="btn btn-outline-secondary" type="button"
                                                    data-copy="#payeeName">Copy</button>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">UPI ID</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="upiId"
                                                    value="abc.publications@okicici" readonly>
                                                <button class="btn btn-outline-secondary" type="button"
                                                    data-copy="#upiId">Copy</button>
                                            </div>
                                            <div class="form-text">Scan the QR or pay via this UPI ID in any UPI app.</div>
                                        </div>

                                        <div class="col-sm-6">
                                            <label class="form-label">Purpose</label>
                                            <select class="form-select">
                                                <option>Article Processing Fee</option>
                                                <option>Publication Charges</option>
                                                <option>Other</option>
                                            </select>
                                        </div>

                                        <div class="col-sm-6">
                                            <label class="form-label">Amount (₹)</label>
                                            <input type="number" class="form-control" placeholder="e.g., 1500">
                                        </div>

                                        <div class="col-12 d-flex gap-2">
                                            <button class="btn btn-dark" type="button" disabled>Pay Now (Demo)</button>
                                            <button class="btn btn-outline-dark" type="button"
                                                data-action="download-qr">Download QR</button>
                                        </div>

                                        <div class="col-12">
                                            <div class="alert alert-light border d-flex align-items-start" role="alert">
                                                <div><strong>Note:</strong> After payment, keep the reference number. You’ll
                                                    need it for verification.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- NEFT --}}
                        <div class="tab-pane fade" id="neft" role="tabpanel" aria-labelledby="neft-tab">
                            <div class="row g-4">
                                <div class="col-lg-7">
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 220px;">Account Name</th>
                                                    <td><span id="accName">ABC Publications</span></td>
                                                    <td class="text-end"><button class="btn btn-sm btn-outline-secondary"
                                                            data-copy="#accName">Copy</button></td>
                                                </tr>
                                                <tr>
                                                    <th>Account Number</th>
                                                    <td><span id="accNo">xxxxxxxxxxxx</span></td>
                                                    <td class="text-end"><button class="btn btn-sm btn-outline-secondary"
                                                            data-copy="#accNo">Copy</button></td>
                                                </tr>
                                                <tr>
                                                    <th>IFSC Code</th>
                                                    <td><span id="ifsc">PUNBxxxxxxx</span></td>
                                                    <td class="text-end"><button class="btn btn-sm btn-outline-secondary"
                                                            data-copy="#ifsc">Copy</button></td>
                                                </tr>
                                                <tr>
                                                    <th>Bank & Branch</th>
                                                    <td><span id="branch">Punjab National Bank, TMU, Moradabad</span>
                                                    </td>
                                                    <td class="text-end"><button class="btn btn-sm btn-outline-secondary"
                                                            data-copy="#branch">Copy</button></td>
                                                </tr>
                                                <tr>
                                                    <th>Account Type</th>
                                                    <td>Current</td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="form-text mt-2">Use NEFT/IMPS from your bank. Save the transaction
                                        reference (UTR) for verification.</div>
                                </div>

                                <div class="col-lg-5">
                                    <div class="p-3 border rounded-3">
                                        <h6 class="mb-3">Submit Transfer Details</h6>
                                        <div class="mb-3">
                                            <label class="form-label">Payer Name (as per bank)</label>
                                            <input type="text" class="form-control" placeholder="Your full name">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Amount (₹)</label>
                                            <input type="number" class="form-control" placeholder="e.g., 1500">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">UTR / Transaction Ref No.</label>
                                            <input type="text" class="form-control"
                                                placeholder="e.g., 1234567890ABCDE">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Upload Receipt (optional)</label>
                                            <input type="file" class="form-control" accept="image/*,application/pdf">
                                        </div>
                                        <button class="btn btn-dark w-100" type="button" disabled>Submit (Demo)</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> {{-- /tab-content --}}
                </div> {{-- /modal-body --}}

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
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

    <script>
        document.addEventListener('show.bs.modal', function(e) {
            const modal = e.target;
            if (modal.id !== 'payModal') return;

            const btn = e.relatedTarget; // the button that opened the modal
            const title = btn.getAttribute('data-title') || 'Payment';
            const payee = btn.getAttribute('data-payee') || '';
            const upi = btn.getAttribute('data-upi') || '';
            const mid = btn.getAttribute('data-mid');

            modal.querySelector('#payModalTitle').textContent = 'Payment for: ' + (title.length > 60 ? (title.slice(
                0, 57) + '...') : title);

            // Fill fields (adjust selectors to your markup)
            const payeeInput = modal.querySelector('#payeeName');
            const upiInput = modal.querySelector('#upiId');

            if (payeeInput) payeeInput.value = payee;
            if (upiInput) upiInput.value = upi;

            // If you kept copy/download handlers, they already work since they’re delegated.
        });
    </script>


    <script>
        // COPY helper (scoped to clicked modal)
        document.addEventListener('click', function(e) {
            const copyBtn = e.target.closest('[data-copy]');
            if (!copyBtn) return;

            const modal = copyBtn.closest('.modal');
            const selector = copyBtn.getAttribute('data-copy');
            const el = modal ? modal.querySelector(selector) : document.querySelector(selector);
            if (!el) return;

            const text = (el.value ?? el.textContent ?? '').trim();
            navigator.clipboard.writeText(text).then(() => {
                copyBtn.classList.remove('btn-outline-secondary');
                copyBtn.classList.add('btn-success');
                copyBtn.textContent = 'Copied';
                setTimeout(() => {
                    copyBtn.classList.add('btn-outline-secondary');
                    copyBtn.classList.remove('btn-success');
                    copyBtn.textContent = 'Copy';
                }, 1200);
            });
        });

        // DOWNLOAD QR (scoped to modal)
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('[data-action="download-qr"]');
            if (!btn) return;

            const modal = btn.closest('.modal');
            const svg = modal.querySelector('.qr-svg');
            if (!svg) return;

            const xml = new XMLSerializer().serializeToString(svg);
            const img = new Image();
            img.onload = function() {
                const canvas = document.createElement('canvas');
                const vb = svg.viewBox && svg.viewBox.baseVal;
                canvas.width = (vb && vb.width) || (svg.width.baseVal.value || 260);
                canvas.height = (vb && vb.height) || (svg.height.baseVal.value || 260);

                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0);

                const url = canvas.toDataURL('image/png');
                const a = document.createElement('a');
                a.href = url;
                a.download = 'payment-qr.png';
                document.body.appendChild(a);
                a.click();
                a.remove();
            };
            img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(xml);
        });
    </script>
    <script>
        (function() {
            const isTouch = window.matchMedia('(hover: none)').matches || 'ontouchstart' in window;

            // For desktop: open in new tab. For mobile: force download.
            document.querySelectorAll('.file-eye[href]').forEach(a => {
                if (!isTouch) {
                    a.setAttribute('target', '_blank');
                    a.setAttribute('rel', 'noopener');
                }
            });

            document.addEventListener('click', function(e) {
                const a = e.target.closest('.file-eye[href]');
                if (!a) return;

                const isTouchDevice = window.matchMedia('(hover: none)').matches || 'ontouchstart' in window;
                if (isTouchDevice) {
                    // Force a download on mobile
                    e.preventDefault();
                    const tmp = document.createElement('a');
                    tmp.href = a.href;
                    tmp.setAttribute('download', '');
                    document.body.appendChild(tmp);
                    tmp.click();
                    tmp.remove();
                }
            });
        })();
    </script>



@endsection
