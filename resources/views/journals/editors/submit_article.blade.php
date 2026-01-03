@extends('layouts.dashboard')

@section('title', 'Submit New Manuscript')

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
        {{-- Desktop sidebar (visible ≥ lg) --}}
        <nav class="sidebar">
            @include('journals.editors.navbar')
        </nav>


        <main class="main-content">
            <div class="page-header text-center mt-2 mb-2">
                <h1>Submit a New Article</h1>
            </div>
            {{-- Flash + validation messages --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4 m-4" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4 m-4" role="alert">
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


            <div class="submission-form-card mx-auto">
                <h3>Article Details</h3>

                <form action="{{ route('editor.store.article', ['journalSlug' => $journal->slug]) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label for="issue_id" class="form-label">Select Issue</label>
                        <select name="issue_id" id="issue_id" class="form-select" required>
                            <option value="">-- Select Issue --</option>
                            @foreach ($issues as $issue)
                                <option value="{{ $issue->id }}">
                                    Vol {{ $issue->volume }} Issue {{ $issue->issue_number }}
                                    ({{ optional($issue->published_at)->format('M Y') ?? 'Unpublished' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="articleTitle" class="form-label">Title of the Article</label>
                        <input type="text" class="form-control" id="articleTitle" name="title"
                            placeholder="Enter the full title of your article" required>
                    </div>

                    <div class="mb-4">
                        <label for="section_type_id" class="form-label">Article Type</label>
                        <select name="section_type_id" id="section_type_id" class="form-select" required>
                            <option value="">-- Select Type --</option>
                            @foreach ($sectionTypes as $t)
                                <option value="{{ $t->id }}" @selected(old('section_type_id') == $t->id)>
                                    {{ $t->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('section_type_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-4">
                        <label for="authorName" class="form-label">Name of Author(s)</label>
                        <input type="text" class="form-control" id="authorName" name="authors"
                            placeholder="e.g., Dr. John Doe, Dr. Jane Smith" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Upload Article</label>
                        <div class="file-upload-wrapper">
                            <i class="bi bi-cloud-arrow-up-fill file-upload-icon"></i>
                            <p class="file-upload-text mb-0">Click to browse or drag and drop your file here</p>
                            <p class="small text-muted">Only PDF files up to 2MB are allowed.</p>
                            <input type="file" name="article" id="articleFile" required accept=".pdf,application/pdf">
                            <div id="fileName"></div>
                            <div id="fileError"></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Cover Image (optional)</label>

                        <div class="file-upload-wrapper mb-3">
                            <i class="bi bi-image-fill file-upload-icon"></i>
                            <p class="file-upload-text mb-0">Click to browse or drag & drop (JPG/PNG/WebP, ≤1MB)</p>
                            <p class="small text-muted">Target size: 186×146 (auto crop/resize applied).</p>
                            <input type="file" name="cover_image" id="coverImage" accept="image/*">
                            <div id="imgFileName" class="mt-2 fw-semibold text-primary"></div>
                            <div id="imgFileError" class="text-danger fw-semibold mt-2"></div>
                        </div>

                        <!-- Preview -->
                        <div id="coverPreviewWrap" class="d-inline-block position-relative"
                            style="border:1px dashed var(--border-color); border-radius:10px; padding:6px; display:none;">
                            <div id="magnifyHint" class="small text-muted mb-1" style="display:none;">Hover to magnify</div>
                            <div id="previewFrame" class="overflow-hidden"
                                style="width:186px; height:146px; border-radius:8px; position:relative;">
                                <img id="coverPreview" alt="Cover preview"
                                    style="display:block; width:186px; height:146px; object-fit:cover; transition:transform .25s ease;" />
                            </div>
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
        document.getElementById('articleFile').addEventListener('change', function() {
            const fileInput = this;
            const fileNameDisplay = document.getElementById('fileName');
            const fileErrorDisplay = document.getElementById('fileError');

            fileNameDisplay.textContent = '';
            fileErrorDisplay.textContent = '';

            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                const maxSize = 2 * 1024 * 1024; // 2MB

                if (!file.type.includes('pdf')) {
                    fileErrorDisplay.textContent = 'Error: Please upload a PDF file.';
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
    <script>
        (function() {
            const TARGET_W = 186,
                TARGET_H = 146;
            const MAX_BYTES = 1 * 1024 * 1024; // 1MB

            const coverInput = document.getElementById('coverImage');
            const imgFileName = document.getElementById('imgFileName');
            const imgFileError = document.getElementById('imgFileError');
            const coverPreviewWrap = document.getElementById('coverPreviewWrap');
            const coverPreview = document.getElementById('coverPreview');
            const previewFrame = document.getElementById('previewFrame');
            const magnifyHint = document.getElementById('magnifyHint');

            const formEl = document.querySelector(
                'form[action*="{{ route('editor.store.article', ['journalSlug' => $journal->slug]) }}"]'
            ) || document.querySelector('form');


            function isImage(file) {
                return /^image\/(png|jpeg|jpg|webp)$/i.test(file.type);
            }

            function dataTransferWithFile(file) {
                const dt = new DataTransfer();
                dt.items.add(file);
                return dt.files;
            }

            function loadImage(file) {
                return new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onerror = reject;
                    reader.onload = () => {
                        const img = new Image();
                        img.onload = () => resolve(img);
                        img.onerror = reject;
                        img.src = reader.result;
                    };
                    reader.readAsDataURL(file);
                });
            }

            async function processImageToTarget(img) {
                // Step 1: scale image so height == TARGET_H, keep aspect
                const scale = TARGET_H / img.height;
                const scaledW = Math.round(img.width * scale);
                const scaledH = TARGET_H; // 146

                // Step 2: we’ll draw onto a 186×146 canvas
                const canvas = document.createElement('canvas');
                canvas.width = TARGET_W;
                canvas.height = TARGET_H;
                const ctx = canvas.getContext('2d');

                if (scaledW >= TARGET_W) {
                    // Wider than target: center-crop horizontally
                    const sx = Math.round((scaledW - TARGET_W) / 2);
                    // Draw scaled image to an intermediate canvas to crop cleanly
                    const mid = document.createElement('canvas');
                    mid.width = scaledW;
                    mid.height = scaledH;
                    const midCtx = mid.getContext('2d');
                    midCtx.imageSmoothingEnabled = true;
                    midCtx.imageSmoothingQuality = 'high';
                    midCtx.drawImage(img, 0, 0, scaledW, scaledH);

                    const src = midCtx.getImageData(sx, 0, TARGET_W, TARGET_H);
                    ctx.putImageData(src, 0, 0);
                } else {
                    // Narrower than target: center it (will be upscaled later for upload)
                    const dx = Math.round((TARGET_W - scaledW) / 2);
                    ctx.imageSmoothingEnabled = true;
                    ctx.imageSmoothingQuality = 'high';
                    ctx.drawImage(img, 0, 0, img.width, img.height, dx, 0, scaledW, scaledH);
                    // Add magnify hint on preview
                    previewFrame.classList.add('magnify');
                    magnifyHint.style.display = 'block';
                }

                // Try WebP first, fallback to JPEG
                let type = 'image/webp';
                if (!canvas.toDataURL(type).startsWith('data:image/webp')) {
                    type = 'image/jpeg';
                }

                // Quality loop to stay under 1MB
                let quality = 0.92,
                    blob = await new Promise(r => canvas.toBlob(r, type, quality));
                while (blob && blob.size > MAX_BYTES && quality > 0.4) {
                    quality -= 0.08;
                    blob = await new Promise(r => canvas.toBlob(r, type, quality));
                }
                return blob || new Blob(); // should never be null
            }

            coverInput.addEventListener('change', async function() {
                imgFileName.textContent = '';
                imgFileError.textContent = '';
                coverPreviewWrap.style.display = 'none';
                previewFrame.classList.remove('magnify');
                magnifyHint.style.display = 'none';

                if (!this.files || !this.files.length) return;
                const file = this.files[0];

                if (!isImage(file)) {
                    imgFileError.textContent = 'Please upload a JPG/PNG/WebP image.';
                    this.value = '';
                    return;
                }
                if (file.size > MAX_BYTES) {
                    imgFileError.textContent = 'Image must be ≤ 1MB.';
                    this.value = '';
                    return;
                }

                try {
                    const img = await loadImage(file);

                    // Show raw preview first (for UX)
                    coverPreview.src = URL.createObjectURL(file);
                    coverPreviewWrap.style.display = 'inline-block';

                    // Process to 186×146 & replace input file
                    const processedBlob = await processImageToTarget(img);
                    if (processedBlob.size > MAX_BYTES) {
                        imgFileError.textContent =
                            'Processed image still exceeds 1MB. Try a smaller image.';
                        this.value = '';
                        return;
                    }

                    const ext = processedBlob.type.endsWith('webp') ? 'webp' : 'jpg';
                    const finalFile = new File([processedBlob], `cover_${Date.now()}.${ext}`, {
                        type: processedBlob.type
                    });

                    this.files = dataTransferWithFile(finalFile);
                    imgFileName.textContent =
                        `Selected: ${finalFile.name} (${(finalFile.size/1024).toFixed(0)} KB)`;

                    // Update preview with processed version
                    coverPreview.src = URL.createObjectURL(finalFile);
                } catch (e) {
                    console.error(e);
                    imgFileError.textContent = 'Could not process image. Please try another file.';
                    this.value = '';
                }
            });

            // Ensure image is processed if someone submits too quickly
            formEl.addEventListener('submit', async function(evt) {
                // If there is an image and it wasn't processed yet (rare), do it now
                const file = coverInput.files && coverInput.files[0];
                if (file && !/^image\/(jpeg|jpg|webp|png)$/i.test(file.type)) {
                    // Likely the user replaced file input after processing; skip
                    return;
                }
                // No extra action needed: we already replaced the file on change
            });
        })();
    </script>

@endsection
