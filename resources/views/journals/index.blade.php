@component('components.header')
@endcomponent

<style>
    :root {
        --primary-color: #003c48;
        --secondary-color: #F5F5FA;
        --dark-color: #1A1A1A;
    }

    .journals-hero {
        background: linear-gradient(135deg, var(--primary-color) 0%, #005c6e 100%);
        padding: 6rem 0 4rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .journals-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 40%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .journal-card {
        background: white;
        border-radius: 1.5rem;
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .journal-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 60, 72, 0.15);
        border-color: var(--primary-color);
    }

    .journal-cover {
        width: 100%;
        height: 350px;
        object-fit: cover;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    }

    .journal-content {
        padding: 2rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .journal-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }

    .journal-description {
        color: #6b7280;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        flex-grow: 1;
    }

    .journal-meta {
        display: flex;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
        font-size: 0.875rem;
    }

    .journal-meta-item {
        display: flex;
        flex-direction: column;
    }

    .journal-meta-label {
        color: #9ca3af;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }

    .journal-meta-value {
        color: var(--primary-color);
        font-weight: 600;
    }

    .btn-view-journal {
        background: var(--primary-color);
        color: white;
        padding: 0.875rem 2rem;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        border: none;
        width: 100%;
    }

    .btn-view-journal:hover {
        background: #002830;
        color: white;
        gap: 0.75rem;
    }

    .badge-category {
        display: inline-block;
        padding: 0.375rem 0.875rem;
        background: rgba(0, 60, 72, 0.1);
        color: var(--primary-color);
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    @media (max-width: 768px) {
        .journals-hero {
            padding: 4rem 0 3rem;
        }

        .journal-cover {
            height: 280px;
        }

        .journal-content {
            padding: 1.5rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="journals-hero">
    <div class="container">
        <div class="text-center">
            <span class="badge bg-white bg-opacity-25 text-white px-4 py-2 rounded-pill fw-semibold mb-4">
                <i class="bi bi-journal-text me-2"></i>
                Our Publications
            </span>
            <h1 class="display-3 fw-bold mb-3">Academic Journals</h1>
            <p class="lead mx-auto" style="max-width: 700px; opacity: 0.95;">
                Explore our collection of peer-reviewed, open-access journals committed to advancing scholarly research
                and global knowledge dissemination.
            </p>
        </div>
    </div>
</section>

<!-- Journals Grid -->
<section class="py-5" style="background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);">
    <div class="container py-4">
        @if ($journals->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-journal-x display-1 text-muted mb-3"></i>
                <h3 class="text-muted">No journals available at the moment</h3>
                <p class="text-muted">Please check back later for our upcoming publications.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($journals as $journal)
                    <div class="col-md-6 col-lg-4">
                        <div class="journal-card">
                            <!-- Journal Cover Image -->
                            @if ($journal->cover_image)
                                <img src="{{ asset('storage/' . $journal->cover_image) }}" alt="{{ $journal->name }}"
                                    class="journal-cover">
                            @else
                                <div class="journal-cover d-flex align-items-center justify-content-center">
                                    <i class="bi bi-journal-richtext" style="font-size: 4rem; color: #9ca3af;"></i>
                                </div>
                            @endif

                            <!-- Journal Content -->
                            <div class="journal-content">
                                @if ($journal->discipline && $journal->discipline->category)
                                    <span class="badge-category">
                                        {{ $journal->discipline->category->name }}
                                    </span>
                                @endif

                                <h3 class="journal-title">{{ $journal->name }}</h3>

                                @if ($journal->description)
                                    <p class="journal-description">
                                        {{ Str::limit($journal->description, 150) }}
                                    </p>
                                @endif

                                <!-- Journal Meta Information -->
                                <div class="journal-meta">
                                    @if ($journal->issn)
                                        <div class="journal-meta-item">
                                            <span class="journal-meta-label">ISSN</span>
                                            <span class="journal-meta-value">{{ $journal->issn }}</span>
                                        </div>
                                    @endif
                                    @if ($journal->e_issn)
                                        <div class="journal-meta-item">
                                            <span class="journal-meta-label">E-ISSN</span>
                                            <span class="journal-meta-value">{{ $journal->e_issn }}</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- View Journal Button -->
                                <a href="{{ route('journals.landing', ['journalSlug' => $journal->slug]) }}"
                                    class="btn-view-journal">
                                    View Journal
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5" style="background-color: var(--primary-color);">
    <div class="container text-center text-white py-4">
        <h2 class="display-5 fw-bold mb-3">Ready to Publish Your Research?</h2>
        <p class="lead mb-4" style="opacity: 0.9;">
            Join our community of researchers and share your work with the world.
        </p>
        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
            <a href="{{ route('register.form') }}"
                class="btn btn-light btn-lg rounded-pill px-5 py-3 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                Submit Your Paper
                <i class="bi bi-arrow-right"></i>
            </a>
            <a href="{{ route('about') }}"
                class="btn btn-outline-light btn-lg rounded-pill px-5 py-3 fw-bold d-inline-flex align-items-center justify-content-center gap-2"
                style="border: 2px solid white;">
                Learn More
                <i class="bi bi-info-circle"></i>
            </a>
        </div>
    </div>
</section>

@component('components.footer')
@endcomponent