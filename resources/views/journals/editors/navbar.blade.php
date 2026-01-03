<div class="sidebar-header">
    <h3>{{$journal->name }}</h3>
</div>
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('editor.dashboard') ? 'active' : '' }}"
            href="{{ route('editor.dashboard', ['journalSlug' => $journal->slug]) }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('editor.submit.article') ? 'active' : '' }}"
            href="{{ route('editor.submit.article', ['journalSlug' => $journal->slug]) }}">
            <i class="bi bi-journal-text"></i>
            Submit Article
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('editor.show.cur-issue') ? 'active' : '' }}"
            href="{{ route('editor.show.cur-issue', ['journalSlug' => $journal->slug]) }}">
            <i class="bi bi-journal-plus"></i>
            Current Issue
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('editor.show.issues') ? 'active' : '' }}"
            href="{{ route('editor.show.issues', ['journalSlug' => $journal->slug]) }}">
            <i class="bi bi-journal-plus"></i>
            Issues
        </a>
    </li>

    {{-- Chief Editor Only: Manage All Journals --}}
    @if(auth('journal_user')->check() && auth('journal_user')->user()->role=== 'chief-editor')
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('chief-editor.journals.*') ? 'active' : '' }}"
                href="{{ route('chief-editor.journals.index') }}">
                <i class="bi bi-journal-bookmark"></i>
                Manage Journals
            </a>
        </li>
    @endif

    <li class="nav-item">
        <a class="nav-link" href="{{ route('journals.logout', ['journalSlug' => $journal->slug]) }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
        <form id="logout-form" action="{{ route('journals.logout', ['journalSlug' => $journal->slug]) }}" method="POST"
            style="display: none;">
            @csrf
        </form>
    </li>
</ul>
<div class="sidebar-footer">
    <ul class="nav flex-column">
    </ul>
</div>