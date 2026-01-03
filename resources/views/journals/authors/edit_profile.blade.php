@extends('layouts.dashboard')

@section('title', 'Edit Profile')

@section('content')
    <style>
        :root {
            --primary-color: #003C48;
            --secondary-color: #F0F8FF;
            --text-color: #212529;
            --subtle-text-color: #6c757d;
            --border-color: #e9ecef;
            --body-bg: #f5f7fa;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --danger-color: #dc3545;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 100%;
        }

        .main-content {
            flex: 1;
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

        /* Mobile topbar */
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
            background: linear-gradient(135deg, var(--primary-color), #046276);
            color: #fff;
            border-radius: 16px;
            padding: 1.5rem 1.75rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0;
        }

        .page-header .subtext {
            opacity: .9;
            font-size: .95rem;
        }

        @media (max-width:575.98px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 1rem;
            }

            .page-header h1 {
                font-size: 1.25rem;
            }

            .page-header .subtext {
                font-size: .9rem;
            }
        }

        .avatar {
            width: 72px;
            height: 72px;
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
            overflow: hidden;
        }

        @media (max-width:575.98px) {
            .avatar {
                width: 56px;
                height: 56px;
                font-size: 1rem;
            }
        }

        .chip {
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 600;
            padding: .35rem .7rem;
        }

        .chip-author {
            background: rgba(23, 162, 184, .15);
            color: #0e6c79;
            border: 1px solid rgba(23, 162, 184, .35);
        }

        .chip-editor {
            background: rgba(255, 193, 7, .18);
            color: #7a5b00;
            border: 1px solid rgba(255, 193, 7, .4);
        }

        .chip-chief {
            background: rgba(40, 167, 69, .18);
            color: #1f6a37;
            border: 1px solid rgba(40, 167, 69, .35);
        }

        .verified {
            color: #fff;
            background: var(--success-color);
            border-radius: 999px;
            padding: .25rem .55rem;
            font-size: .75rem;
            font-weight: 600;
        }

        .unverified {
            color: #212529;
            background: var(--warning-color);
            border-radius: 999px;
            padding: .25rem .55rem;
            font-size: .75rem;
            font-weight: 600;
        }

        .profile-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .05);
        }

        /* Form */
        .form-label {
            font-weight: 600;
            color: var(--subtle-text-color);
        }

        .form-control {
            border-radius: 8px;
            padding: .75rem 1rem;
            border: 1px solid var(--border-color);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 .2rem rgba(0, 60, 72, .15);
        }

        .img-thumb {
            width: 72px;
            height: 72px;
            object-fit: cover;
        }

        @media (max-width:575.98px) {
            .btn {
                padding: .45rem .8rem;
                border-radius: .5rem;
            }
        }
    </style>

    {{-- MOBILE TOPBAR --}}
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
        {{-- Desktop sidebar --}}
        <aside class="author-sidebar d-none d-lg-flex flex-column">
            @include('journals.authors.navbar')
        </aside>

        {{-- Mobile offcanvas sidebar --}}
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
            {{-- Flash messages (dynamic) --}}
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>There were some problems with your input.</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="page-header">
                <div class="avatar">
                    @if ($user->profile_path)
                        <img src="{{ asset('storage/' . $user->profile_path) }}" alt="Profile Picture"
                            style="width:100%;height:100%;object-fit:cover;">
                    @else
                        {{ strtoupper(Str::substr($user->name ?? 'U', 0, 1)) }}
                    @endif
                </div>

                <div>
                    <h1 class="mb-1">Edit Profile</h1>
                    <div class="subtext">
                        {{ $journal->name ?? 'Journal' }} &middot;
                        @php
                            $role = strtolower($user->role ?? '');
                            $roleClass =
                                $role === 'chief-editor'
                                    ? 'chip-chief'
                                    : ($role === 'editor'
                                        ? 'chip-editor'
                                        : 'chip-author');
                        @endphp
                        <span
                            class="chip {{ $roleClass }}">{{ ucwords(str_replace('-', ' ', $user->role ?? 'author')) }}</span>
                        @if (!empty($user->email_verified_at))
                            <span class="ms-2 verified"><i class="bi bi-shield-check me-1"></i>Verified</span>
                        @else
                            <span class="ms-2 unverified"><i class="bi bi-exclamation-triangle me-1"></i>Unverified</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="profile-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="mb-0">Update Account Details</h3>
                    <a href="{{ route('author.user.profile', $journal->slug) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Back to Profile
                    </a>
                </div>

                <form id="editProfileForm" action="{{ route('author.profile.update', $journal->slug) }}" method="POST"
                    enctype="multipart/form-data" novalidate>
                    @csrf

                    <div class="row g-3">
                        {{-- Full Name --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email (read-only) --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label">Email (read-only)</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                        </div>

                        {{-- College --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label">College / Affiliation</label>
                            <input type="text" name="college" value="{{ old('college', $user->college) }}"
                                class="form-control @error('college') is-invalid @enderror">
                            @error('college')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Contact --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label">Contact Number (India)</label>
                            <input type="text" name="contact_number" inputmode="numeric" pattern="^[6-9]\d{9}$"
                                maxlength="10" placeholder="10-digit mobile starting with 6-9"
                                value="{{ old('contact_number', $user->contact_number) }}"
                                class="form-control @error('contact_number') is-invalid @enderror">
                            @error('contact_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">e.g., 9876543210</div>
                        </div>

                        {{-- Address --}}
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Profile Picture --}}
                        <div class="col-12">
                            <label class="form-label">Profile Picture</label>
                            <input type="file" id="profilePathInput" name="profile_path"
                                class="form-control @error('profile_path') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/jpg">
                            @error('profile_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($user->profile_path)
                                <div class="mt-2 d-flex align-items-center gap-2">
                                    <img src="{{ asset('storage/' . $user->profile_path) }}" alt="Current Picture"
                                        class="img-thumbnail img-thumb">
                                    <small class="text-muted">Current photo</small>
                                </div>
                            @endif

                            <div class="form-text">Recommended ≤ 200 KB (JPEG/PNG). Larger files will be compressed in the
                                browser.</div>
                            <div class="small text-muted" id="photoSizeNote"></div>

                            <div class="mt-2 d-flex align-items-center gap-2" id="newPhotoPreview" style="display:none;">
                                <img id="newPhotoImg" class="img-thumbnail img-thumb">
                                <small class="text-muted">New photo (not saved yet)</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2 me-1"></i> Save Changes
                        </button>
                        <a href="{{ route('author.user.profile', $journal->slug) }}"
                            class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        (function() {
            // Close offcanvas when a link is clicked (mobile)
            document.querySelectorAll('#mobileSidebar a').forEach(a => {
                a.addEventListener('click', () => {
                    const oc = bootstrap.Offcanvas.getInstance(document.getElementById(
                    'mobileSidebar'));
                    oc && oc.hide();
                });
            });

            const form = document.getElementById('editProfileForm');
            const phoneInput = form.querySelector('input[name="contact_number"]');
            const fileInput = document.getElementById('profilePathInput');
            const photoSizeNote = document.getElementById('photoSizeNote');
            const newPreview = document.getElementById('newPhotoPreview');
            const newPreviewImg = document.getElementById('newPhotoImg');

            function isValidIndianMobile(num) {
                return /^[6-9]\d{9}$/.test(num);
            }

            function toKB(bytes) {
                return Math.round(bytes / 1024);
            }

            // Canvas compression
            async function compressImageFile(file, {
                targetMaxKB = 200,
                hardMaxKB = 500,
                maxWidth = 900,
                maxHeight = 900,
                type = 'image/jpeg'
            } = {}) {
                const bmp = await createImageBitmap(file);
                const ratio = Math.min(1, maxWidth / bmp.width, maxHeight / bmp.height);
                const c = document.createElement('canvas');
                c.width = Math.max(1, Math.round(bmp.width * ratio));
                c.height = Math.max(1, Math.round(bmp.height * ratio));
                const ctx = c.getContext('2d');
                ctx.drawImage(bmp, 0, 0, c.width, c.height);
                const qualities = [0.8, 0.7, 0.6, 0.5, 0.4, 0.3];
                let fallback = null;
                for (let q of qualities) {
                    const blob = await new Promise(r => c.toBlob(r, type, q));
                    if (!blob) break;
                    const f = new File([blob], file.name.replace(/\.\w+$/, '.jpg'), {
                        type,
                        lastModified: Date.now()
                    });
                    if (toKB(f.size) <= targetMaxKB) return f;
                    if (toKB(f.size) <= hardMaxKB) fallback = f;
                }
                if (fallback) return fallback;
                const blob = await new Promise(r => c.toBlob(r, type, 0.3));
                return new File([blob], file.name.replace(/\.\w+$/, '.jpg'), {
                    type,
                    lastModified: Date.now()
                });
            }

            function updatePhotoNote(file) {
                photoSizeNote.textContent = file ? `Selected: ${toKB(file.size)} KB` : '';
            }

            // phone UX
            phoneInput.addEventListener('input', () => {
                phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 10);
                if (phoneInput.value.length === 10 && isValidIndianMobile(phoneInput.value)) {
                    phoneInput.classList.remove('is-invalid');
                    phoneInput.classList.add('is-valid');
                } else {
                    phoneInput.classList.remove('is-valid');
                    if (phoneInput.value.length > 0) phoneInput.classList.add('is-invalid');
                    else phoneInput.classList.remove('is-invalid');
                }
            });

            // file preview
            fileInput.addEventListener('change', () => {
                const f = fileInput.files && fileInput.files[0];
                updatePhotoNote(f);
                if (f) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        newPreviewImg.src = e.target.result;
                        newPreview.style.display = 'flex';
                    };
                    reader.readAsDataURL(f);
                } else {
                    newPreview.style.display = 'none';
                }
            });

            // compress before submit if needed
            form.addEventListener('submit', async (e) => {
                const phone = phoneInput.value.trim();
                if (phone && !isValidIndianMobile(phone)) {
                    e.preventDefault();
                    phoneInput.classList.add('is-invalid');
                    phoneInput.focus();
                    return;
                }
                const f = fileInput.files && fileInput.files[0];
                if (f && toKB(f.size) > 200) {
                    e.preventDefault();
                    try {
                        const compressed = await compressImageFile(f);
                        const dt = new DataTransfer();
                        dt.items.add(compressed);
                        fileInput.files = dt.files;
                        updatePhotoNote(compressed);
                        const r = new FileReader();
                        r.onload = ev => newPreviewImg.src = ev.target.result;
                        r.readAsDataURL(compressed);
                        form.submit();
                    } catch (err) {
                        console.error(err);
                        form.submit();
                    }
                }
            });
        })();
    </script>
@endsection
