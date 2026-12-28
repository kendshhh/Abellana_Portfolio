@php
    $navigationItems = [
        ['key' => 'home', 'label' => 'Home', 'href' => '/', 'icon' => 'fa-house', 'active' => Request::is('/')],
        ['key' => 'projects', 'label' => 'Projects', 'href' => '/projects', 'icon' => 'fa-diagram-project', 'active' => Request::is('projects*')],
        ['key' => 'experience', 'label' => 'Experience', 'href' => '/experiences', 'icon' => 'fa-briefcase', 'active' => Request::is('experiences*')],
        ['key' => 'education', 'label' => 'Education', 'href' => '/educations', 'icon' => 'fa-graduation-cap', 'active' => Request::is('educations*')],
        ['key' => 'skills', 'label' => 'Skills', 'href' => '/skills', 'icon' => 'fa-code', 'active' => Request::is('skills*')],
        ['key' => 'contact', 'label' => 'Contact', 'href' => '/contacts', 'icon' => 'fa-envelope', 'active' => Request::is('contacts*')],
    ];
@endphp

<nav class="glass-nav" id="mainNav" aria-label="Main navigation">
    <a class="glass-nav-brand" href="/" aria-label="{{ $profile->full_name ?? 'Portfolio' }} home">
        <span class="glass-nav-monogram" aria-hidden="true">K</span>
        <span>{{ $profile->full_name ?? 'Portfolio' }}</span>
    </a>
    <div class="glass-nav-inner">
        <span class="glass-nav-indicator" aria-hidden="true"></span>
        <ul class="glass-nav-list">
            @foreach($navigationItems as $item)
                <li class="glass-nav-item">
                    <a class="glass-nav-link{{ $item['active'] ? ' is-active' : '' }}"
                        href="{{ $item['href'] }}"
                        data-nav-key="{{ $item['key'] }}"
                        aria-label="{{ $item['label'] }}"
                        @if($item['active']) aria-current="page" @endif>
                        <i class="fas {{ $item['icon'] }}" aria-hidden="true"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</nav>

<script>
(() => {
    const initializeGlassNavigation = () => {
        const nav = document.getElementById('mainNav');
        const inner = nav?.querySelector('.glass-nav-inner');
        const indicator = nav?.querySelector('.glass-nav-indicator');
        const links = Array.from(nav?.querySelectorAll('.glass-nav-link') || []);
        const activeLink = nav?.querySelector('.glass-nav-link[aria-current="page"]') || links[0];

        if (!nav || !inner || !indicator || !activeLink) return;

        const placeIndicator = (link) => {
            const navRect = inner.getBoundingClientRect();
            const linkRect = link.getBoundingClientRect();
            indicator.style.width = `${linkRect.width}px`;
            indicator.style.transform = `translateX(${linkRect.left - navRect.left}px)`;
        };

        let previousKey = null;
        try {
            previousKey = sessionStorage.getItem('portfolioNavPreviousTab');
            sessionStorage.removeItem('portfolioNavPreviousTab');
        } catch (error) {
            // Route-based active state remains available without storage.
        }
        const previousLink = links.find((link) => link.dataset.navKey === previousKey);

        if (previousLink && previousLink !== activeLink) {
            placeIndicator(previousLink);
            requestAnimationFrame(() => {
                inner.classList.add('is-ready');
                requestAnimationFrame(() => placeIndicator(activeLink));
            });
        } else {
            placeIndicator(activeLink);
            inner.classList.add('is-ready');
        }

        links.forEach((link) => {
            link.addEventListener('click', (event) => {
                if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                if (link.href !== window.location.href) {
                    try {
                        sessionStorage.setItem('portfolioNavPreviousTab', activeLink.dataset.navKey);
                    } catch (error) {
                        // Route-based active state remains available without storage.
                    }
                }
            });
        });

        nav.addEventListener('keydown', (event) => {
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

        let resizeFrame = 0;
        window.addEventListener('resize', () => {
            window.cancelAnimationFrame(resizeFrame);
            resizeFrame = window.requestAnimationFrame(() => placeIndicator(activeLink));
        });

        if (window.AOS) {
            const revealTargets = document.querySelectorAll(
                '.section-header, .section-intro, .approach-heading, .contact-banner-inner, .featured-project, .approach-card, .projects-grid .project-card, .exp-node, .edu-node, .exp-card, .edu-card, .skill-container, .contact-card, .contact-item'
            );
            revealTargets.forEach((element) => {
                if (!element.hasAttribute('data-aos')) element.setAttribute('data-aos', 'fade-up');
            });
            window.AOS.refreshHard();
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeGlassNavigation, { once: true });
    } else {
        initializeGlassNavigation();
    }
})();
</script>
