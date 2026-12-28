@extends('layouts.content')
@section('title', 'Portfolio | Home')
@section('meta_description', 'Kendra Lynne R. Abellana — Computer Science student with experience in project coordination, DevOps, and software development.')

@section('content')
<div class="portfolio-home">
    @if($profile)
        @php
            $profileImageSrc = $profile->image_url
                ? (filter_var($profile->image_url, FILTER_VALIDATE_URL) ? $profile->image_url : asset($profile->image_url))
                : null;
        @endphp

        <section class="portfolio-hero" aria-labelledby="hero-title">
            <div class="container hero-container">
                <div class="hero-grid">
                    <div class="hero-copy" data-hero-enter="copy">
                        <div class="available-badge">
                            <span class="dot" aria-hidden="true"></span>
                            <span class="pulse-text">Available for opportunities</span>
                        </div>

                        <h1 id="hero-title">
                            <span class="hero-intro-word">I'm</span>
                            <span class="hero-name">{{ $profile->full_name }}</span>
                        </h1>

                        <div class="welcome-wrapper">
                            @if($profile->title)
                                <p class="hero-role">{{ $profile->title }}</p>
                            @endif
                            @if($profile->bio)
                                <p class="hero-intro">{{ $profile->bio }}</p>
                            @endif
                        </div>

                        <div class="hero-actions">
                            <a href="/projects" class="button button-primary">View Work <span aria-hidden="true">→</span></a>
                            <a href="/contacts" class="button button-secondary">Contact Me <span aria-hidden="true">♥</span></a>
                        </div>
                    </div>

                    <div class="hero-portrait-wrap" data-hero-enter="portrait">
                        <div class="portrait-glow" aria-hidden="true"></div>
                        @if($profileImageSrc)
                            <img class="hero-portrait" src="{{ $profileImageSrc }}" alt="Portrait of {{ $profile->full_name }}">
                        @else
                            <div class="hero-portrait portrait-fallback" aria-label="{{ $profile->full_name }}">{{ \Illuminate\Support\Str::substr($profile->full_name, 0, 1) }}</div>
                        @endif
                        <div class="floating-elements" aria-hidden="true">
                            <span class="floating-element element-1">&lt;/&gt;</span>
                            <span class="floating-element element-2">✎</span>
                            <span class="floating-element element-3">↗</span>
                        </div>
                    </div>
                </div>

                <a class="scroll-cue" href="#selected-work"><span class="scroll-line" aria-hidden="true"></span>Explore my projects</a>
            </div>
        </section>

        <section class="work-section" id="selected-work" aria-labelledby="work-title" data-scroll-reveal>
            <div class="container">
                <div class="section-intro">
                    <div>
                        <p class="section-eyebrow">A FEW THINGS I’VE WORKED ON</p>
                        <h2 id="work-title">Featured <span class="gradient-text">projects.</span></h2>
                    </div>
                    <a class="text-link" href="/projects">See all projects <span aria-hidden="true">↗</span></a>
                </div>

                @if($featuredProjects->isNotEmpty())
                    <div class="featured-projects">
                        @foreach($featuredProjects as $project)
                            @php
                                $projectImageSrc = $project->image_url
                                    ? (filter_var($project->image_url, FILTER_VALIDATE_URL) ? $project->image_url : asset($project->image_url))
                                    : null;
                                $techLabels = array_slice(array_filter(array_map('trim', explode(',', $project->tech_stack ?? ''))), 0, 3);
                            @endphp
                            <article class="featured-project">
                                <a class="project-art project-art-{{ $loop->iteration }}" href="/projects" aria-label="View {{ $project->title }} and other projects">
                                    @if($projectImageSrc)
                                        <img src="{{ $projectImageSrc }}" alt="Preview of {{ $project->title }}" loading="lazy">
                                    @else
                                        <span class="project-art-mark" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="project-art-lines" aria-hidden="true"></span>
                                    @endif
                                    <span class="project-number">0{{ $loop->iteration }} <span> / PROJECT</span></span>
                                    <span class="project-art-arrow" aria-hidden="true">↗</span>
                                </a>
                                <div class="featured-project-info">
                                    <div class="project-meta"><span>{{ $project->year ?: 'Selected work' }}</span><span class="meta-dot" aria-hidden="true"></span><span>Project</span></div>
                                    <h3><a href="/projects">{{ $project->title }}</a></h3>
                                    <p>{{ \Illuminate\Support\Str::limit($project->description, 145) }}</p>
                                    @if(count($techLabels))
                                        <ul class="project-tags" aria-label="Technologies used">
                                            @foreach($techLabels as $tag)<li>{{ $tag }}</li>@endforeach
                                        </ul>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="work-empty"><p>New projects are on the way.</p><a href="/contacts">Get in touch <span aria-hidden="true">↗</span></a></div>
                @endif
            </div>
        </section>
    @else
        <section class="profile-missing container">
            <p class="section-eyebrow">PORTFOLIO</p>
            <h1>Profile details are being updated.</h1>
            <p>Please check back soon.</p>
        </section>
    @endif
</div>

<script>
    (() => {
        const page = document.querySelector('.portfolio-home');
        if (!page) return;

        const reduceMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
        if (reduceMotion) return;

        page.classList.add('has-transitions');
        const heroItems = Array.from(page.querySelectorAll('[data-hero-enter]'));
        window.requestAnimationFrame(() => heroItems.forEach((item) => item.classList.add('is-visible')));

        const workSection = page.querySelector('[data-scroll-reveal]');
        if (!workSection) return;

        workSection.classList.add('transition-ready');
        if (!('IntersectionObserver' in window)) {
            workSection.classList.add('is-visible');
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

        observer.observe(workSection);
    })();
</script>
@endsection
