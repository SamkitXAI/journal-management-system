<!-- Footer -->
<footer class="footer mt-auto">
    <div class="footer-main">
        <div class="container">
            <div class="row g-4">
                <!-- Logo & About Section -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-brand mb-3">
                        <img src="{{ asset('assets/img/logos/PPHlogo.png') }}" alt="Parsvnath Publishing House Logo"
                            class="footer-logo">
                    </div>
                    <h5 class="footer-title">Parsvnath Publishing House</h5>
                    <p class="footer-text">Committed to the dissemination of high-quality academic and scientific
                        research to a global audience.</p>
                    <div class="social-icons mt-4">
                        <a href="#" class="social-icon" aria-label="Twitter/X">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="#" class="social-icon" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 col-6 mb-4">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="#">Journals</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>

                <!-- For Authors -->
                <div class="col-lg-3 col-md-6 col-6 mb-4">
                    <h5 class="footer-title">For Authors</h5>
                    <ul class="footer-links">
                        <li><a href="#">Submission Guidelines</a></li>
                        <li><a href="#">Open Access Policy</a></li>
                        <li><a href="#">Author Dashboard</a></li>
                        <li><a href="#">Publication Ethics</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Get In Touch</h5>
                    <ul class="footer-contact">
                        <li>
                            <i class="bi bi-envelope"></i>
                            <span>info@parsvnath.com</span>
                        </li>
                        <li>
                            <i class="bi bi-telephone"></i>
                            <span>+91 XXX XXX XXXX</span>
                        </li>
                        <li>
                            <i class="bi bi-geo-alt"></i>
                            <span>New Delhi, India</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; 2025 Parsvnath Publishing House. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <ul class="footer-bottom-links">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Sitemap</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Modern Footer Styles */
    .footer {
        background: linear-gradient(135deg, #003c48 0%, #005c6e 100%);
        color: #ffffff;
        margin-top: 0 !important;
    }

    .footer-main {
        padding: 80px 0 40px;
    }

    .footer-brand {
        margin-bottom: 1.5rem;
    }

    .footer-logo {
        height: 60px;
        width: auto;
        filter: brightness(0) invert(1);
    }

    .footer-title {
        color: #ffffff;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.75rem;
    }

    .footer-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 40px;
        height: 3px;
        background: linear-gradient(90deg, #FFB703, #FB8500);
        border-radius: 2px;
    }

    .footer-text {
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.7;
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 0.75rem;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .footer-links a:hover {
        color: #FFB703;
        transform: translateX(5px);
    }

    .footer-contact {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-contact li {
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 1rem;
        display: flex;
        align-items: start;
        font-size: 0.95rem;
    }

    .footer-contact li i {
        color: #FFB703;
        font-size: 1.1rem;
        margin-right: 0.75rem;
        margin-top: 0.2rem;
        flex-shrink: 0;
    }

    .social-icons {
        display: flex;
        gap: 0.75rem;
    }

    .social-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .social-icon:hover {
        background: #FFB703;
        color: #003c48;
        transform: translateY(-3px);
        border-color: #FFB703;
    }

    .footer-bottom {
        background: rgba(0, 0, 0, 0.2);
        padding: 1.5rem 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-bottom p {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
    }

    .footer-bottom-links {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        gap: 1.5rem;
        justify-content: center;
    }

    .footer-bottom-links li {
        display: inline;
    }

    .footer-bottom-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        font-size: 0.85rem;
        transition: color 0.3s ease;
    }

    .footer-bottom-links a:hover {
        color: #FFB703;
    }

    @media (max-width: 991px) {
        .footer-main {
            padding: 60px 0 30px;
        }

        .footer-logo {
            height: 50px;
        }
    }

    @media (max-width: 768px) {
        .footer-bottom-links {
            justify-content: center;
            margin-top: 1rem;
        }
    }
</style>

<!-- JQuery (required for Owl Carousel) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('assets/js/custom.js')}}"></script>

</body>

</html>