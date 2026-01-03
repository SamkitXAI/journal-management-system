    {{-- Header --}}
    @include('components.header')

    <header>
        <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
            <a class="navbar-brand ms-3" href="#">
                <img src="{{asset('/assets/img/logos/PPHlogo.png')}}" alt="Parsvnath Publishing House Logo" id="logo-img" style="height: 50px;">
            </a>
            
        </nav>
    </header>

    @yield('content')

    {{-- Footer --}}
    @include('components.footer')
