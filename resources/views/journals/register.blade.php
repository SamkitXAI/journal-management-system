@extends('layouts.base_without_hero')

@section('title', 'Account Access')

@section('content')
    {{-- Styles and scripts are included directly for simplicity and to ensure they are loaded. --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body,
        html {
            background-color: #f4f7f6;
            font-family: 'Inter', sans-serif;
        }

        .form-container {
            width: 100%;
            max-width: 480px;
            margin: 3rem auto;
        }

        .form-card {
            background-color: #ffffff;
            border: none;
            box-shadow: 0 8px 40px rgba(49, 58, 71, 0.1);
            border-radius: 24px;
            overflow: hidden;
            padding: 2.5rem 3rem;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h2 {
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: #718096;
            font-size: 1rem;
        }

        .toggle-buttons {
            display: flex;
            background-color: #e9ecef;
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 2rem;
        }

        .toggle-buttons .btn {
            flex: 1;
            border: none;
            background-color: transparent;
            color: #4a5568;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .toggle-buttons .btn.active {
            background-color: #ffffff;
            color: #2d3748;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .input-group {
            margin-bottom: 1.25rem;
        }

        .input-group .form-control {
            height: 56px;
            border: 1px solid #e2e8f0;
            border-radius: 12px !important;
            padding-left: 3rem;
            transition: all 0.3s ease;
        }

        .input-group .form-control:focus {
            border-color: #4299e1;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);
        }

        .input-group-text {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 3rem;
            display: flex;
            justify-content: center;
            align-items: center;
            background: transparent;
            border: none;
            z-index: 4;
            color: #a0aec0;
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
            font-weight: 600;
            padding: 0.875rem;
            border-radius: 12px;
            width: 100%;
            letter-spacing: 0.5px;
        }

        .divider {
            text-align: center;
            margin: 2rem 0;
            color: #a0aec0;
            display: flex;
            align-items: center;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .divider:not(:empty)::before {
            margin-right: .5em;
        }

        .divider:not(:empty)::after {
            margin-left: .5em;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
        }

        .social-icons a {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 50px;
            height: 50px;
            border: 1px solid #e2e8f0;
            border-radius: 50%;
            color: #4a5568;
            font-size: 1.25rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background-color: #f7fafc;
            border-color: #cbd5e0;
            transform: translateY(-3px);
        }

        #signUpForm {
            display: none;
        }

        .is-valid {
            border-color: #198754;
        }

        .is-invalid {
            border-color: #dc3545;
        }
    </style>

    @auth('journal_user')
        <script>
            // Redirect immediately if journal_user is already logged in
            window.location.href = "{{ route('journal.dashboard', ['journalSlug' => $journal->slug]) }}";
        </script>
    @endauth

    <div class="form-container">
        <div class="form-card">
            <div class="form-header">
                <h2 id="formTitle">Welcome Back</h2>
                <p id="formSubtitle">Please enter your details to sign in.</p>
            </div>

            <div class="toggle-buttons">
                <button class="btn active" id="signInToggle">Sign In</button>
                <button class="btn" id="signUpToggle">Signup</button>
            </div>

            <!-- Login Form -->
            <form id="signInForm" method="POST"
                action="{{ route('journals.login.submit', ['journalSlug' => $journal->slug]) }}">
                @csrf
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email Address"
                        required>
                </div>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password"
                        required>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Continue</button>
            </form>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <!-- Registration Form -->
            <form id="signUpForm" method="POST"
                action="{{ route('journals.register.store', ['journalSlug' => $journal->slug]) }}">
                @csrf

                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Full Name"
                        required>
                </div>

                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email Address"
                        required>
                </div>

                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Create Password"
                        required>
                </div>

                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                    <input type="text" class="form-control" id="address" name="address" placeholder="Address">
                </div>

                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-building"></i></span>
                    <input type="text" class="form-control" id="college" name="college" placeholder="College">
                </div>

                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="tel" class="form-control" id="contact_number" name="contact_number"
                        placeholder="Contact Number">
                </div>

                <button type="submit" id="submitBtn" class="btn btn-primary mt-3" disabled>Create Account</button>
            </form>



            <div class="divider">Or Continue With</div>

            <div class="social-icons">
                <a href="mailto:amisubmission84@gmail.com?subject=Manuscript%20Submission&body=Name%3A%20%5BEnter%20your%20name%5D%0APhone%3A%20%5BEnter%20your%20Phone%5D%0ATitle%3A%20%5BEnter%20the%20title%20of%20your%20manuscript%5D%0ACollege%3A%20%5BEnter%20your%20affiliated%20college%2Finstitute%5D%0AAddress%3A%20%5BEnter%20your%20city%20%26%20country%5D%0A%0APlease%20attach%20a%20manuscript%20and%20other%20documents%20below."
                    title="Submit your manuscript via email">
                    <i class="bi bi-envelope-fill"></i>
                </a>
                

                {{-- <a href="https://wa.me/91XXXXXXXXXX" target="_blank" title="WhatsApp">
                    <i class="bi bi-whatsapp"></i>
                </a> --}}
            </div>
        </div>
    </div>

    {{-- Bootstrap & Custom JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const signInToggle = document.getElementById('signInToggle');
            const signUpToggle = document.getElementById('signUpToggle');
            const signInForm = document.getElementById('signInForm');
            const signUpForm = document.getElementById('signUpForm');
            const formTitle = document.getElementById('formTitle');
            const formSubtitle = document.getElementById('formSubtitle');

            signInToggle.addEventListener('click', function() {
                if (!this.classList.contains('active')) {
                    this.classList.add('active');
                    signUpToggle.classList.remove('active');

                    signUpForm.style.display = 'none';
                    signInForm.style.display = 'block';

                    formTitle.textContent = 'Welcome Back';
                    formSubtitle.textContent = 'Please enter your details to sign in.';
                }
            });

            signUpToggle.addEventListener('click', function() {
                if (!this.classList.contains('active')) {
                    this.classList.add('active');
                    signInToggle.classList.remove('active');

                    signInForm.style.display = 'none';
                    signUpForm.style.display = 'block';

                    formTitle.textContent = 'Create an Account';
                    formSubtitle.textContent = 'Fill out the form to get started.';
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('signUpForm');
            const submitBtn = document.getElementById('submitBtn');
            const inputs = form.querySelectorAll('input[required], input[type="email"], input[type="password"]');
            let validityMap = {};

            function validateInput(input) {
                const value = input.value.trim();
                const id = input.id;
                const name = input.name;
                let isValid = false;

                // Field-specific validations
                switch (name) {
                    case 'name':
                        isValid = value.length >= 3;
                        break;
                    case 'email':
                        isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
                        break;
                    case 'password':
                        isValid = value.length >= 6;
                        break;
                    case 'contact_number':
                        isValid = /^[0-9]{10}$/.test(value);
                        break;
                    default:
                        isValid = value.length > 0;
                }

                // Update classes and validity map
                if (isValid) {
                    input.classList.add('is-valid');
                    input.classList.remove('is-invalid');
                } else {
                    input.classList.add('is-invalid');
                    input.classList.remove('is-valid');
                }
                validityMap[id] = isValid;

                // Enable submit only when all fields are valid
                const allValid = Object.values(validityMap).every(v => v);
                submitBtn.disabled = !allValid;
            }

            // Initialize map and bind validation listener
            inputs.forEach(input => {
                validityMap[input.id] = false;
                input.addEventListener('input', () => validateInput(input));
            });
        });
    </script>


@endsection
