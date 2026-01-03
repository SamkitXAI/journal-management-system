{{-- Include Header from the 'publication' folder --}}
@extends('layouts.publication_home')

@section('content')
    <title>About Us - Parsvnath Publishing House</title>
    <style>
        :root {
            --primary-color: #003c48;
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

        /* Banner Section - Matching Home Page */
        .banner-section {
            position: relative;
            width: 100%;
            height: 500px;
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
                height: 400px;
            }
        }

        /* Modern Section Styling */
        .section-padding {
            padding: 80px 0;
        }

        .section-title {
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 1rem;
            font-size: 2.5rem;
        }

        .section-subtitle {
            color: #6b7280;
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }

        /* Story Section - Modern Card */
        .story-section {
            background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
        }

        .story-card {
            background: white;
            border-radius: 1.5rem;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0, 60, 72, 0.08);
            border: 1px solid rgba(0, 60, 72, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .story-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), #005c6e);
        }

        .story-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 60, 72, 0.12);
        }

        .story-card h2 {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-size: 2rem;
        }

        .story-card p {
            color: #4b5563;
            line-height: 1.8;
            margin-bottom: 1.2rem;
            font-size: 1rem;
        }

        .story-icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 1.2rem;
            background: linear-gradient(135deg, var(--primary-color), #005c6e);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .story-icon-wrapper i {
            font-size: 2.5rem;
            color: white;
        }

        /* Mission & Vision Section */
        .mission-vision-section {
            background: white;
        }

        .mission-vision-card {
            background: linear-gradient(135deg, rgba(0, 60, 72, 0.03), rgba(0, 92, 110, 0.05));
            border-radius: 1.5rem;
            padding: 3rem;
            border: 1px solid rgba(0, 60, 72, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
        }

        .mission-vision-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 60, 72, 0.1);
            border-color: rgba(0, 60, 72, 0.2);
        }

        .mission-vision-card .card-icon {
            width: 70px;
            height: 70px;
            border-radius: 1.2rem;
            background: linear-gradient(135deg, var(--primary-color), #005c6e);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .mission-vision-card .card-icon i {
            font-size: 2rem;
            color: white;
        }

        .mission-vision-card h2 {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-size: 1.75rem;
        }

        .mission-vision-card p {
            color: #4b5563;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .mission-vision-card .feature-list {
            list-style: none;
            padding-left: 0;
            margin-top: 1.5rem;
            margin-bottom: 0;
        }

        .mission-vision-card .feature-list li {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            font-weight: 500;
            color: #4b5563;
            padding: 0.5rem 0;
        }

        .mission-vision-card .feature-list li:last-child {
            margin-bottom: 0;
        }

        .mission-vision-card .feature-list li::before {
            content: '✓';
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, var(--primary-color), #005c6e);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-weight: bold;
            flex-shrink: 0;
        }

        /* Core Values Section - Modern Service Cards */
        .values-section {
            background: white;
        }

        .value-card {
            background: white;
            border: 1px solid #f3f4f6;
            border-radius: 1.5rem;
            padding: 2.5rem 2rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .value-card::before {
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

        .value-card:hover::before {
            transform: scaleX(1);
        }

        .value-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 60, 72, 0.12);
            border-color: rgba(0, 60, 72, 0.15);
        }

        .value-icon-wrapper {
            width: 70px;
            height: 70px;
            border-radius: 1.2rem;
            background: linear-gradient(135deg, rgba(0, 60, 72, 0.08), rgba(0, 92, 110, 0.12));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            transition: all 0.4s ease;
        }

        .value-card:hover .value-icon-wrapper {
            background: linear-gradient(135deg, var(--primary-color), #005c6e);
            transform: scale(1.05);
        }

        .value-icon-wrapper i {
            font-size: 2rem;
            color: var(--primary-color);
            transition: all 0.4s ease;
        }

        .value-card:hover .value-icon-wrapper i {
            color: white;
        }

        .value-card h4 {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 1rem;
            font-size: 1.25rem;
        }

        .value-card p {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 0;
            font-size: 0.95rem;
        }

        /* Why Choose Us Section */
        .why-choose-section {
            background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
        }

        .why-choose-section h2 {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .why-choose-section p {
            color: #4b5563;
            line-height: 1.8;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 1rem;
            transition: all 0.3s ease;
            border: 1px solid #f3f4f6;
        }

        .feature-item:hover {
            box-shadow: 0 10px 25px rgba(0, 60, 72, 0.08);
            transform: translateX(5px);
        }

        .feature-icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 1rem;
            background: linear-gradient(135deg, rgba(0, 60, 72, 0.08), rgba(0, 92, 110, 0.12));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.5rem;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .feature-item:hover .feature-icon-wrapper {
            background: linear-gradient(135deg, var(--primary-color), #005c6e);
            transform: scale(1.05);
        }

        .feature-icon-wrapper i {
            font-size: 1.5rem;
            color: var(--primary-color);
            transition: all 0.3s ease;
        }

        .feature-item:hover .feature-icon-wrapper i {
            color: white;
        }

        .feature-item h5 {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        .feature-item p {
            color: #6b7280;
            margin-bottom: 0;
            font-size: 0.9rem;
        }

        .why-choose-image {
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 60, 72, 0.1);
            transition: all 0.3s ease;
        }

        .why-choose-image:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 60, 72, 0.15);
        }
    </style>

    <!-- Banner Section - Matching Home Page -->
    <section class="banner-section">
        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80"
            alt="About Us Banner" class="banner-image">

        <div class="banner-overlay">
            <div class="container text-center text-white">
                <div class="mb-4">
                    <span class="badge bg-white bg-opacity-25 text-white px-4 py-2 rounded-pill fw-semibold">
                        <i class="fa-solid fa-building-columns me-2"></i>
                        About Our Publishing House
                    </span>
                </div>

                <h1 class="display-2 fw-bold mb-4" style="line-height: 1.2; color: #fff;">
                    Pioneering the Future of<br>Scholarly Communication
                </h1>

                <p class="fs-5 mb-4 mx-auto" style="opacity: 0.95; max-width: 700px;">
                    Committed to academic integrity, innovation, and making research accessible to the world.
                </p>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="section-padding story-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Story</h2>
                <p class="section-subtitle mx-auto" style="max-width: 650px;">
                    A journey of academic excellence and innovation.
                </p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="story-card">
                        <h2>From Humble Beginnings to Global Impact</h2>
                        <p>Founded on the principles of academic integrity and innovation, Parsvnath Publishing House (PPH)
                            was established to serve the global research community. We recognized the need for a publisher
                            that
                            not only upholds rigorous standards but also embraces technology to make scholarly works more
                            accessible and impactful.</p>
                        <p>From our humble beginnings, we have grown into a respected international publisher, known for our
                            author-centric approach and commitment to quality. We are proud to have published thousands of
                            articles and books that contribute to the advancement of knowledge across various disciplines.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="section-padding mission-vision-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Mission & Vision</h2>
                <p class="section-subtitle mx-auto" style="max-width: 650px;">
                    Our commitment to advancing scholarly communication worldwide.
                </p>
            </div>

            <div class="row g-4">
                <!-- Mission Card -->
                <div class="col-lg-6">
                    <div class="mission-vision-card">
                        <div class="card-icon">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h2>Our Mission</h2>
                        <p>To facilitate the global dissemination of high-quality research and knowledge by providing a
                            supportive and efficient publishing platform for authors, and ensuring wide accessibility for
                            readers and institutions.</p>
                        <ul class="feature-list">
                            <li>Ensuring rigorous and constructive peer-review</li>
                            <li>Championing open access to maximize research impact</li>
                            <li>Providing dedicated, author-centric support services</li>
                            <li>Upholding the highest standards of publication ethics</li>
                        </ul>
                    </div>
                </div>

                <!-- Vision Card -->
                <div class="col-lg-6">
                    <div class="mission-vision-card">
                        <div class="card-icon">
                            <i class="bi bi-lightbulb-fill"></i>
                        </div>
                        <h2>Our Vision</h2>
                        <p>To be a leading force in open access and scholarly publishing, fostering a collaborative
                            environment
                            where research can thrive, inspire innovation, and contribute to solving the world's most
                            pressing
                            challenges.</p>
                        <ul class="feature-list">
                            <li>Becoming a leader in innovative digital publishing</li>
                            <li>Fostering a diverse and inclusive global research community</li>
                            <li>Advancing academic discourse through quality publications</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Core Values Section -->
    <section class="section-padding values-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Core Values</h2>
                <p class="section-subtitle mx-auto" style="max-width: 650px;">
                    The principles that guide our work and define our character.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon-wrapper">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>Integrity</h4>
                        <p>We uphold the highest standards of academic honesty and ethical publishing practices in all our
                            endeavors.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon-wrapper">
                            <i class="bi bi-lightbulb-fill"></i>
                        </div>
                        <h4>Innovation</h4>
                        <p>We embrace new technologies and forward-thinking approaches to enhance the publishing experience
                            and impact of research.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="value-card">
                        <div class="value-icon-wrapper">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h4>Collaboration</h4>
                        <p>We believe in building strong, supportive partnerships with authors, editors, and the wider
                            academic community.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="section-padding why-choose-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2>Why Choose PPH?</h2>
                    <p class="mb-4">We provide a comprehensive and supportive publishing experience designed to maximize the
                        reach and
                        impact of your work.</p>

                    <div class="feature-item">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-rocket-takeoff-fill"></i>
                        </div>
                        <div>
                            <h5>Rapid & Rigorous Peer Review</h5>
                            <p>Our efficient processes ensure timely feedback without compromising on quality.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-globe2"></i>
                        </div>
                        <div>
                            <h5>Global Distribution Network</h5>
                            <p>We ensure your research is indexed and accessible to a worldwide audience.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-person-check-fill"></i>
                        </div>
                        <div>
                            <h5>Dedicated Author Support</h5>
                            <p>Our team is committed to guiding you at every step of your publishing journey.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <img src="assets/img/why-us.jpg" class="img-fluid why-choose-image" alt="Why Choose PPH">
                </div>
            </div>
        </div>
    </section>

    {{-- Include Footer from the 'publication' folder --}}
@endsection