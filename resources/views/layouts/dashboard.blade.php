    {{-- Header --}}
    @include('components.journal_header')

    {{-- Main Content --}}
    <main class="flex-fill">
        
        @yield('content')

    </main>

    {{-- Footer --}}
    @include('components.journal_footer')
