@php
    // Try to get journalSlug from passed $journal if available
    $journalSlug =
        $journal->slug ??
        ($issue->journal->slug ??
            (null ??
                ($article->journal->slug ?? (null ?? (request()->route('journalSlug') ?? request()->route('slug'))))));
@endphp


<div class="container">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#journalNav"
        aria-controls="journalNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="journalNav">
        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link {{ Route::is('journals.landing') ? 'active' : '' }}"
                    href="{{ route('journals.landing', ['journalSlug' => $journalSlug]) }}">Home</a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ Route::is('journals.info') ? 'active' : '' }}"
                    href="{{ route('journals.info', ['journalSlug' => $journalSlug]) }}">Journal Information</a>
            </li>

            <!-- Journal Info Dropdown -->
            {{-- @php
                $journalInfoTypes = ['about-the-journal', 'editorial-board', 'affiliated-society', 'subscriptions', 'reprints'];
                $isJournalInfoActive = in_array(request()->route('pageSlug'), $journalInfoTypes);
            @endphp

            <li class="nav-item dropdown {{ $isJournalInfoActive ? 'active' : '' }}">
                <a class="nav-link dropdown-toggle" href="#" id="journalInfoDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Journal Information
                </a>
                <ul class="dropdown-menu" aria-labelledby="journalInfoDropdown">
                    <li>
                        <a class="dropdown-item {{ request()->route('pageSlug') === 'about-the-journal' ? 'active' : '' }}"
                        href="{{ route('journal.page.show', ['journalSlug' => $journalSlug, 'pageSlug' => 'about-the-journal']) }}">
                        About the Journal
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->route('pageSlug') === 'aims-and-objective' ? 'active' : '' }}"
                        href="{{ route('journal.page.show', ['journalSlug' => $journalSlug, 'pageSlug' => 'aims-and-objective']) }}">
                        Aims & Objectives
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->route('pageSlug') === 'editorial-board' ? 'active' : '' }}"
                        href="{{ route('journal.page.show', ['journalSlug' => $journalSlug, 'pageSlug' => 'editorial-board']) }}">
                        Editorial Board
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->route('pageSlug') === 'contact-us' ? 'active' : '' }}"
                        href="{{ route('journal.page.show', ['journalSlug' => $journalSlug, 'pageSlug' => 'contact-us']) }}">
                        Contact Us
                        </a>
                    </li>
                </ul>
            </li> --}}

            <li class="nav-item">
                <a class="nav-link {{ Route::is('cur.issue.show') ? 'active' : '' }}"
                    href="{{ route('cur.issue.show', ['journalSlug' => $journalSlug]) }}">Current Issue</a>
            </li>

            {{-- <a class="nav-link {{ Route::is('issue.show') && request()->route('issueSlug') === 'vol-12-issue-3' ? 'active' : '' }}"
                href="{{ route('issue.show', ['journalSlug' => $journalSlug, 'issueSlug' => 'vol-12-issue-3']) }}">
                Sept-Dec Issue
            </a> --}}


            <li class="nav-item">
                <a class="nav-link {{ request()->is("journals/$journalSlug/issues*") ? 'active' : '' }}"
                    href="{{ url("journals/$journalSlug/issues") }}">Previous Issues</a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->route('pageSlug') === 'indexing-and-abstraction' ? 'active' : '' }}"
                    href="{{ route('journal.page.show', ['journalSlug' => $journalSlug, 'pageSlug' => 'indexing-and-abstraction']) }}">
                    Indexing & Abstraction</a>
            </li>

            @php
                $forAuthorsTypes = ['info-for-authors', 'submit-manuscript'];
                $isForAuthorsActive = in_array(request()->route('pageSlug'), $forAuthorsTypes);
            @endphp

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle {{ $isForAuthorsActive ? 'active' : '' }}" href="#"
                    id="authorsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    For Authors
                </a>
                <ul class="dropdown-menu" aria-labelledby="authorsDropdown">
                    <li>
                        <a class="dropdown-item {{ request()->route('pageSlug') === 'info-for-authors' ? 'active' : '' }}"
                            href="{{ route('journal.page.show', ['journalSlug' => $journalSlug, 'pageSlug' => 'info-for-authors']) }}">
                            Information for Authors
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ Route::is('journals.register') ? 'active' : '' }}"
                            href="{{ route('journals.register', ['journalSlug' => $journal->slug]) }}">
                            Submit a Manuscript
                        </a>
                    </li>
                </ul>
            </li>


        </ul>
    </div>
</div>
