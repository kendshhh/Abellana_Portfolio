@include('layouts.header')
@include('layouts.navbar')

<main id="main-content" class="main-content {{ request()->routeIs('home') ? 'main-content-home' : 'main-content-page' }}" tabindex="-1">
    @yield('content')
</main>

@include('layouts.footer')
