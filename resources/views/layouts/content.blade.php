@include('layouts.header')
@include('layouts.navbar')

<main class="main-content">
    @yield('content')
</main>

@include('layouts.footer')

<style>
    .main-content {
        min-height: calc(100vh - 120px);
        padding: 100px 0 40px;
        position: relative;
        z-index: 1;
    }

    /* Page Transition */
    .main-content {
        animation: fadeIn 0.6s var(--transition-smooth);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Container Spacing */
    .container {
        max-width: 1200px;
        padding: 0 20px;
    }

    /* Section Headers */
    .section-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-header h2 {
        font-size: 2.2rem;
        font-weight: 800;
        letter-spacing: -1px;
        margin-bottom: 1rem;
        color: var(--color-text);
    }

    .section-header p {
        color: var(--color-text-muted);
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .main-content {
            padding: 80px 0 30px;
        }
        
        .section-header h2 {
            font-size: 1.8rem;
        }
        
        .section-header p {
            font-size: 1rem;
        }
    }

    @media (max-width: 767.98px), (max-width: 991.98px) and (hover: none) and (pointer: coarse) {
        body {
            padding-bottom: calc(82px + env(safe-area-inset-bottom, 0px));
        }

        .main-content {
            padding: calc(84px + env(safe-area-inset-top, 0px)) 0 32px;
        }

        .container {
            padding-right: 16px;
            padding-left: 16px;
        }

        .section-header {
            margin-bottom: 2rem;
        }

        .section-header h2 {
            font-size: clamp(1.55rem, 7vw, 1.85rem);
        }

        .section-header p {
            font-size: 0.98rem;
        }

        .project-card,
        .skill-container,
        .exp-card,
        .glass-card {
            background: rgba(255, 255, 255, 0.84) !important;
            border: 1px solid rgba(255, 255, 255, 0.88) !important;
            box-shadow: 0 14px 34px rgba(31, 41, 55, 0.07),
                0 4px 16px rgba(255, 105, 180, 0.08) !important;
            -webkit-backdrop-filter: blur(12px);
            backdrop-filter: blur(12px);
        }

        .project-card,
        .skill-container,
        .exp-card {
            margin-bottom: 1.1rem;
        }
    }

    @media (prefers-reduced-transparency: reduce) {
        .project-card,
        .skill-container,
        .exp-card,
        .glass-card {
            background: #fff !important;
            -webkit-backdrop-filter: none;
            backdrop-filter: none;
        }
    }

</style>