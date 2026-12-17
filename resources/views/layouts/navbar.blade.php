<nav class="navbar navbar-expand-lg fixed-top" id="mainNav" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="/" aria-label="Portfolio home">
            <span class="gradient-text" aria-hidden="true">✦</span> Portfolio
        </a>

        <button class="navbar-toggler" type="button" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>

        <div class="navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ Request::is('projects*') ? 'active' : '' }}" href="/projects">Projects</a></li>
                <li class="nav-item"><a class="nav-link {{ Request::is('experiences*') ? 'active' : '' }}" href="/experiences">Experience</a></li>
                <li class="nav-item"><a class="nav-link {{ Request::is('educations*') ? 'active' : '' }}" href="/educations">Education</a></li>
                <li class="nav-item"><a class="nav-link {{ Request::is('skills*') ? 'active' : '' }}" href="/skills">Skills</a></li>
                <li class="nav-item"><a class="nav-link nav-contact {{ Request::is('contacts*') ? 'active' : '' }}" href="/contacts">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('#mainNav .navbar-toggler');
    const menu = document.getElementById('mainNavbar');

    if (!toggle || !menu) return;

    toggle.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('show');
        toggle.setAttribute('aria-expanded', String(isOpen));
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menu.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });
});
</script>
