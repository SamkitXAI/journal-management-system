@extends('layouts.author_dashboard')

@section('title', 'Parsvnath - Author Profile')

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

        body,
        html {
            padding-top: 30px;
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

        /* Mobile topbar: logo left, hamburger absolute right */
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
            font-size: .95rem
        }

        @media (max-width:575.98px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 1rem 1rem;
            }

            .page-header h1 {
                font-size: 1.25rem;
            }

            .page-header .subtext {
                font-size: .9rem;
            }
        }

        .profile-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .05);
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
            font-weight: 600
        }

        .unverified {
            color: #212529;
            background: var(--warning-color);
            border-radius: 999px;
            padding: .25rem .55rem;
            font-size: .75rem;
            font-weight: 600
        }

        .kv-row {
            padding: .85rem 0;
            border-bottom: 1px dashed var(--border-color);
        }

        .kv-row:last-child {
            border-bottom: none;
        }

        .kv-key {
            color: var(--subtle-text-color);
            font-weight: 600;
        }

        .kv-val {
            color: var(--text-color);
            word-break: break-word;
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
        {{-- Desktop sidebar (≥ lg) --}}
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
                <div class="avatar">
                    @if ($user->profile_path)
                        <img src="{{ asset('storage/' . $user->profile_path) }}" alt="Profile Picture"
                            class="rounded-circle" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        {{ strtoupper(Str::substr($user->name ?? 'U', 0, 1)) }}
                    @endif
                </div>

                <div>
                    <h1 class="mb-1 pb-2">{{$user->name}}</h1>
                    <div class="subtext">
                       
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
                    <h3 class="mb-0">Account Details</h3>
                    <a href="{{ route('author.profile.edit') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil-square me-1"></i> Edit Profile
                    </a>
                </div>

                <div class="container-fluid px-0">
                    <div class="row kv-row">
                        <div class="col-md-3 kv-key">Full Name</div>
                        <div class="col-md-9 kv-val">{{ $user->name }}</div>
                    </div>
                    <div class="row kv-row">
                        <div class="col-md-3 kv-key">Email</div>
                        <div class="col-md-9 kv-val">
                            {{ $user->email }}
                            @if (!empty($user->email_verified_at))
                                <span class="ms-2 text-success"><i class="bi bi-check-circle"></i> verified</span>
                            @else
                                <span class="ms-2 text-warning"><i class="bi bi-dot"></i> not verified</span>
                            @endif
                        </div>
                    </div>
                    {{-- <div class="row kv-row">
                        <div class="col-md-3 kv-key">Journal</div>
                        <div class="col-md-9 kv-val">{{ $journal->name }}</div>
                    </div> --}}
                    <div class="row kv-row">
                        <div class="col-md-3 kv-key">Affiliation (college/university)</div>
                        <div class="col-md-9 kv-val text-capitalize">{{ $user->college }}</div>
                    </div>

                    @if (!empty($user->contact_number))
                        <div class="row kv-row">
                            <div class="col-md-3 kv-key">Contact</div>
                            <div class="col-md-9 kv-val">
                                <a href="tel:{{ $user->contact_number }}" class="text-decoration-none">
                                    <i class="bi bi-telephone me-1"></i>{{ $user->contact_number }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if (!empty($user->address))
                        <div class="row kv-row">
                            <div class="col-md-3 kv-key">Address</div>
                            <div class="col-md-9 kv-val">{{ $user->address }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <script>
        // Close offcanvas when any link inside it is clicked (mobile)
        document.querySelectorAll('#mobileSidebar a').forEach(a => {
            a.addEventListener('click', () => {
                const oc = bootstrap.Offcanvas.getInstance(document.getElementById('mobileSidebar'));
                oc && oc.hide();
            });
        });
    </script>
@endsection
