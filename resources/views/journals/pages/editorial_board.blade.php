@extends('layouts.base')

@section('title', 'Editorial Board - ' . $journal->name)

@section('content')
<style>
    /* Define theme colors based on the provided image */
    :root {
        --primary-color: #003C48; /* Dark Teal from header */
        --secondary-color: #F0F8FF; /* Light accent color */
        --text-color: #333;
        --subtle-text-color: #555;
        --border-color: #e0e0e0;
    }

    .page-header {
        background-color: var(--primary-color);
        padding: 2.5rem 0;
        margin-bottom: 3rem;
        border-bottom: 1px solid #dee2e6;
        color: white;
    }
    .page-header h1 {
        font-weight: 700;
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
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
    }
    .member-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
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
</style>



<div class="page-header">
    <div class="container">
        <h1>{{ $page->title ?? 'Editorial Board' }}</h1>
    </div>
</div>

<div class="container">
    {{-- This new structure uses your controller data directly, removing the need for JavaScript --}}
    @foreach ($editorTypes as $type)
        @if($type->editorialBoardMembers->isNotEmpty())
            <h2 class="editor-role-title">{{ $type->name }}</h2>
            <div class="row">
                @foreach ($type->editorialBoardMembers as $member)
                    <div class="col-md-6 col-lg-4 mb-4 d-flex align-items-stretch">
                        <div class="member-card w-100">
                            <p class="member-name">{{ $member->name }}</p>
                            @if ($member->designation)
                                <div class="member-affiliation"><strong>Designation:</strong> {{ $member->designation }}</div>
                            @endif
                            @if ($member->affiliation_name)
                                <div class="member-affiliation"><strong>Affiliation:</strong> {{ $member->affiliation_name }}</div>
                            @endif
                            @if ($member->email)
                                <a href="mailto:{{ $member->email }}" class="member-email">
                                    <i class="bi bi-envelope-fill"></i> Contact Editor
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach
</div>
@endsection
