    {{-- Header --}}
    @include('components.journal_header')

    {{-- Main Content --}}
    <main class="flex-fill">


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
