{{-- Include Header from the 'publication' folder --}}
@extends('layouts.publication_home')

@section('content')
    <title>Contact Us - Parsvnath Publishing House</title>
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

        /* Contact Form Card */
        .contact-form-wrapper {
            background: white;
            border-radius: 1.5rem;
            padding: 3rem;
            box-shadow: 0 10px 30px rgba(0, 60, 72, 0.08);
            border: 1px solid rgba(0, 60, 72, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .contact-form-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), #005c6e);
        }

        .contact-form-wrapper:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 60, 72, 0.12);
        }

        .contact-form-wrapper h3 {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 2rem;
            font-size: 1.75rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control {
            border-radius: 0.75rem;
            padding: 0.875rem 1.25rem;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 60, 72, 0.15);
            outline: none;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary-color), #005c6e);
            color: white;
            font-weight: 600;
            padding: 0.875rem 2.5rem;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 60, 72, 0.25);
            background: linear-gradient(135deg, #002830, var(--primary-color));
        }

        .contact-section {
            background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
        }

        .alert-success {
            border-radius: 0.75rem;
            border: 1px solid rgba(0, 60, 72, 0.2);
            background-color: rgba(0, 60, 72, 0.05);
            color: var(--primary-color);
            padding: 1rem 1.5rem;
        }
    </style>

    <!-- Banner Section - Matching Home Page -->
    <section class="banner-section">
        <img src="https://images.unsplash.com/photo-1423666639041-f56000c27a9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80"
            alt="Contact Us Banner" class="banner-image">

        <div class="banner-overlay">
            <div class="container text-center text-white">
                <div class="mb-4">
                    <span class="badge bg-white bg-opacity-25 text-white px-4 py-2 rounded-pill fw-semibold">
                        <i class="fa-solid fa-envelope me-2"></i>
                        Get in Touch
                    </span>
                </div>

                <h1 class="display-2 fw-bold mb-4" style="line-height: 1.2; color: #fff;">
                    We're Here to Help
                </h1>

                <p class="fs-5 mb-4 mx-auto" style="opacity: 0.95; max-width: 700px;">
                    Have questions about submissions, peer review, or our publishing services? Our team is ready to assist
                    you.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section-padding contact-section">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-form-wrapper">
                        <h3>Send us a Message</h3>
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="firstName" class="form-label">First Name</label>
                                    <input name="first_name" type="text" class="form-control" id="firstName" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lastName" class="form-label">Last Name</label>
                                    <input name="last_name" type="text" class="form-control" id="lastName" required>
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label">Email</label>
                                    <input name="email" type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input name="subject" type="text" class="form-control" id="subject" required>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea name="message" class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-submit">Send Message</button>
                                </div>
                            </div>
                        </form>

                        @if (session('success'))
                            <div class="alert alert-success mt-3">{{ session('success') }}</div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Include Footer from the 'publication' folder --}}
@endsection