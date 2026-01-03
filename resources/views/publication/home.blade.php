<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Academic Publishing House</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #003c48;
            /* Updated Theme Color */
            --secondary-color: #F5F5FA;
            --light-bg: #EBEBF5;
            --dark-color: #1A1A1A;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: #4b5563;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: var(--dark-color);
        }

        .bg-primary-custom {
            background-color: var(--primary-color) !important;
        }

        .text-primary-custom {
            color: var(--primary-color) !important;
        }

        .bg-secondary-custom {
            background-color: var(--secondary-color) !important;
        }

        .btn-primary-custom {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background-color: #002830;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .btn-outline-custom {
            background-color: white;
            color: var(--primary-color);
            border: 1px solid #e5e7eb;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background-color: #f9fafb;
            color: var(--primary-color);
        }

        /* Banner Section */
        .banner-section {
            position: relative;
            width: 100%;
            height: 700px;
            overflow: hidden;
        }

        .banner-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .banner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 60, 72, 0.85) 0%, rgba(0, 92, 110, 0.75) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .banner-section {
                height: 600px;
            }
        }

        @media (max-width: 576px) {
            .banner-section {
                height: 500px;
            }
        }

        /* Service Cards */
        .service-card {
            background: white;
            border: 1px solid #f3f4f6;
            border-radius: 2rem;
            padding: 2rem;
            transition: all 0.3s ease;
            height: 100%;
        }

        .service-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .read-more-btn {
            background-color: #f3f4f6;
            color: #374151;
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .service-card:hover .read-more-btn {
            background-color: var(--primary-color);
            color: white;
        }

        /* Enhanced Carousel */
        .testimonial-scroll-container {
            display: flex;
            gap: 1.5rem;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding-bottom: 2.5rem;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .testimonial-scroll-container::-webkit-scrollbar {
            display: none;
        }

        /* White Testimonial Cards */
        .testimonial-card-white {
            min-width: 340px;
            background: white;
            border: 1px solid rgba(0, 60, 72, 0.1);
            border-radius: 1.5rem;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
            position: relative;
        }

        .testimonial-card-white:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 60, 72, 0.15);
            border-color: rgba(0, 60, 72, 0.2);
        }

        /* Highlighted Testimonial Cards with Gradient */
        .testimonial-card-highlight {
            min-width: 340px;
            background: linear-gradient(135deg, var(--primary-color) 0%, #005c6e 100%);
            color: white;
            border-radius: 1.5rem;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 15px 40px rgba(0, 60, 72, 0.25);
            transform: scale(1.03);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .testimonial-card-highlight::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .testimonial-card-highlight:hover {
            transform: scale(1.05) translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 60, 72, 0.35);
        }

        .carousel-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: white;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4b5563;
            transition: all 0.2s;
        }

        .carousel-btn:hover {
            background: #f9fafb;
            color: var(--primary-color);
        }

        /* FAQ details */
        .faq-item {
            background: var(--secondary-color);
            border-radius: 1rem;
            margin-bottom: 1rem;
            overflow: hidden;
        }

        .faq-item[open] {
            background: var(--secondary-color);
        }

        .faq-item summary {
            padding: 1.5rem;
            cursor: pointer;
            list-style: none;
            /* Remove default arrow */
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-content {
            padding: 0 1.5rem 1.5rem 1.5rem;
            font-size: 0.9rem;
            color: #6b7280;
            line-height: 1.6;
        }

        /* Watermark */
        .text-outline {
            -webkit-text-stroke: 1px var(--primary-color);
            color: transparent;
        }

        /* Modern Process Cards */
        .modern-process-card {
            background: white;
            border-radius: 1.5rem;
            padding: 2.5rem 2rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0, 60, 72, 0.08);
            position: relative;
            overflow: hidden;
        }

        .modern-process-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), #005c6e);
            transform: scaleX(0);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .modern-process-card:hover::before {
            transform: scaleX(1);
        }

        .modern-process-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 60, 72, 0.12);
            border-color: rgba(0, 60, 72, 0.15);
        }

        .process-icon-wrapper {
            width: 70px;
            height: 70px;
            border-radius: 1.2rem;
            background: linear-gradient(135deg, rgba(0, 60, 72, 0.08), rgba(0, 92, 110, 0.12));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            transition: all 0.4s ease;
        }

        .modern-process-card:hover .process-icon-wrapper {
            background: linear-gradient(135deg, var(--primary-color), #005c6e);
            transform: scale(1.05);
        }

        .modern-process-card:hover .process-icon-wrapper i {
            color: white;
        }
    </style>
</head>

<body class="bg-white">

    @include('components.navbar')

    <!-- Banner Section -->
    <section class="banner-section">
        <!-- Background Image -->
        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80"
            alt="Publishing Banner" class="banner-image">

        <!-- Overlay Content -->
        <div class="banner-overlay">
            <div class="container text-center text-white">
                <div class="mb-4">
                    <span class="badge bg-white bg-opacity-25 text-white px-4 py-2 rounded-pill fw-semibold">
                        <i class="fa-solid fa-rocket me-2"></i>
                        Start Your Publishing Journey Today
                    </span>
                </div>

                <h1 class="display-2 fw-bold mb-4" style="line-height: 1.2;">
                    Ready to Share Your Research<br>with the World?
                </h1>

                <p class="fs-4 mb-5 mx-auto" style="opacity: 0.95; max-width: 700px;">
                    Join thousands of researchers who trust us with their scholarly work. Get published in indexed
                    journals with rapid peer review and global visibility.
                </p>

                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mb-5">
                    <a href="{{ route('register') }}"
                        class="btn btn-light btn-lg rounded-pill px-5 py-3 fw-bold shadow-lg text-primary-custom d-inline-flex align-items-center justify-content-center gap-2"
                        style="transition: all 0.3s ease;">
                        Submit Your Paper
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('about') }}"
                        class="btn btn-outline-light btn-lg rounded-pill px-5 py-3 fw-bold d-inline-flex align-items-center justify-content-center gap-2"
                        style="border: 2px solid white; transition: all 0.3s ease;">
                        Learn More
                        <i class="fa-solid fa-circle-info"></i>
                    </a>
                </div>

                <div class="d-flex flex-wrap gap-4 justify-content-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-check-circle fs-5"></i>
                        <span class="fw-medium">Peer Reviewed</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-check-circle fs-5"></i>
                        <span class="fw-medium">Indexed in Scopus/WoS</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-check-circle fs-5"></i>
                        <span class="fw-medium">Open Access</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5 px-3 px-md-5 bg-white">
        <div class="container-xl">
            <div class="row text-justify">
                <div class="col-md-12">
                    <h3 class="display-7 fw-medium lh-base text-justify">
                        Hi, Welcome to <span class="fw-bold text-primary-custom">Academic Publishing House</span>. We
                        are a premier
                        scholarly publisher with over <span class="fw-bold text-primary-custom">15 years of
                            experience</span> helping researchers and
                        institutions share their knowledge with the world. Certified by <span
                            class="text-primary-custom fw-semibold">COPE</span> and
                        fully committed to <span class="text-primary-custom fw-semibold">Open Access</span> principles,
                        we specialize in everything from
                        <span class="text-primary-custom">high-impact journals</span> and peer review management to
                        global indexing — always with a
                        focus on <span class="text-primary-custom fw-semibold">academic integrity</span> and rapid
                        dissemination.
                    </h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Manuscript Submission Process Section -->
    <section class="py-5 px-3 px-md-5" style="background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);">
        <div class="container-xl">
            <div class="text-center mb-5">
                <span class="d-inline-block px-4 py-2 rounded-pill mb-3"
                    style="background: rgba(0, 60, 72, 0.08); color: var(--primary-color); font-size: 0.875rem; font-weight: 700; letter-spacing: 0.5px;">
                    HOW IT WORKS
                </span>
                <h2 class="display-5 fw-bold mb-3" style="color: #1a1a1a;">Submission Process</h2>
                <p class="text-muted mx-auto" style="max-width: 650px; font-size: 1.05rem;">
                    A streamlined workflow designed to get your research published efficiently
                </p>
            </div>

            <div class="row g-4">
                <!-- Step 1 - Prepare -->
                <div class="col-md-6 col-lg-3">
                    <div class="modern-process-card text-center h-100">
                        <div class="process-icon-wrapper mx-auto">
                            <i class="fa-solid fa-file-pen" style="font-size: 1.8rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="font-size: 1.25rem; color: #1a1a1a;">Prepare</h4>
                        <p class="text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                            Format your manuscript according to our guidelines and ensure ethical standards are met
                        </p>
                    </div>
                </div>

                <!-- Step 2 - Submit -->
                <div class="col-md-6 col-lg-3">
                    <div class="modern-process-card text-center h-100">
                        <div class="process-icon-wrapper mx-auto">
                            <i class="fa-solid fa-upload" style="font-size: 1.8rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="font-size: 1.25rem; color: #1a1a1a;">Submit</h4>
                        <p class="text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                            Create an account and upload your files via our secure online submission system
                        </p>
                    </div>
                </div>

                <!-- Step 3 - Review -->
                <div class="col-md-6 col-lg-3">
                    <div class="modern-process-card text-center h-100">
                        <div class="process-icon-wrapper mx-auto">
                            <i class="fa-solid fa-users-viewfinder" style="font-size: 1.8rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="font-size: 1.25rem; color: #1a1a1a;">Review</h4>
                        <p class="text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                            Your work undergoes rigorous double-blind peer review by subject matter experts
                        </p>
                    </div>
                </div>

                <!-- Step 4 - Publish -->
                <div class="col-md-6 col-lg-3">
                    <div class="modern-process-card text-center h-100">
                        <div class="process-icon-wrapper mx-auto">
                            <i class="fa-solid fa-globe" style="font-size: 1.8rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="font-size: 1.25rem; color: #1a1a1a;">Publish</h4>
                        <p class="text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                            Once accepted, your article is copyedited, typeset, and published open access globally
                        </p>
                    </div>
                </div>
            </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5 px-3 px-md-5 bg-white">
        <div class="container-xl">
            <div class="text-center mb-5 position-relative">
                <span
                    class="d-none d-md-inline-block position-absolute start-0 top-0 border border-primary border-opacity-25 text-primary-custom px-3 py-1 rounded-pill small"
                    style="transform: rotate(-15deg);">Author Services</span>

                <h2 class="display-4 fw-semibold mb-3">Publishing Excellence</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">Empowering authors with comprehensive support
                    from manuscript preparation to global distribution.</p>

                <span
                    class="d-none d-md-inline-block position-absolute end-0 top-0 border border-primary border-opacity-25 text-primary-custom px-3 py-1 rounded-pill small"
                    style="transform: rotate(15deg);">Support</span>
            </div>

            <div class="row g-4">
                <!-- Service 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <h3 class="h4 fw-bold mb-3">Editorial Support</h3>
                        <p class="text-muted small mb-4">Expert copyediting and proofreading to ensure your research
                            meets international language standards.</p>
                        <div class="text-end mt-auto">
                            <a href="#" class="read-more-btn">
                                Learn More <i class="fa-solid fa-arrow-up-right-from-square small"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Service 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <h3 class="h4 fw-bold mb-3">Peer Review Management</h3>
                        <p class="text-muted small mb-4">Rigorous double-blind peer review process managed by leading
                            subject matter experts.</p>
                        <div class="text-end mt-auto">
                            <a href="#" class="read-more-btn">
                                Learn More <i class="fa-solid fa-arrow-up-right-from-square small"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Service 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <h3 class="h4 fw-bold mb-3">Global Indexing</h3>
                        <p class="text-muted small mb-4">We ensure your work is indexed in major databases like Scopus,
                            WoS, Google Scholar, and DOAJ.</p>
                        <div class="text-end mt-auto">
                            <a href="#" class="read-more-btn">
                                Learn More <i class="fa-solid fa-arrow-up-right-from-square small"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Service 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <h3 class="h4 fw-bold mb-3">Open Access</h3>
                        <p class="text-muted small mb-4">Maximize visibility with our Gold Open Access model, making
                            your research freely available to all.</p>
                        <div class="text-end mt-auto">
                            <a href="#" class="read-more-btn">
                                Learn More <i class="fa-solid fa-arrow-up-right-from-square small"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Service 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <h3 class="h4 fw-bold mb-3">Digitization & DOI</h3>
                        <p class="text-muted small mb-4">Assignment of Digital Object Identifiers (DOI) and XML
                            formatting for better crawlability.</p>
                        <div class="text-end mt-auto">
                            <a href="#" class="read-more-btn">
                                Learn More <i class="fa-solid fa-arrow-up-right-from-square small"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Service 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <h3 class="h4 fw-bold mb-3">Print & Distribution</h3>
                        <p class="text-muted small mb-4">High-quality print journals and academic books distributed to
                            libraries and institutions worldwide.</p>
                        <div class="text-end mt-auto">
                            <a href="#" class="read-more-btn">
                                Learn More <i class="fa-solid fa-arrow-up-right-from-square small"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-5 px-3 px-md-5 bg-white overflow-hidden">
        <div class="container-xl">
            <div class="row g-5">
                <!-- Left Header -->
                <div class="col-lg-4 position-relative">
                    <h2 class="display-4 fw-semibold mb-3">Academic Voices</h2>
                    <p class="text-muted mb-4">Hear from researchers, editors, and partners who trust us with their
                        scholarly output.</p>

                    <!-- Decorative Tags -->
                    <div class="position-absolute end-0 top-0 d-none d-lg-block opacity-75 pe-none">
                        <span class="bg-white border border-primary text-primary-custom px-3 py-1 rounded-pill small"
                            style="transform: rotate(-10deg); display: inline-block;">"Impactful"</span>
                    </div>
                </div>

                <!-- Right Slider -->
                <div class="col-lg-8">
                    <!-- Nav Buttons -->
                    <div class="d-flex justify-content-end gap-3 mb-4">
                        <button class="carousel-btn shadow-sm"
                            onclick="document.getElementById('testimonial-container').scrollBy({left: -350, behavior: 'smooth'})">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button class="carousel-btn shadow-sm"
                            onclick="document.getElementById('testimonial-container').scrollBy({left: 350, behavior: 'smooth'})">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>

                    <div id="testimonial-container" class="testimonial-scroll-container">

                        <!-- Card 1 -->
                        <div class="testimonial-card-white shadow-sm">
                            <div>
                                <i
                                    class="fa-solid fa-quote-left text-primary-custom opacity-25 display-4 mb-3 d-block"></i>
                                <p class="text-muted small mb-4">"The editorial support was exceptional. My manuscript
                                    quality improved significantly, leading to high citations."</p>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://i.pravatar.cc/100?img=12" class="rounded-circle object-fit-cover"
                                    style="width:40px;height:40px;">
                                <div>
                                    <h6 class="mb-0 small fw-bold text-dark">Dr. Alan Grant</h6>
                                    <p class="text-muted small mb-0" style="font-size: 0.75rem;">Paleontology Researcher
                                    </p>
                                </div>
                                <div class="ms-auto text-warning small">★★★★★</div>
                            </div>
                        </div>

                        <!-- Card 2 - Highlighted -->
                        <div class="testimonial-card-highlight">
                            <div>
                                <i class="fa-solid fa-quote-left text-white opacity-25 display-4 mb-3 d-block"></i>
                                <p class="text-white small mb-4" style="opacity: 0.9;">"Fastest turnaround time I have
                                    experienced. The open access visibility helps our lab reach a global audience
                                    effortlessly."</p>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://i.pravatar.cc/100?img=5"
                                    class="rounded-circle object-fit-cover border border-2 border-white"
                                    style="width:40px;height:40px;">
                                <div>
                                    <h6 class="mb-0 small fw-bold text-white">Prof. Sarah Connor</h6>
                                    <p class="text-white small mb-0" style="opacity: 0.8; font-size: 0.75rem;">
                                        Cybernetics Dept.</p>
                                </div>
                                <div class="ms-auto text-warning small">★★★★★</div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="testimonial-card-white shadow-sm">
                            <div>
                                <i
                                    class="fa-solid fa-quote-left text-primary-custom opacity-25 display-4 mb-3 d-block"></i>
                                <p class="text-muted small mb-4">"Their indexing capabilities are top-notch. My paper
                                    appeared in Scopus within a month of publication."</p>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://i.pravatar.cc/100?img=60" class="rounded-circle object-fit-cover"
                                    style="width:40px;height:40px;">
                                <div>
                                    <h6 class="mb-0 small fw-bold text-dark">Dr. Ian Malcolm</h6>
                                    <p class="text-muted small mb-0" style="font-size: 0.75rem;">Mathematician</p>
                                </div>
                                <div class="ms-auto text-warning small">★★★★★</div>
                            </div>
                        </div>

                        <!-- Card 4 - Highlighted -->
                        <div class="testimonial-card-highlight">
                            <div>
                                <i class="fa-solid fa-quote-left text-white opacity-25 display-4 mb-3 d-block"></i>
                                <p class="text-white small mb-4" style="opacity: 0.95;">"Professional handling of
                                    special issues. The guest
                                    editor dashboard made managing submissions a breeze."</p>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://i.pravatar.cc/100?img=32"
                                    class="rounded-circle object-fit-cover border border-2 border-white"
                                    style="width:40px;height:40px;">
                                <div>
                                    <h6 class="mb-0 small fw-bold text-white">Dr. Ellie Sattler</h6>
                                    <p class="text-white small mb-0" style="opacity: 0.85; font-size: 0.75rem;">
                                        Paleobotanist</p>
                                </div>
                                <div class="ms-auto text-warning small">★★★★★</div>
                            </div>
                        </div>

                        <!-- Card 5 -->
                        <div class="testimonial-card-white shadow-sm">
                            <div>
                                <i
                                    class="fa-solid fa-quote-left text-primary-custom opacity-25 display-4 mb-3 d-block"></i>
                                <p class="text-muted small mb-4">"Professional handling of special issues. The guest
                                    editor dashboard made managing submissions a breeze."</p>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://i.pravatar.cc/100?img=32" class="rounded-circle object-fit-cover"
                                    style="width:40px;height:40px;">
                                <div>
                                    <h6 class="mb-0 small fw-bold text-dark">Dr. Ellie Sattler</h6>
                                    <p class="text-muted small mb-0" style="font-size: 0.75rem;">Paleobotanist</p>
                                </div>
                                <div class="ms-auto text-warning small">★★★★★</div>
                            </div>
                        </div>

                        <!-- Card 5 -->
                        <div class="testimonial-card-white shadow-sm">
                            <div>
                                <i
                                    class="fa-solid fa-quote-left text-primary-custom opacity-25 display-4 mb-3 d-block"></i>
                                <p class="text-muted small mb-4">"Great DOI integration and metadata management. Exactly
                                    what modern digital libraries need."</p>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://i.pravatar.cc/100?img=11" class="rounded-circle object-fit-cover"
                                    style="width:40px;height:40px;">
                                <div>
                                    <h6 class="mb-0 small fw-bold text-dark">John Hammond</h6>
                                    <p class="text-muted small mb-0" style="font-size: 0.75rem;">BioGen Founder</p>
                                </div>
                                <div class="ms-auto text-warning small">★★★★★</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5 px-3 px-md-5 bg-white mb-5">
        <div class="container-xl">
            <h2 class="display-5 fw-semibold text-center mb-3">Frequently Asked Questions</h2>
            <p class="text-muted text-center mb-5 mx-auto" style="max-width: 600px;">Common queries for authors
                regarding submission, review, and publication.</p>

            <div class="d-flex flex-column gap-3">
                <!-- FAQ 1 (Open styling manually) -->
                <details class="faq-item" open>
                    <summary>
                        <span>How do I submit my manuscript?</span>
                        <i class="fa-solid fa-chevron-down opacity-50"></i>
                    </summary>
                    <div class="faq-content">
                        You can submit your manuscript via our secure online portal. Simply register as an author, click
                        "New Submission", and follow the step-by-step wizard.
                    </div>
                </details>

                <!-- FAQ 2 -->
                <details class="faq-item">
                    <summary>
                        <span>What is the review process duration?</span>
                        <i class="fa-solid fa-chevron-down opacity-50"></i>
                    </summary>
                    <div class="faq-content">
                        Our average first decision time is 2-4 weeks. The full review cycle typically completes within
                        6-8 weeks depending on the journal.
                    </div>
                </details>

                <!-- FAQ 3 -->
                <details class="faq-item">
                    <summary>
                        <span>Are your journals indexed in Scopus/WoS?</span>
                        <i class="fa-solid fa-chevron-down opacity-50"></i>
                    </summary>
                    <div class="faq-content">
                        Yes, the majority of our journals are indexed in Scopus, Web of Science, PubMed, and other major
                        databases. Check individual journal pages for specifics.
                    </div>
                </details>

                <!-- FAQ 4 -->
                <details class="faq-item">
                    <summary>
                        <span>What are the Article Processing Charges (APCs)?</span>
                        <i class="fa-solid fa-chevron-down opacity-50"></i>
                    </summary>
                    <div class="faq-content">
                        APCs vary by journal and country. We offer waivers for authors from low-income countries to
                        ensure equitable access.
                    </div>
                </details>

                <!-- FAQ 5 -->
                <details class="faq-item">
                    <summary>
                        <span>Do I retain the copyright of my work?</span>
                        <i class="fa-solid fa-chevron-down opacity-50"></i>
                    </summary>
                    <div class="faq-content">
                        Yes, under our Open Access CC-BY license, authors retain full copyright of their work while
                        granting us the right of first publication.
                    </div>
                </details>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="bg-white pt-5 pb-4 position-relative overflow-hidden mt-5 border-top">
        <!-- Background Watermark -->
        <div class="position-absolute bottom-0 start-0 w-100 d-flex justify-content-center pe-none"
            style="z-index: 0; opacity: 0.03;">
            <span class="fw-bold text-uppercase text-outline text-primary-custom"
                style="font-size: 12vw; line-height: 1; letter-spacing: 0.1em;">
                PUBLICATION
            </span>
        </div>

        <div class="container-xl position-relative" style="z-index: 10;">
            <div class="row g-5 mb-5">
                <!-- Brand Column -->
                <div class="col-lg-4 col-md-6">
                    <img src="{{ asset('assets/img/logos/PPHlogo.png') }}" alt="PPH Logo" class="h-auto mb-4"
                        style="max-height: 40px;">
                    <p class="text-muted small mb-4 pe-lg-5">
                        We are proud to offer a wide range of templates for websites, all designed to help you achieve
                        your goals.
                    </p>
                    <div class="position-relative" style="max-width: 300px;">
                        <input type="text" placeholder="Search ..."
                            class="form-control rounded-pill border-light-subtle bg-white ps-4 pe-5 py-2 small shadow-sm">
                        <button
                            class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-muted p-0 me-3">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </div>

                <!-- Column 2 -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-4 text-dark">Product</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small text-muted">
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Features</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Integrations</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Pricing</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Changelog</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Documentation</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Download</a></li>
                    </ul>
                </div>

                <!-- Column 3 -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-4 text-dark">Company</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small text-muted">
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">About Us</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Blog</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Careers</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Customers</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Brand Assets</a></li>
                    </ul>
                </div>

                <!-- Column 4 -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-4 text-dark">Resources</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small text-muted">
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Community</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Contact</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">System Status</a></li>
                        <li><a href="#" class="text-decoration-none text-muted hover-primary">Terms of Service</a></li>
                    </ul>
                </div>
            </div>

            <div
                class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-4 border-top border-light smaller text-muted">
                <p class="mb-2 mb-md-0 small">Copyright © 2025 Notario - Notary Public</p>
                <div class="d-flex gap-4 small">
                    <a href="#" class="text-decoration-none text-muted">Terms of Service</a>
                    <a href="#" class="text-decoration-none text-muted">API</a>
                    <a href="#" class="text-decoration-none text-muted">Data Processing Agreement</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Auto-scroll Testimonials Script -->
    <script>
        // Auto-scroll testimonial cards every 5 seconds
        const testimonialContainer = document.getElementById('testimonial-container');

        if (testimonialContainer) {
            let scrollInterval;

            // Function to scroll to next testimonial
            function autoScrollTestimonials() {
                const scrollAmount = 370; // Card width + gap
                const maxScroll = testimonialContainer.scrollWidth - testimonialContainer.clientWidth;

                // Check if we've reached the end
                if (testimonialContainer.scrollLeft >= maxScroll - 10) {
                    // Reset to beginning
                    testimonialContainer.scrollTo({
                        left: 0,
                        behavior: 'smooth'
                    });
                } else {
                    // Scroll to next card
                    testimonialContainer.scrollBy({
                        left: scrollAmount,
                        behavior: 'smooth'
                    });
                }
            }

            // Start auto-scrolling
            scrollInterval = setInterval(autoScrollTestimonials, 5000);

            // Pause auto-scroll when user interacts with the container
            testimonialContainer.addEventListener('mouseenter', () => {
                clearInterval(scrollInterval);
            });

            // Resume auto-scroll when user stops interacting
            testimonialContainer.addEventListener('mouseleave', () => {
                scrollInterval = setInterval(autoScrollTestimonials, 5000);
            });

            // Also pause when using manual scroll buttons
            const scrollButtons = document.querySelectorAll('.carousel-btn');
            scrollButtons.forEach(button => {
                button.addEventListener('click', () => {
                    clearInterval(scrollInterval);
                    // Resume after 10 seconds of inactivity
                    setTimeout(() => {
                        scrollInterval = setInterval(autoScrollTestimonials, 5000);
                    }, 10000);
                });
            });
        }
    </script>
</body>

</html>