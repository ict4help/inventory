<nav class="navbar navbar-expand-md navbar-light sticky-top bg-white shadow">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            {{ config('app.name', 'Laravel') }}
        </a>

        @include('components.language-switch')

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">

            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav me-auto">
                
            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ms-auto">
                <!-- Authentication Links -->
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('general.Login') }}</a>
                        </li>
                    @endif

                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('general.Register') }}</a>
                        </li>
                    @endif
                @else
            
                    {{-- Desktop "Menu" with dropdown --}}
                        
                        @include('layouts.nav_desktop')

                    {{-- Mobile: Direct submenu items, no "Menu" button --}}
                        
                        @include('layouts.nav_mobile')
                @endguest
            </ul>
        </div>
    </div>
</nav>
