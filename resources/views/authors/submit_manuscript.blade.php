@extends('layouts.author_dashboard')

@section('title', 'Parsvnath - Submit New Manuscript')

@section('content')
    <style>
        :root {
            --primary-color: #003C48;
            --secondary-color: #F0F8FF;
            --text-color: #333;
            --subtle-text-color: #555;
            --border-color: #e0e0e0;
            --danger-color: #dc3545;
            --body-bg: #f4f7f6;
        }
        body, html { padding-top: 30px; }
        .dashboard-wrapper { display: flex; }
        .main-content { flex-grow: 1; background: var(--body-bg); padding: 2rem; width: 100%; }
        .author-sidebar { width: 280px; background: var(--primary-color); color: #fff; min-height: 100vh; }
        @media (max-width:991.98px){ .main-content { padding: 1rem; } }

        .mobile-topbar { position: relative; z-index:1031; background:#fff; border-bottom:1px solid var(--border-color); padding:.5rem .75rem; }
        .mobile-topbar .brand { display:flex; align-items:center; gap:.5rem; }
        .mobile-topbar .brand img { height:28px; display:block; }
        .mobile-topbar .hamburger { position:absolute; top:6px; right:12px; }
        @media (min-width:992px){ .mobile-topbar { display:none!important; } }

        .page-header { padding-bottom:1.5rem; margin-bottom:2rem; border-bottom:1px solid var(--border-color); }
        .page-header h1 { font-weight:700; color:var(--text-color); }

        .submission-form-card { background:#fff; border:1px solid var(--border-color); border-radius:12px; padding:2.5rem; max-width:900px; }
        .submission-form-card h3 { font-weight:600; color:var(--primary-color); margin-bottom:2rem; }

        .form-label { font-weight:600; color:var(--subtle-text-color); margin-bottom:.5rem; }
        .form-control, .form-select { border-radius:8px; padding:.75rem 1rem; border:1px solid var(--border-color); transition:.3s; }
        .form-control:focus, .form-select:focus { border-color:var(--primary-color); box-shadow:0 0 0 .25rem rgba(0,60,72,.15); }

        .file-upload-wrapper { position:relative; overflow:hidden; display:inline-block; width:100%; border:2px dashed var(--border-color);
            border-radius:12px; padding:2rem; text-align:center; transition:.3s; }
        .file-upload-wrapper:hover { border-color:var(--primary-color); background:var(--secondary-color); }
        .file-upload-wrapper input[type=file]{ font-size:100px; position:absolute; left:0; top:0; opacity:0; cursor:pointer; height:100%; width:100%; }
        .file-upload-icon{ font-size:3rem; color:var(--primary-color); }
        .file-upload-text{ color:var(--subtle-text-color); font-weight:500; }
        #fileName{ margin-top:1rem; font-weight:600; color:var(--primary-color); }
        #fileError{ color:var(--danger-color); font-weight:600; margin-top:1rem; }

        .btn-submit-manuscript{ background:var(--primary-color); color:#fff; font-weight:600; padding:.85rem 2rem; border-radius:8px; transition:.3s; border:none; }
        .btn-submit-manuscript:hover{ background:#002a33; transform:translateY(-2px); }

        @media (max-width:575.98px){
            .submission-form-card { padding:1.25rem; border-radius:10px; }
            .file-upload-icon{ font-size:2.25rem; }
            .file-upload-wrapper{ padding:1.25rem; }
            .page-header h1{ font-size:1.25rem; }
            .btn-submit-manuscript{ padding:.7rem 1.25rem; border-radius:.6rem; }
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
            @include('authors.navbar')
        </aside>

        {{-- Mobile offcanvas sidebar (< lg) --}}
        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar"
            aria-labelledby="mobileSidebarLabel" style="width:280px;">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="mobileSidebarLabel">Menu</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-0">
                @include('authors.navbar')
            </div>
        </div>

        <main class="main-content">
            <div class="page-header">
                <h1>Submit a New Manuscript</h1>
            </div>

            <div class="submission-form-card mx-auto">
                <h3>Article Details</h3>

                {{-- Server-side validation errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('author.store.manuscript') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Journal dropdown (required) --}}
                    <div class="mb-4">
                        <label for="journalSelect" class="form-label">Select Journal</label>
                        <select class="form-select" id="journalSelect" name="journal_id" required>
                            <option value="" disabled {{ old('journal_id', $selectedJournal->id ?? '') ? '' : 'selected' }}>
                                -- Choose Journal --
                            </option>
                            @foreach ($journals as $j)
                                <option value="{{ $j->id }}"
                                    {{ (string)old('journal_id', $selectedJournal->id ?? '') === (string)$j->id ? 'selected' : '' }}>
                                    {{ $j->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="articleTitle" class="form-label">Title of the Article</label>
                        <input type="text" class="form-control" id="articleTitle" name="title"
                               value="{{ old('title') }}" placeholder="Enter the full title of your article" required>
                    </div>

                    <div class="mb-4">
                        <label for="authorName" class="form-label">Name of Author(s)</label>
                        <input type="text" class="form-control" id="authorName" name="authors"
                               value="{{ old('authors') }}" placeholder="e.g., Dr. John Doe, Dr. Jane Smith">
                    </div>

                    <div class="mb-4">
                        <label for="abstract" class="form-label">Abstract <small class="text-muted">(optional)</small></label>
                        <textarea class="form-control" id="abstract" name="abstract" rows="5"
                                  placeholder="Paste your abstract (max 5000 characters)">{{ old('abstract') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Upload Manuscript</label>
                        <div class="file-upload-wrapper">
                            <i class="bi bi-cloud-arrow-up-fill file-upload-icon"></i>
                            <p class="file-upload-text mb-0">Click to browse or drag and drop your file here</p>
                            <p class="small text-muted">PDF Upto 2MB.</p>
                            <input type="file" name="manuscript" id="manuscriptFile" required
                                   accept=".pdf,application/pdf,">
                            <div id="fileName"></div>
                            <div id="fileError"></div>
                        </div>
                    </div>

                    <div class="mt-5 text-end">
                        <button type="submit" class="btn btn-submit-manuscript" id="submitBtn">
                            <i class="bi bi-send-fill me-2"></i>Submit Article
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // File validations aligned with controller: pdf/doc/docx ≤ 10MB
        document.getElementById('manuscriptFile').addEventListener('change', function() {
            const fileInput = this;
            const fileNameDisplay = document.getElementById('fileName');
            const fileErrorDisplay = document.getElementById('fileError');

            fileNameDisplay.textContent = '';
            fileErrorDisplay.textContent = '';

            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                const maxSize = 2 * 1024 * 1024; // 2MB
                const okTypes = [
                    'application/pdf'
                ];
                const okExt = ['pdf'];
                const ext = (file.name.split('.').pop() || '').toLowerCase();

                if (!(okTypes.includes(file.type) || okExt.includes(ext))) {
                    fileErrorDisplay.textContent = 'Error: Please upload a PDF.';
                    fileInput.value = '';
                    return;
                }
                if (file.size > maxSize) {
                    fileErrorDisplay.textContent = 'Error: File size cannot exceed 2MB.';
                    fileInput.value = '';
                    return;
                }
                fileNameDisplay.textContent = `Selected: ${file.name}`;
            }
        });

        // Close offcanvas when a link inside it is clicked (mobile)
        document.querySelectorAll('#mobileSidebar a').forEach(a => {
            a.addEventListener('click', () => {
                const oc = bootstrap.Offcanvas.getInstance(document.getElementById('mobileSidebar'));
                oc && oc.hide();
            });
        });
    </script>
@endsection
