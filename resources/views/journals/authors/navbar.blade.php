<style>
    .author-sidebar {
        width: 280px;
        background-color: var(--primary-color);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
        min-height: 100vh;
    }

    .author-sidebar .sidebar-header {
        padding: 1.5rem;
        text-align: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .author-sidebar .sidebar-header h3 {
        margin: 0;
        font-weight: 700;
    }

    .author-sidebar .nav-link {
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .author-sidebar .nav-link i {
        margin-right: 1rem;
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
    }

    .author-sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.05);
        color: #ffffff;
    }

    .author-sidebar .nav-link.active {
        background-color: rgba(0, 0, 0, 0.2);
        color: #ffffff;
        font-weight: 600;
        border-left-color: #3498db;
    }

    .author-sidebar .sidebar-footer {
        margin-top: auto;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
</style>

<nav class="author-sidebar">
    <div class="sidebar-header">
        {{-- <h3>{{ $journal->name }}</h3> --}}
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('journal.dashboard') ? 'active' : '' }}"
                href="{{ route('journal.dashboard', ['journalSlug' => $journal->slug]) }}">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('journal.submission') ? 'active' : '' }}"
                href="{{ route('journal.submission', ['journalSlug' => $journal->slug]) }}">
                <i class="bi bi-journal-text"></i>
                My Submissions
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('journal.submit.article') ? 'active' : '' }}"
                href="{{ route('journal.submit.article', ['journalSlug' => $journal->slug]) }}">
                <i class="bi bi-plus-circle-fill"></i>
                Submit New
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('author.user.profile') ? 'active' : '' }}"
                href="{{ route('author.user.profile', ['journalSlug' => $journal->slug]) }}">
                <i class="bi bi-person-fill"></i>

                Author Profile
            </a>
        </li>
        {{-- <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-person-circle"></i>
                Profile
            </a>
        </li> --}}
        <li class="nav-item">
            <a class="nav-link" href="{{ route('journals.logout', ['journalSlug' => $journal->slug]) }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-left"></i>
                Logout
            </a>
            <form id="logout-form" action="{{ route('journals.logout', ['journalSlug' => $journal->slug]) }}"
                method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>
    <div class="sidebar-footer">
        <ul class="nav flex-column">

        </ul>
    </div>
</nav>
