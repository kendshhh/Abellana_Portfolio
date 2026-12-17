@include('layouts.header')
@include('layouts.navbar')

<main class="main-content {{ request()->routeIs('home') ? 'main-content-home' : 'main-content-page' }}">
    @yield('content')
</main>

@include('layouts.footer')
