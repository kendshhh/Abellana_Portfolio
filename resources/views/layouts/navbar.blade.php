@php
    $navigationItems = [
        ['label' => 'Home', 'href' => route('home'), 'route' => 'home'],
        ['label' => 'Projects', 'href' => route('projects.index'), 'route' => 'projects.*'],
        ['label' => 'Experience', 'href' => route('experiences.index'), 'route' => 'experiences.*'],
        ['label' => 'Education', 'href' => route('educations.index'), 'route' => 'educations.*'],
        ['label' => 'Skills', 'href' => route('skills.index'), 'route' => 'skills.*'],
    ];
@endphp

<header class="site-header" id="page-index">
    <a class="brand-mark" href="{{ route('home') }}" aria-label="Kendra Abellana home">KA.</a>
    <nav class="main-nav" aria-label="Main navigation">
        <span class="main-nav__indicator" aria-hidden="true"></span>
        @foreach ($navigationItems as $item)
            @php($active = request()->routeIs($item['route']))
            <a class="main-nav__link{{ $active ? ' is-active' : '' }}"
               href="{{ $item['href'] }}" data-nav-key="{{ strtolower($item['label']) }}" @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a>
        @endforeach
    </nav>
    <a class="header-contact" href="{{ route('contacts.index') }}" @if (request()->routeIs('contacts.*')) aria-current="page" @endif>
        Get in touch <span aria-hidden="true">↗</span>
    </a>
</header>
<script>
(() => {
    const nav = document.querySelector('.main-nav');
    const indicator = nav?.querySelector('.main-nav__indicator');
    const links = Array.from(nav?.querySelectorAll('.main-nav__link') || []);
    const active = nav?.querySelector('.main-nav__link[aria-current="page"]');
    if (!nav || !indicator || !active) return;
    const positionIndicator = link => {
        const navBounds = nav.getBoundingClientRect();
        const linkBounds = link.getBoundingClientRect();
        indicator.style.width = linkBounds.width + 'px';
        indicator.style.transform = 'translateX(' + (linkBounds.left - navBounds.left) + 'px)';
    };
    let previousKey = null;
    try {
        previousKey = sessionStorage.getItem('portfolioNavPreviousTab');
        sessionStorage.removeItem('portfolioNavPreviousTab');
    } catch (error) { /* Route state still marks the active page. */ }
    const previous = links.find(link => link.dataset.navKey === previousKey);
    if (previous && previous !== active) {
        positionIndicator(previous);
        requestAnimationFrame(() => { nav.classList.add('is-ready'); requestAnimationFrame(() => positionIndicator(active)); });
    } else {
        positionIndicator(active);
        nav.classList.add('is-ready');
    }
    links.forEach(link => link.addEventListener('click', event => {
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (link.href !== window.location.href) {
            try { sessionStorage.setItem('portfolioNavPreviousTab', active.dataset.navKey); } catch (error) { /* Optional transition state. */ }
        }
    }));
    nav.addEventListener('keydown', event => {
        const currentIndex = links.indexOf(document.activeElement);
        if (currentIndex < 0) return;
        let nextIndex = currentIndex;
        if (event.key === 'ArrowRight') nextIndex = (currentIndex + 1) % links.length;
        else if (event.key === 'ArrowLeft') nextIndex = (currentIndex - 1 + links.length) % links.length;
        else if (event.key === 'Home') nextIndex = 0;
        else if (event.key === 'End') nextIndex = links.length - 1;
        else return;
        event.preventDefault();
        links[nextIndex].focus();
    });
    window.addEventListener('resize', () => positionIndicator(active));
})();
</script>
