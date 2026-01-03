<footer>
    <div class="footer-main">
        <div class="container">
            <div class="row">
                <!-- Column 1: Never Miss an Issue -->
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <h5>Never Miss an Issue</h5>
                    <div class="d-flex">
                        <!--@if (isset($journal) && $journal->cover_image)
-->
                        <!--    <img src="{{ asset($journal->cover_image) }}" alt="Journal Cover" class="me-3" style="width: 100px; height: auto;">-->
                        <!--
@endif-->
                        <div>
                            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="mt-2">
                                @csrf
                                <input type="hidden" name="journal_slug" value="{{ $journal->slug ?? '' }}">
                                <div class="input-group mb-2">
                                    <input type="email" name="email" class="form-control"
                                        placeholder="Type your email" required>
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                </div>
                                <button type="submit" class="btn btn-get-alerts">Get New Issue Alerts</button>
                            </form>

                            @if ($errors->any())
                                <div class="alert alert-danger mt-2 mb-0">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $e)
                                            <li>{{ $e }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if (session('success'))
                                <div class="alert alert-success mt-2 mb-0">{{ session('success') }}</div>
                            @endif

                        </div>
                    </div>
                </div>
                <!-- Column 2: Browse Journal Content -->
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <h5>Browse Journal Content</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('journals.landing', ['journalSlug' => $journal->slug]) }}"><i
                                    class="bi bi-box-arrow-up-right me-2"></i>Journal Home</a></li>
                        <li><a href="{{ route('journals.info', ['journalSlug' => $journal->slug]) }}"><i
                                    class="bi bi-box-arrow-up-right me-2"></i>Journal Info</a></li>

                    </ul>
                </div>
                <!-- Column 3: Customer Service -->
                <div class="col-lg-4 col-md-12">
                    <h5>Customer Service</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('journals.register', ['journalSlug' => $journal->slug]) }}">Submit a
                                Manuscript</a></li>
                        <li><a href="mailto:publication@parsvnath.in"><i
                                    class="bi bi-box-arrow-up-right me-2"></i>publication@parsvnath.in</a></li>
                        <!--<li class="mt-2"><a href="{{ route('cur.issue.show', ['journalSlug' => $journal->slug]) }}">Current Issue</a></li>-->

                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-copyright">
        <div class="container text-center">
            <p class="mb-0 mt-2">Copyright &copy; 2025 - Parsvnath Publishing House.. All Rights Reserved.</p>
        </div>
    </div>
</footer>


<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
</script>
</body>

</html>
