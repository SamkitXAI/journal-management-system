    {{-- Header --}}
    @include('components.journal_header')

    {{-- Main Content --}}
    <main class="flex-fill">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="container">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $journal->name }}</li>
                        </ol>
                    </nav>
                    <div class="publication-brand 	d-none d-sm-block">Parsvnath Publishing House</div>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-3 text-center text-md-start">
                        <img src="{{ asset($journal->cover_image) }}" alt="Journal Cover" class="journal-cover">
                    </div>
                    <div class="main-content col-md-9 mt-4 mt-md-0">
                        <h1>{{ $journal->name }}</h1>
                        @if (!empty($journal->short_description))
                            <p class="subtitle">{{ $journal->short_description }}</p>
                        @endif
                        @if (!empty($journal->editor_in_chief))
                            <p class="bullets"><strong>Editor-in-chief:</strong> {{ $journal->editor_in_chief }}</p>
                        @endif
                        @if (!empty($journal->issn))
                            <p class="bullets"><strong>ISSN:</strong> {{ $journal->issn }}</p>
                        @endif
                        @if (!empty($journal->e_issn))
                            <p class="bullets"><strong>Online ISSN:</strong> {{ $journal->e_issn }}</p>
                        @endif
                        {{-- <p class="bullets"><strong>Publishing model:</strong> Hybrid</p> --}}
                        <a href="{{ route('login.form') }}"
                            class="btn btn-submit mt-3">Submit your manuscript <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Bottom Links -->
        {{-- <div class="hero-bottom-links">
        <div class="container">
            <a href="#">Explore open access funding</a>
            <a href="#">Select institution</a>
        </div>
    </div> --}}
    
        <nav class="journal-nav navbar navbar-expand-lg sticky-top bg-light">
            @if (View::exists('navbars.' . $journal->slug))
                @include('navbars.' . $journal->slug)
            @else
                @include('navbars.default')
            @endif
        </nav>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.journal_footer')
