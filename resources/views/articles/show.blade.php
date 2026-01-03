@extends('layouts.base_without_hero')

@section('title', $article->title)

@section('content')
    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Responsive image, adjusted to page with a max height */
        .featured-image {
            width: 100%;
            height: auto;
            /* Auto height for responsiveness */
            max-height: 450px;
            /* Prevents image from being excessively tall */
            object-fit: cover;
            border-radius: 0.75rem;
        }

        /* Styling for the TOC inside the offcanvas */
        #toc-nav-offcanvas .nav-link {
            color: #6c757d;
            border-left: 3px solid transparent;
            font-size: 1rem;
        }

        #toc-nav-offcanvas .nav-link:hover {
            background-color: #e9ecef;
        }

        #toc-nav-offcanvas .nav-link.level-3 {
            padding-left: 2.5rem;
            /* Indent subheadings */
        }

        /* Fix for sidebar overlapping sticky nav */
        .sidebar-sticky-item {
            z-index: 1021;
            /* This needs to be higher than Bootstrap's sticky-top z-index (1020) */
        }

        /* --- Action Sidebar UI Enhancements --- */
        .action-sidebar .nav-link {
            color: #495057;
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem !important;
            transition: all 0.2s ease-in-out;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        .action-sidebar .nav-link:hover,
        .action-sidebar .nav-item.dropdown.show .nav-link {
            /* Style when dropdown is open */
            background-color: #0d6efd;
            color: #fff !important;
            /* Overrides .text-muted */
            border-color: #0d6efd;
            transform: scale(1.05);
            /* Slightly enlarge on hover */
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }

        .action-sidebar .nav-link i {
            font-size: 1.75rem;
            margin-bottom: 0.1rem;
        }

        .action-sidebar .nav-link small {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* --- End Action Sidebar --- */

        /* --- Mobile Top Bar --- */
        .mobile-action-bar {
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            padding: 0.5rem;
        }

        .mobile-action-bar .btn {
            color: #495057;
            font-size: 1.5rem;
            /* Larger icons for easier tapping */
        }
    </style>

    <style>
        .epub-section p {
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .epub-section h1,
        .epub-section h2 {
            font-weight: bold;
        }

        /* Updated image styling */
        .epub-section img {
            max-width: 30%;
            /* Increased from 10% for better visibility */
            height: auto;
            margin: 1rem auto;
            /* Center the image horizontally */
            display: block;
            /* Ensure margin auto works correctly */
        }

        .figure-block img {
            display: block;
            margin: 0 auto;
            max-width: 100%;
        }

        .figure-block .caption {
            text-align: center;
            font-style: italic;
            margin-top: 0.5rem;
        }

        @media only screen and (max-width: 600px) {
            .epub-section img {
                max-width: 80%;
            }
        }
    </style>


    {{-- Page padding adjusted to 1rem (p-3) --}}
    <div class="container-fluid p-3">

        {{-- =================================================================== --}}
        {{-- START: MOBILE-ONLY ACTION BUTTONS --}}
        {{-- This block is hidden on large screens (d-lg-none) and visible on smaller screens. --}}
        <div class="d-lg-none mb-4 mobile-action-bar">
            <div class="d-flex justify-content-around align-items-center">
                {{-- Outline Button --}}
                <button type="button" class="btn btn-light" data-bs-toggle="offcanvas" data-bs-target="#outlineOffcanvas"
                    aria-controls="outlineOffcanvas">
                    <i class="bi bi-card-text"></i>
                </button>

                {{-- Images Dropdown --}}
                <div class="dropdown">
                    <button class="btn btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-images"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                data-bs-target="#slideshowModal">Slideshow</a></li>
                        <li><a class="dropdown-item" href="#">Gallery</a></li>
                        <li><a class="dropdown-item" href="#">Export PowerPoint</a></li>
                    </ul>
                </div>

                {{-- Download Dropdown --}}
                <div class="dropdown">
                    <button class="btn btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-download"></i>
                    </button>
                    <ul class="dropdown-menu">
                        @if (!empty($article->epub_path) && file_exists(public_path($article->epub_path)))
                            <li>
                                <a class="dropdown-item" href="{{ asset($article->epub_path) }}" download>Download as
                                    EPUB</a>
                            </li>
                        @endif
                        @if (!empty($article->odf_path) && file_exists(public_path($article->odf_path)))
                            <li>
                                <a class="dropdown-item" href="{{ asset($article->odf_path) }}" download>Download as ODF</a>
                            </li>
                        @endif
                        @if (!empty($article->pdf_path) && file_exists(public_path($article->pdf_path)))
                            <li>
                                <a class="dropdown-item" href="{{ asset($article->pdf_path) }}" download>Download as PDF</a>
                            </li>
                        @endif
                    </ul>
                </div>

                {{-- Cite Button --}}
                <a href="#" class="btn btn-light">
                    <i class="bi bi-quote"></i>
                </a>

                {{-- Share Dropdown --}}
                <div class="dropdown">
                    <button class="btn btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-share-fill"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" id="share-email-mobile" href="#"><i
                                    class="bi bi-envelope-fill me-2"></i>Email</a></li>
                        <li><a class="dropdown-item" id="share-linkedin-mobile" href="#" target="_blank"><i
                                    class="bi bi-linkedin me-2"></i>LinkedIn</a></li>
                        <li><a class="dropdown-item" id="share-twitter-mobile" href="#" target="_blank"><i
                                    class="bi bi-twitter-x me-2"></i>Twitter / X</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><button class="dropdown-item" id="copy-url-btn-mobile"><i class="bi bi-link-45deg me-2"></i>Copy
                                URL</button></li>
                    </ul>
                </div>
            </div>
        </div>
        {{-- END: MOBILE-ONLY ACTION BUTTONS --}}
        {{-- =================================================================== --}}


        <div class="row gx-4 gx-lg-5 justify-content-center">

            {{-- Left Sidebar with action tabs --}}
            <aside class="col-auto d-none d-lg-block action-sidebar">
                <div class="position-sticky sidebar-sticky-item" style="top: 4.5rem;">
                    <ul class="nav flex-column">

                        @if (!empty($article->content_path))
                            {{-- Outline tab opens an Offcanvas menu on click --}}
                            <li class="nav-item mb-2">
                                <a class="nav-link text-muted d-flex flex-column align-items-center text-center"
                                    href="#" data-bs-toggle="offcanvas" data-bs-target="#outlineOffcanvas"
                                    aria-controls="outlineOffcanvas">
                                    <i class="bi bi-card-text"></i><small>Outline</small>
                                </a>
                            </li>
                            {{-- Other action tabs with dropdowns --}}
                            <li class="nav-item dropdown mb-2">

                                <a class="nav-link text-muted d-flex flex-column align-items-center text-center"
                                    href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-images"></i><small>Images</small>
                                </a>
                                <ul class="dropdown-menu shadow-lg border-0">
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                            data-bs-target="#slideshowModal">Slideshow</a></li>
                                    <li><a class="dropdown-item" href="#">Gallery</a></li>
                                    <li><a class="dropdown-item" href="#">Export PowerPoint</a></li>
                                </ul>
                            </li>
                        @endif

                        <li class="nav-item dropdown mb-2">
                            <a class="nav-link text-muted d-flex flex-column align-items-center text-center" href="#"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-download"></i><small>Download</small>
                            </a>
                            <ul class="dropdown-menu shadow-lg border-0">

                                {{-- EPUB Download --}}
                                @if (!empty($article->epub_path) && file_exists(public_path($article->epub_path)))
                                    <li>
                                        <a class="dropdown-item" href="{{ asset($article->epub_path) }}" download>
                                            <i class="bi bi-book me-2"></i>Download as EPUB
                                        </a>
                                    </li>
                                @endif

                                {{-- ODF Download --}}
                                @if (!empty($article->odf_path) && file_exists(public_path($article->odf_path)))
                                    <li>
                                        <a class="dropdown-item" href="{{ asset($article->odf_path) }}" download>
                                            <i class="bi bi-file-earmark-text me-2"></i>Download as ODF
                                        </a>
                                    </li>
                                @endif

                                {{-- Optional PDF Download (if you want) --}}

                                @if (!empty($article->pdf_path) && file_exists(public_path($article->pdf_path)))
                                    <li>
                                        <a class="dropdown-item" href="{{ asset($article->pdf_path) }}" download>
                                            <i class="bi bi-file-earmark-pdf me-2"></i>Download as PDF
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                        <li class="nav-item mb-2"><a
                                class="nav-link text-muted d-flex flex-column align-items-center text-center"
                                href="#"><i class="bi bi-quote"></i><small>Cite</small></a></li>
                        <li class="nav-item dropdown mb-2">
                            <a class="nav-link text-muted d-flex flex-column align-items-center text-center"
                                href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-share-fill"></i><small>Share</small>
                            </a>
                            <ul class="dropdown-menu shadow-lg border-0">
                                <li><a class="dropdown-item" id="share-email" href="#"><i
                                            class="bi bi-envelope-fill me-2"></i>Email</a></li>
                                <li><a class="dropdown-item" id="share-linkedin" href="#" target="_blank"><i
                                            class="bi bi-linkedin me-2"></i>LinkedIn</a></li>
                                <li><a class="dropdown-item" id="share-twitter" href="#" target="_blank"><i
                                            class="bi bi-twitter-x me-2"></i>Twitter / X</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><button class="dropdown-item" id="copy-url-btn"><i
                                            class="bi bi-link-45deg me-2"></i>Copy URL</button></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </aside>

            {{-- Main Article Content --}}
            <main class="col-12 col-lg-8">
                @if (!empty($article->content_path))
                    <div id="article-content"></div>
                @else
                    {{-- Show PDF in iframe --}}
                    @if (!empty($article->pdf_path))
                        <h1>{{$article->title}}</h1>
                        <iframe src="{{ asset($article->pdf_path) }}" width="100%" height="600px"
                            style="border: none;">
                        </iframe>
                    @else
                        <p class="text-danger">No content available for this article.</p>
                    @endif
                @endif
            </main>

            {{-- Right Sidebar for Related Articles (now visible on mobile at the bottom) --}}
            <aside class="col-12 col-lg-2 mt-4 mt-lg-0">
                <div class="position-sticky sidebar-sticky-item" style="top: 4.5rem;">
                    <div class="card bg-light border-0 rounded-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3 text-body-secondary">Related Articles</h5>
                            <div class="list-group list-group-flush">
                                <a href="#" class="list-group-item list-group-item-action bg-light">Is this Acute
                                    Manifestation of Adrenal Crisis?</a>
                                <a href="#" class="list-group-item list-group-item-action bg-light">Outcome in Oral
                                    Cancer Adjuvant Study</a>
                                <a href="#" class="list-group-item list-group-item-action bg-light">Fine-needle
                                    Aspiration Typing Study</a>
                                <a href="#" class="list-group-item list-group-item-action bg-light">Modified
                                    Cytology Assessment</a>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

        </div>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="outlineOffcanvas" aria-labelledby="outlineOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="outlineOffcanvasLabel">Outline</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <nav id="toc-nav-offcanvas" class="nav nav-pills flex-column"></nav>
        </div>
    </div>

    <div class="modal fade" id="slideshowModal" tabindex="-1" aria-labelledby="slideshowModalLabel"
        aria-hidden="true">
        {{-- Modal content is unchanged --}}
    </div>

    @php
        $opfPath = $article->content_path;
        $baseAssetPath = dirname($opfPath); // removes content.opf
    @endphp



    {{-- <script src="https://unpkg.com/epubjs/dist/epub.min.js"></script> --}}
    <script src="{{ asset('assets/js/epub.min.js') }}"></script>
    <script>
        // Add event listeners for mobile share buttons
        document.getElementById('share-email-mobile').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('share-email').click();
        });
        document.getElementById('share-linkedin-mobile').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('share-linkedin').click();
        });
        document.getElementById('share-twitter-mobile').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('share-twitter').click();
        });
        document.getElementById('copy-url-btn-mobile').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('copy-url-btn').click();
        });


        const container = document.getElementById("article-content");
        if (container) {
            const opfUrl = "{{ asset($opfPath) }}";
            const baseAssetPath = "{{ asset($baseAssetPath) }}";

            const book = ePub(opfUrl);

            book.ready.then(() => {
                const spine = book.spine.spineItems;
                const toc = document.getElementById('toc-nav-offcanvas');

                const renderSection = async (spineItem) => {
                    await spineItem.load(book.load.bind(book));
                    const html = spineItem.document?.body?.innerHTML;

                    if (html) {
                        const section = document.createElement("div");
                        section.className = "epub-section";
                        section.innerHTML = html;

                        // Fix image paths
                        section.querySelectorAll('img').forEach(img => {
                            const src = img.getAttribute('src');
                            if (src && !src.startsWith('http') && !src.startsWith(baseAssetPath)) {
                                img.src = `${baseAssetPath}/${src.replace(/^\.?\//, '')}`;
                            }
                        });

                        container.appendChild(section);

                        // Wrap image + caption
                        section.querySelectorAll("p, div, span").forEach(el => {
                            const text = el.textContent?.trim();
                            if (text && /^Figure\s*\d+[:.]/i.test(text)) {
                                let prev = el.previousElementSibling;
                                if (prev && !prev.matches('img') && prev.querySelector('img')) {
                                    prev = prev.querySelector('img');
                                }

                                if (prev && prev.tagName === 'IMG') {
                                    const wrapper = document.createElement("div");
                                    wrapper.className = "figure-block mb-4";
                                    wrapper.style.background = "#f8f9fa";
                                    wrapper.style.padding = "1rem";
                                    wrapper.style.border = "1px solid #dee2e6";
                                    wrapper.style.borderRadius = "0.5rem";

                                    const clonedImg = prev.cloneNode(true);
                                    const clonedCaption = el.cloneNode(true);
                                    clonedCaption.classList.add("caption", "mt-2");
                                    clonedCaption.style.fontSize = "0.95rem";
                                    clonedCaption.style.color = "#555";

                                    wrapper.appendChild(clonedImg);
                                    wrapper.appendChild(clonedCaption);

                                    el.replaceWith(wrapper);
                                    if (prev.parentNode === section) {
                                        prev.remove();
                                    } else {
                                        prev.closest('p, div')?.remove();
                                    }
                                }
                            }
                        });
                    }

                    spineItem.unload();
                };

                return spine.reduce((p, item) => p.then(() => renderSection(item)), Promise.resolve()).then(() => {
                    // After all sections are loaded, extract headings for TOC
                    document.querySelectorAll(
                            '#article-content h2, #article-content h3, #article-content h4')
                        .forEach((heading, index) => {
                            const id = heading.id || `heading-${Date.now()}-${index}`;
                            heading.id = id;

                            const link = document.createElement('a');
                            link.href = `#${id}`;
                            link.textContent = heading.textContent.trim();
                            link.className = 'nav-link';

                            if (heading.tagName === 'H3') {
                                link.classList.add('level-3');
                            } else if (heading.tagName === 'H4') {
                                link.classList.add('level-4');
                            }

                            toc.appendChild(link);
                        });
                });
            }).catch(err => {
                console.error("❌ Failed to load EPUB:", err);
            });
        }
    </script>

@endsection
