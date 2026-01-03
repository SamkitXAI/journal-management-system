@extends('layouts.dashboard')
@section('title', $pageTitle ?? 'Edit Article')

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
            content: '\\F284';
            /* Bootstrap Icon Chevron Left */
            font-family: 'bootstrap-icons';
        }

        .page-link[rel='next']::before {
            content: '\\F285';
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

        @media (max-width: 576px) {
            .pagination-wrapper {
                justify-content: center;
            }
        }

        .submission-form-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 2.5rem;
            max-width: 900px;
        }

        .submission-form-card h3 {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 2rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--subtle-text-color);
            margin-bottom: .5rem;
        }

        .form-control {
            border-radius: 8px;
            padding: .75rem 1rem;
            border: 1px solid var(--border-color);
            transition: .3s;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 .25rem rgba(0, 60, 72, .15);
        }

        /* File upload */
        .file-upload-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
            border: 2px dashed var(--border-color);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            transition: .3s;
        }

        .file-upload-wrapper:hover {
            border-color: var(--primary-color);
            background: var(--secondary-color);
        }

        .file-upload-wrapper input[type=file] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
            height: 100%;
            width: 100%;
        }

        .file-upload-icon {
            font-size: 3rem;
            color: var(--primary-color);
        }

        .file-upload-text {
            color: var(--subtle-text-color);
            font-weight: 500;
        }

        #fileName {
            margin-top: 1rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        #fileError {
            color: var(--danger-color);
            font-weight: 600;
            margin-top: 1rem;
        }

        .btn-submit-manuscript {
            background: var(--primary-color);
            color: #fff;
            font-weight: 600;
            padding: .85rem 2rem;
            border-radius: 8px;
            transition: .3s;
            border: none;
        }

        .btn-submit-manuscript:hover {
            background: #002a33;
            transform: translateY(-2px);
        }

        /* Mobile tweaks */
        @media (max-width:575.98px) {
            .submission-form-card {
                padding: 1.25rem;
                border-radius: 10px;
            }

            .file-upload-icon {
                font-size: 2.25rem;
            }

            .file-upload-wrapper {
                padding: 1.25rem;
            }

            .page-header h1 {
                font-size: 1.25rem;
            }

            .btn-submit-manuscript {
                padding: .7rem 1.25rem;
                border-radius: .6rem;
            }
        }

        /* Magnify effect when flagged */
        #previewFrame.magnify img:hover {
            transform: scale(1.45);
            transform-origin: center;
        }
    </style>
    <div class="dashboard-wrapper">
        <nav class="sidebar d-none d-lg-flex">
            @include('journals.editors.navbar')
        </nav>

        <main class="main-content">
            <div class="main-content-header">
                <h1 class="m-0">Edit Article</h1>
                <a class="btn btn-outline-secondary" href="{{ url()->previous() }}">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

            <div class="main-content-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                        <strong>Validation issues:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="submission-form-card mx-auto" style="max-width:900px">
                    <h3>Article Details</h3>

                    <form method="POST" enctype="multipart/form-data"
                        action="{{ route('editor.update.article', ['journalSlug' => $journal->slug, 'article' => $article->id]) }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label class="form-label">Select Issue</label>
                            <select name="issue_id" class="form-select" required>
                                @foreach ($issuesAll as $iss)
                                    <option value="{{ $iss->id }}" @selected(old('issue_id', $article->issue_id) == $iss->id)>
                                        Vol {{ $iss->volume }} Issue {{ $iss->issue_number }}
                                        ({{ optional($iss->published_at)->format('M Y') ?? 'Unpublished' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title"
                                value="{{ old('title', $article->title) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Article Type</label>
                            <select name="section_type_id" class="form-select" required>
                                @foreach ($sectionTypes as $t)
                                    <option value="{{ $t->id }}" @selected(old('section_type_id', $article->section_type_id) == $t->id)>
                                        {{ $t->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Authors</label>
                            <input type="text" class="form-control" name="authors"
                                value="{{ old('authors', $article->authors) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Replace PDF (optional)</label>
                                <input type="file" name="article" class="form-control" accept="application/pdf">
                                @if ($article->pdf_path)
                                    <div class="form-text">
                                        Current: <a href="{{ asset($article->pdf_path) }}" target="_blank">View PDF</a>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label d-flex align-items-center justify-content-between">
                                    <span>Cover Image</span>
                                    @if ($article->thumb_path)
                                        <span class="small text-muted">Current &rarr; New Preview</span>
                                    @endif
                                </label>

                                {{-- Remove checkbox --}}
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="1" id="removeCover"
                                        name="remove_cover">
                                    <label class="form-check-label" for="removeCover">
                                        Remove current cover image (submit without any image)
                                    </label>
                                </div>

                                {{-- Current + New Preview row --}}
                                <div class="d-flex gap-3 align-items-start">
                                    {{-- Current image box --}}
                                    <div id="currentCoverBox" class="border rounded p-2" style="width:186px;">
                                        <div class="small text-muted mb-1">Current</div>
                                        @if ($article->thumb_path)
                                            <img src="{{ asset($article->thumb_path) }}" alt="Current cover"
                                                class="img-fluid" style="width:186px;height:146px;object-fit:cover;">
                                        @else
                                            <div class="text-muted small">— none —</div>
                                        @endif
                                    </div>

                                    {{-- New file + preview box --}}
                                    <div class="flex-grow-1">
                                        <label class="form-label">New Cover (optional)</label>
                                        <input type="file" name="cover_image" id="coverImageInput" class="form-control"
                                            accept="image/*">

                                        <div id="newPreviewWrap" class="border rounded p-2 mt-2"
                                            style="width:186px; display:none;">
                                            <div class="small text-muted mb-1">New Preview</div>
                                            <img id="newCoverPreview" class="img-fluid"
                                                style="width:186px;height:146px;object-fit:cover;"
                                                alt="New cover preview">
                                        </div>

                                        <div class="form-text">
                                            JPG/PNG/WebP, ≤ 1MB. If you choose a new image, it replaces the current one.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="mb-4">
                            <label class="form-label">Published At (optional)</label>
                            <input type="date" name="published_at" class="form-control"
                                value="{{ old('published_at', optional($article->published_at)->format('Y-m-d')) }}">
                        </div>

                        <div class="mt-5 text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Save Changes
                            </button>
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const removeChk = document.getElementById('removeCover');
            const currentBox = document.getElementById('currentCoverBox');
            const inputNew = document.getElementById('coverImageInput');
            const wrapNew = document.getElementById('newPreviewWrap');
            const imgNew = document.getElementById('newCoverPreview');

            // Toggle current preview visibility when "Remove" checked
            if (removeChk) {
                removeChk.addEventListener('change', function() {
                    if (this.checked) {
                        currentBox && (currentBox.style.opacity = '0.4');
                    } else {
                        currentBox && (currentBox.style.opacity = '1');
                    }
                });
            }

            // Live preview for new image
            if (inputNew) {
                inputNew.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        if (!file.type.match(/^image\//)) return;

                        const url = URL.createObjectURL(file);
                        imgNew.src = url;
                        wrapNew.style.display = 'block';

                        // If user picks a new image, we ignore "remove only" visually,
                        // but the server will do the right thing (replace old).
                        if (removeChk && removeChk.checked) {
                            // keep it checked; replacement will also delete old file
                        }
                    } else {
                        // cleared input
                        wrapNew.style.display = 'none';
                        imgNew.src = '';
                    }
                });
            }
        });
    </script>

@endsection
