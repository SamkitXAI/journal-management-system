<!-- Navbar Styles -->
<style>
    :root {
        --primary-color: #003c48;
        --secondary-color: #F5F5FA;
        --dark-color: #1A1A1A;
    }

    .bg-primary-custom {
        background-color: var(--primary-color) !important;
    }

    .text-primary-custom {
        color: var(--primary-color) !important;
    }

    /* Navbar & Offcanvas */
    .navbar-custom {
        background-color: var(--primary-color);
        border-radius: 2rem;
        width: 100%;
        border: 1px solid #03695e;
        padding: 1rem 1.5rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .navbar-wrapper {
        position: sticky;
        top: 0;
        z-index: 1050;
        padding: 1rem 0;
    }

    .navbar-custom .nav-link {
        color: white !important;
        font-weight: 500;
        font-size: 0.95rem;
        padding: 0.5rem 1rem !important;
    }

    .navbar-custom .nav-link:hover {
        color: #d1d5db !important;
    }

    /* Mobile Menu / Offcanvas Styles */
    .offcanvas-custom {
        background-color: var(--primary-color) !important;
        color: white;
    }

    .offcanvas-custom .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
        opacity: 0.8;
    }

    .offcanvas-custom .nav-link {
        color: white !important;
        font-size: 1.1rem;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .offcanvas-custom .btn-contact {
        background-color: white;
        color: var(--primary-color);
        font-weight: 700;
        border-radius: 50px;
        padding: 10px 24px;
        width: 100%;
        margin-top: 20px;
        display: inline-block;
        text-align: center;
        text-decoration: none;
    }
</style>

<!-- Navbar Container -->
<div class="container-fluid px-3 px-md-5 navbar-wrapper">
    <nav class="navbar navbar-expand-lg navbar-custom px-4">
        <div class="container-fluid p-0">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logos/PPHlogo_dark.png') }}" alt="Logo"
                    style="height: 40px; width: auto;">
            </a>

            <!-- Custom Toggler for Offcanvas -->
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                <i class="fa-solid fa-bars fs-3"></i>
            </button>

            <!-- Desktop Menu -->
            <div class="collapse navbar-collapse justify-content-center d-none d-lg-flex" id="navbarNav">
                <ul class="navbar-nav gap-4">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('journals.index') }}">Journals</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>

            <!-- Right Actions (Desktop) -->
            <div class="d-none d-lg-flex align-items-center gap-3">
                <a href="{{ route('login.form') }}"
                    class="text-white text-decoration-none fw-medium small me-2">Login</a>
                <a href="{{ route('register.form') }}"
                    class="btn bg-white text-primary-custom rounded-pill fw-bold small px-4 shadow-sm">
                    Submit Paper
                </a>
            </div>
        </div>
    </nav>
</div>

<!-- Offcanvas Mobile Menu -->
<div class="offcanvas offcanvas-start offcanvas-custom w-75" tabindex="-1" id="offcanvasNavbar"
    aria-labelledby="offcanvasNavbarLabel">
    <div class="offcanvas-header justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('assets/img/logos/PPHlogo.png') }}" alt="Logo" style="height: 35px; width: auto;">
        </div>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <ul class="navbar-nav flex-grow-1 pe-3 mt-4">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('about') }}">About Us</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('journals.index') }}">Journals</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('login.form') }}">Login / Register</a>
            </li>
        </ul>

        <div class="mt-auto mb-4">
            <a href="{{ route('contact') }}" class="btn-contact shadow-sm">
                Contact Us
            </a>
        </div>
    </div>
</div>