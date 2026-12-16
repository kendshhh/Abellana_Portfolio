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

    /* Compact iOS-inspired navigation for narrow mobile viewports */
    .mobile-tab-icon { display: none; }

    @media (max-width: 767.98px), (max-width: 991.98px) and (hover: none) and (pointer: coarse) {
        #mainNav {
            top: env(safe-area-inset-top, 0px);
            padding: 0.45rem 0 !important;
            background: rgba(255, 255, 255, 0.78);
            border: 0;
            box-shadow: 0 1px 0 rgba(255, 105, 180, 0.12);
            -webkit-backdrop-filter: saturate(160%) blur(18px);
            backdrop-filter: saturate(160%) blur(18px);
        }

        #mainNav .navbar-toggler {
            display: none;
        }

        #mainNavbar.collapse {
            display: block !important;
            position: fixed !important;
            inset: auto 12px calc(8px + env(safe-area-inset-bottom, 0px)) 12px;
            z-index: 1030;
            width: auto;
            margin: 0;
            padding: 6px;
            overflow: visible;
            border: 1px solid rgba(255, 255, 255, 0.82);
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.70);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.92),
                0 14px 38px rgba(36, 24, 48, 0.16),
                0 2px 12px rgba(255, 105, 180, 0.12);
            -webkit-backdrop-filter: saturate(180%) blur(24px);
            backdrop-filter: saturate(180%) blur(24px);
        }

        #mainNavbar .navbar-nav {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 2px;
            width: 100%;
            margin: 0;
        }

        #mainNavbar .nav-item {
            min-width: 0;
        }

        #mainNavbar .nav-link {
            display: flex;
            min-height: 54px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            margin: 0;
            padding: 5px 1px !important;
            border-radius: 17px;
            color: #596274 !important;
            font-size: 0.55rem;
            font-weight: 600;
            line-height: 1.1;
            letter-spacing: -0.02em;
            white-space: nowrap;
            -webkit-tap-highlight-color: transparent;
        }

        #mainNavbar .mobile-tab-icon {
            display: block;
            font-size: 0.95rem;
            line-height: 1;
        }

        #mainNavbar .nav-link::before,
        #mainNavbar .nav-link.active::after {
            display: none;
        }

        #mainNavbar .nav-link.active {
            color: #d92c83 !important;
            background: rgba(255, 105, 180, 0.15);
        }

        #mainNavbar .nav-link:focus-visible {
            outline: 2px solid #d92c83;
            outline-offset: 1px;
        }

        #mainNavbar .nav-link:hover {
            color: #d92c83 !important;
        }
    }

    @media (prefers-reduced-transparency: reduce) {
        #mainNavbar.collapse {
            background: rgba(255, 255, 255, 0.96);
            -webkit-backdrop-filter: none;
            backdrop-filter: none;
        }
    }


    @media (min-width: 992px) {
        #mainNav.navbar {
            top: 14px;
            right: 16px;
            left: 16px;
            max-width: 1220px;
            margin: 0 auto;
            padding: 0.25rem 0 !important;
            border: 1px solid rgba(255, 255, 255, 0.88);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.72);
            box-shadow: 0 14px 38px rgba(31, 41, 55, 0.09),
                0 4px 16px rgba(255, 105, 180, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            -webkit-backdrop-filter: saturate(170%) blur(22px);
            backdrop-filter: saturate(170%) blur(22px);
        }

        #mainNav.navbar.scrolled {
            background: rgba(255, 255, 255, 0.86);
            border-color: rgba(255, 105, 180, 0.18);
            box-shadow: 0 18px 44px rgba(31, 41, 55, 0.12),
                0 5px 18px rgba(255, 105, 180, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.98);
        }

        #mainNav .navbar-nav {
            gap: 0.15rem !important;
            padding: 0.3rem;
            border: 1px solid rgba(255, 255, 255, 0.88);
            border-radius: 999px;
            background: rgba(248, 250, 252, 0.55);
            box-shadow: inset 0 1px 2px rgba(30, 41, 59, 0.04);
            -webkit-backdrop-filter: saturate(140%) blur(10px);
            backdrop-filter: saturate(140%) blur(10px);
        }

        #mainNav .nav-link {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 0.6rem 1.05rem !important;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            transition: color 0.2s ease, background-color 0.2s ease,
                border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        #mainNav .nav-link.active {
            color: var(--color-pink-dark) !important;
            background: linear-gradient(135deg, rgba(255, 105, 180, 0.17), rgba(255, 182, 193, 0.28));
            border-color: rgba(255, 105, 180, 0.2);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.92),
                0 4px 12px rgba(255, 105, 180, 0.1);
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