<div class="sidebar-header">
    <h3>Chief Editor Dashboard</h3>
</div>
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('chief-editor.journals.index') ? 'active' : '' }}"
            href="{{ route('chief-editor.journals.index') }}">
            <i class="bi bi-journal-bookmark"></i> Manage Journals
        </a>
    </li>

    @if(auth('journal_user')->check() && auth('journal_user')->user()->journal_id)
        <li class="nav-item">
            <a class="nav-link"
                href="{{ route('editor.dashboard', ['journalSlug' => auth('journal_user')->user()->journal->slug]) }}">
                <i class="bi bi-speedometer2"></i> Back to Journal Dashboard
            </a>
        </li>
    @endif

    <li class="nav-item">
        <a class="nav-link" href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </li>
</ul>
<div class="sidebar-footer">
    <ul class="nav flex-column">
    </ul>
</div>