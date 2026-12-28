@extends('layouts.content')
@section('title', 'Kendra Lynne R. Abellana — Portfolio')
@section('meta_description', 'Kendra Lynne R. Abellana — Computer Science student working across project management, DevOps, and software development.')

@section('content')
@if ($profile)
    @php
        $profileImageSrc = $profile->image_url
            ? (filter_var($profile->image_url, FILTER_VALIDATE_URL) ? $profile->image_url : asset($profile->image_url))
            : null;
        $nameParts = preg_split('/\s+/', trim($profile->full_name));
        $firstName = $nameParts[0] ?? 'Kendra';
        $surname = count($nameParts) > 1 ? array_pop($nameParts) : '';
        $middleName = implode(' ', array_slice($nameParts, 1));
    @endphp

    <div class="portfolio-frame home-frame">
        <section class="home-hero" aria-labelledby="hero-title">
            <div class="home-hero__copy">
                <p class="availability"><span aria-hidden="true"></span> Available for opportunities</p>
                <h1 class="hero-name" id="hero-title">
                    <span>{{ $firstName }}</span>
                    @if ($middleName)<span>{{ $middleName }}</span>@endif
                    @if ($surname)<span class="hero-name__accent">{{ $surname }}</span>@endif
                </h1>
                <p class="hero-student">Computer Science student <span>·</span> Project coordination, DevOps, and software development</p>
                <ul class="hero-disciplines" aria-label="Areas of focus">
                    <li>Project Management</li><li>DevOps</li><li>Software Development</li>
                </ul>
                <div class="hero-actions">
                    <a class="pill-button pill-button--berry" href="{{ route('projects.index') }}">Explore my work <span aria-hidden="true">↗</span></a>
                    <a class="pill-button pill-button--glass" href="{{ route('contacts.index') }}">Contact me <span aria-hidden="true">↗</span></a>
                </div>
            </div>

            <div class="portrait-stage" data-portrait-stage aria-label="Portrait of {{ $profile->full_name }}">
                <div class="portrait-stage__orb portrait-stage__orb--one" aria-hidden="true"></div>
                <div class="portrait-stage__orb portrait-stage__orb--two" aria-hidden="true"></div>
                <div class="portrait-stage__spark portrait-stage__spark--one" aria-hidden="true">✳</div>
                <div class="portrait-stage__spark portrait-stage__spark--two" aria-hidden="true">✦</div>
                <div class="portrait-glass" data-portrait-card>
                    @if ($profileImageSrc)
                        <img src="{{ $profileImageSrc }}" alt="Portrait of {{ $profile->full_name }}">
                    @else
                        <span class="portrait-fallback" aria-hidden="true">{{ Illuminate\Support\Str::substr($profile->full_name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="portrait-caption">
                    <span class="portrait-caption__mark" aria-hidden="true">✳</span>
                    <span><strong>Computer Science Student</strong><small>University of St. La Salle · 2027</small></span>
                </div>
            </div>
        </section>

        <section class="about-row" aria-labelledby="about-title">
            <h2 class="section-label" id="about-title">About me</h2>
            <div class="about-copy">
                <p>{{ $profile->bio }}</p>
                <a class="text-arrow-link" href="{{ route('experiences.index') }}">More about my journey <span aria-hidden="true">↗</span></a>
            </div>
        </section>
    </div>
<script>
(() => {
    const stage = document.querySelector('[data-portrait-stage]');
    const portrait = stage?.querySelector('[data-portrait-card]');
    const reduceMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia?.('(hover: hover) and (pointer: fine)').matches;
    if (!stage || !portrait || reduceMotion || !finePointer) return;
    stage.addEventListener('pointermove', event => {
        const bounds = stage.getBoundingClientRect();
        const x = (event.clientX - bounds.left) / bounds.width - .5;
        const y = (event.clientY - bounds.top) / bounds.height - .5;
        portrait.style.transform = 'rotateX(' + (-y * 5) + 'deg) rotateY(' + (x * 7) + 'deg)';
    });
    stage.addEventListener('pointerleave', () => { portrait.style.transform = ''; });
})();
</script>
@else
    <section class="portfolio-frame empty-page"><p class="section-label">Portfolio</p><h1>Profile details are being updated.</h1><p>Please check back soon.</p></section>
@endif
@endsection
