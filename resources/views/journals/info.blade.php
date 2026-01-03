@extends('layouts.base')

@section('title', 'Journal Information - ' . $journal->name)

@section('content')
    <div class="container py-4">
        <h1 class="mb-4">Journal Information</h1>

        {{-- Existing Journal Pages --}}
        @foreach ($pages as $page)
            <section class="mb-5">
                <h2>{{ $page->heading }}</h2>
                <div class="page-content text-justify">
                    {!! $page->content !!}
                </div>
            </section>
        @endforeach

        {{-- ===== Editorial Board Section ===== --}}
        @if ($editorTypes->isNotEmpty())
            <hr class="my-5">

            <h2 class="mb-4">Editorial Board</h2>

            <style>
                :root {
                    --primary-color: #003C48;
                    --secondary-color: #F0F8FF;
                    --text-color: #333;
                    --subtle-text-color: #555;
                    --border-color: #e0e0e0;
                }

                .editor-role-title {
                    font-weight: 700;
                    color: var(--primary-color);
                    margin-top: 2rem;
                    margin-bottom: 1.5rem;
                    padding-bottom: 0.75rem;
                    border-bottom: 3px solid var(--primary-color);
                    display: inline-block;
                }

                .member-card {
                    background-color: #ffffff;
                    border: 1px solid var(--border-color);
                    border-radius: 12px;
                    padding: 2rem;
                    margin-bottom: 1.5rem;
                    height: 100%;
                    transition: all 0.3s ease;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                    display: flex;
                    flex-direction: column;
                }

                .member-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                    border-color: var(--primary-color);
                }

                .member-card .member-name {
                    font-weight: 600;
                    color: var(--text-color);
                    font-size: 1.2rem;
                    margin-bottom: 0.75rem;
                }

                .member-card .member-affiliation {
                    color: var(--subtle-text-color);
                    font-size: 0.9rem;
                    line-height: 1.6;
                    flex-grow: 1;
                }

                .member-card .member-affiliation strong {
                    color: var(--text-color);
                }

                .member-card .member-email {
                    color: var(--primary-color);
                    font-size: 0.9rem;
                    font-weight: 600;
                    text-decoration: none;
                    display: inline-block;
                    margin-top: 1rem;
                }

                .member-card .member-email:hover {
                    text-decoration: underline;
                }

                .member-card .member-email i {
                    margin-right: 0.5rem;
                }

                .text-justify {
                    text-align: justify !important;
                }
            </style>

            <div class="container px-0">
                @foreach ($editorTypes as $type)
                    @if ($type->editorialBoardMembers->isNotEmpty())
                        <h3 class="editor-role-title">{{ $type->name }}</h3>
                        <div class="row">
                            @foreach ($type->editorialBoardMembers as $member)
                                <div class="col-md-6 col-lg-4 mb-4 d-flex align-items-stretch">
                                    <div class="member-card w-100">
                                        <p class="member-name">{{ $member->name }}</p>
                                        
                                        <div class="member-affiliation">
                                            @if ($member->designation)
                                                <div><strong>Designation:</strong> {{ $member->designation }}</div>
                                            @endif
                                            
                                            {{-- UPDATED: Changed to 'affiliation' to match your database --}}
                                            @if ($member->affiliation)
                                                <div><strong>Affiliation:</strong> {{ $member->affiliation }}</div>
                                            @endif
                                        </div>

                                        @if ($member->email)
                                            <a href="mailto:{{ $member->email }}" class="member-email">
                                                <i class="bi bi-envelope-fill"></i> Contact Editor
                                            </a>
                                        @endif

                                        @if ($member->phone)
                                            <a href="tel:{{ $member->phone }}" class="member-email">
                                                <i class="bi bi-telephone-fill"></i> {{ $member->phone }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
@endsection