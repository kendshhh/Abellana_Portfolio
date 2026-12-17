<nav class="navbar navbar-expand-lg fixed-top py-3" id="mainNav" aria-label="Primary navigation">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand fw-bold fs-4" href="/">
            <span class="gradient-text">✦</span> Portfolio
        </a>
        
        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Open navigation menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto gap-1 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">
                        <i class="fas fa-house mobile-tab-icon" aria-hidden="true"></i>
                        <span class="nav-text">Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('projects') ? 'active' : '' }}" href="/projects">
                        <i class="fas fa-diagram-project mobile-tab-icon" aria-hidden="true"></i>
                        <span class="nav-text">Projects</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('experiences') ? 'active' : '' }}" href="/experiences">
                        <i class="fas fa-briefcase mobile-tab-icon" aria-hidden="true"></i>
                        <span class="nav-text">Experience</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('educations') ? 'active' : '' }}" href="/educations">
                        <i class="fas fa-graduation-cap mobile-tab-icon" aria-hidden="true"></i>
                        <span class="nav-text">Education</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('skills') ? 'active' : '' }}" href="/skills">
                        <i class="fas fa-code mobile-tab-icon" aria-hidden="true"></i>
                        <span class="nav-text">Skills</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('contacts') ? 'active' : '' }}" href="/contacts">
                        <i class="fas fa-envelope mobile-tab-icon" aria-hidden="true"></i>
                        <span class="nav-text">Contact</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255, 105, 180, 0.1);
        transition: all 0.3s var(--transition-smooth);
    }

    .navbar.scrolled {
        background: rgba(255, 255, 255, 0.95);
        box-shadow: var(--shadow-sm);
    }

    .navbar-brand {
        color: var(--color-text);
        letter-spacing: -0.5px;
        transition: all 0.3s var(--transition-smooth);
    }

    .navbar-brand:hover {
        transform: scale(1.02);
    }

    .nav-link {
        position: relative;
        padding: 0.5rem 1rem !important;
        color: var(--color-text-muted) !important;
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.3s var(--transition-smooth);
        border-radius: 30px;
        margin: 0 0.2rem;
    }

    .nav-text {
        position: relative;
        z-index: 1;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0);
        width: 100%;
        height: 100%;
        background: rgba(255, 105, 180, 0.08);
        border-radius: 30px;
        transition: transform 0.3s var(--transition-smooth);
        z-index: 0;
    }

    .nav-link:hover::before {
        transform: translate(-50%, -50%) scale(1);
    }

    .nav-link:hover {
        color: var(--color-pink) !important;
    }

    .nav-link.active {
        color: var(--color-pink) !important;
        font-weight: 600;
    }

    .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 4px;
        height: 4px;
        background: var(--color-pink);
        border-radius: 50%;
    }

    /* Mobile Responsive */
    @media (max-width: 991.98px) {
        .navbar-collapse {
            background: white;
            margin-top: 1rem;
            padding: 1rem;
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 105, 180, 0.1);
        }
        
        .nav-link {
            padding: 0.75rem 1rem !important;
        }
        
        .nav-link.active::after {
            bottom: 10px;
        }
    }

    .navbar-toggler {
        padding: 0.5rem;
        border-radius: 12px;
    }

    .navbar-toggler:focus {
        box-shadow: none;
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 105, 180, 0.8)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* Bottom-centered glass navigation for mobile and touch devices */
    .mobile-tab-icon { display: none; }

    @media (max-width: 767.98px), (max-width: 991.98px) and (hover: none) and (pointer: coarse) {
        #mainNav {
            position: fixed;
            top: auto;
            right: auto;
            bottom: calc(12px + env(safe-area-inset-bottom, 0px));
            left: 50%;
            z-index: 1030;
            display: block;
            width: min(640px, calc(100vw - 24px));
            max-width: calc(100vw - 24px);
            transform: translateX(-50%);
            padding: 6px !important;
            overflow: visible;
            border: 1px solid rgba(255, 255, 255, 0.86);
            border-radius: 27px;
            background: rgba(255, 255, 255, 0.78);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.95),
                0 14px 36px rgba(74, 43, 67, 0.15),
                0 3px 14px rgba(255, 105, 180, 0.13);
            -webkit-backdrop-filter: saturate(180%) blur(22px);
            backdrop-filter: saturate(180%) blur(22px);
        }

        #mainNav .container {
            display: block;
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 0 !important;
        }

        #mainNav .navbar-brand,
        #mainNav .navbar-toggler {
            display: none !important;
        }

        #mainNavbar.collapse {
            position: static !important;
            inset: auto !important;
            display: block !important;
            width: 100%;
            max-width: none;
            margin: 0 !important;
            padding: 0 !important;
            transform: none !important;
            overflow: visible;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            -webkit-backdrop-filter: none;
            backdrop-filter: none;
        }

        #mainNavbar .navbar-nav {
            display: grid !important;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 0;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        #mainNavbar .nav-item {
            min-width: 0;
        }

        #mainNavbar .nav-link {
            display: flex;
            min-height: 60px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            margin: 0;
            padding: 5px 1px 2px !important;
            overflow: visible;
            border: 0;
            border-radius: 18px;
            color: #5f6b7e !important;
            font-size: 0.57rem;
            font-weight: 600;
            line-height: 1.1;
            letter-spacing: -0.015em;
            white-space: nowrap;
            -webkit-tap-highlight-color: transparent;
        }

        #mainNavbar .mobile-tab-icon {
            display: grid;
            width: 22px;
            height: 22px;
            flex: 0 0 22px;
            place-items: center;
            color: #596579;
            font-size: 1rem;
            line-height: 1;
            transition: color 0.2s ease, transform 0.2s ease,
                box-shadow 0.2s ease, background-color 0.2s ease;
        }

        #mainNavbar .nav-link::before,
        #mainNavbar .nav-link.active::after {
            display: none;
        }

        #mainNavbar .nav-link.active {
            color: #cf347f !important;
            background: transparent;
            font-weight: 700;
        }

        #mainNavbar .nav-link.active .mobile-tab-icon {
            width: 40px;
            height: 40px;
            flex-basis: 40px;
            margin-top: -34px;
            border: 3px solid rgba(255, 255, 255, 0.98);
            border-radius: 50%;
            background: linear-gradient(145deg, #fff4fa 0%, #f0e2ff 100%);
            color: #d92c83;
            box-shadow: 0 7px 18px rgba(217, 44, 131, 0.25),
                0 2px 7px rgba(116, 87, 171, 0.14);
            transform: translateY(-1px);
        }

        #mainNavbar .nav-link:hover {
            color: #cf347f !important;
            background: transparent;
        }

        #mainNavbar .nav-link:hover .mobile-tab-icon {
            color: #d92c83;
        }

        #mainNavbar .nav-link:focus-visible {
            outline: 2px solid #d92c83;
            outline-offset: 2px;
        }
    }

    @media (prefers-reduced-transparency: reduce) {
        #mainNav {
            border-color: rgba(255, 105, 180, 0.16);
            background: #fff;
            -webkit-backdrop-filter: none;
            backdrop-filter: none;
        }
    }


    @media (min-width: 992px) {
        #mainNav.navbar {
            top: 0;
            right: 0;
            left: 0;
            max-width: none;
            margin: 0;
            padding: 0.55rem 0 !important;
            border: 0;
            border-bottom: 1px solid rgba(255, 105, 180, 0.14);
            border-radius: 0;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 8px 24px rgba(31, 41, 55, 0.08);
            -webkit-backdrop-filter: saturate(160%) blur(14px);
            backdrop-filter: saturate(160%) blur(14px);
        }

        #mainNav.navbar.scrolled {
            background: rgba(255, 255, 255, 0.97);
            border-color: rgba(255, 105, 180, 0.18);
            box-shadow: 0 10px 28px rgba(31, 41, 55, 0.1);
        }

        #mainNav .navbar-nav {
            gap: 0.15rem !important;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            -webkit-backdrop-filter: none;
            backdrop-filter: none;
        }

        #mainNav .nav-link {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 0.6rem 1rem !important;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            transition: color 0.2s ease, background-color 0.2s ease,
                border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        #mainNav .nav-link.active {
            color: var(--color-pink-dark) !important;
            background: rgba(255, 105, 180, 0.12);
            border-color: rgba(255, 105, 180, 0.16);
            box-shadow: none;
        }

        #mainNav .nav-link.active::after {
            display: none;
        }

        #mainNav .nav-link:hover {
            color: var(--color-pink-dark) !important;
            transform: translateY(-1px);
        }

        #mainNav .nav-link:focus-visible {
            outline: 2px solid var(--color-pink);
            outline-offset: 2px;
        }

        #mainNav .nav-link::before {
            background: rgba(255, 105, 180, 0.08);
        }
    }

    @media (prefers-reduced-transparency: reduce) and (min-width: 992px) {
        #mainNav.navbar,
        #mainNav .navbar-nav {
            background: rgba(255, 255, 255, 0.96);
            -webkit-backdrop-filter: none;
            backdrop-filter: none;
        }
    }

</style>

<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.getElementById('mainNav');
        if (window.scrollY > 20) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Close mobile menu on link click
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            const navbarCollapse = document.getElementById('mainNavbar');
            if (navbarCollapse.classList.contains('show')) {
                bootstrap.Collapse.getInstance(navbarCollapse).hide();
            }
        });
    });
</script>