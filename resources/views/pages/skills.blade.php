@extends('layouts.content')
@section('title', 'Skills & tools — Kendra Abellana')
@section('meta_description', 'Skills, technologies, and technical experience of Kendra Lynne R. Abellana.')

@section('content')
<div class="portfolio-frame skills-page">
    <header class="page-heading">
        <h1>Skills &amp; tools</h1>
        <p>Ratings are conservative estimates based on documented projects, internship, and leadership experience.</p>
    </header>

    @if ($skills->isEmpty())
        <div class="empty-page"><h2>No skills added yet</h2><p>Skills will be listed here soon.</p></div>
    @else
        <div class="skills-panel">
            @foreach ($skillGroups as $group)
                @if ($group['skills']->isNotEmpty())
                    @php($isTechnical = $group['category'] === 'technical')
                    <section class="skill-group" aria-labelledby="{{ $group['category'] }}-skills-heading">
                        <div class="skill-group__intro">
                            <h2 id="{{ $group['category'] }}-skills-heading">{{ $isTechnical ? 'Tech stack' : 'Soft skills' }}</h2>
                            <p>{{ $group['description'] }}</p>
                        </div>
                        <div class="skill-group__list" @if ($isTechnical) data-technical-skills @endif>
                            @foreach ($group['skills'] as $skill)
                                <div class="skill-row{{ $isTechnical && $loop->iteration > 7 ? ' is-extra' : '' }}" @if ($isTechnical && $loop->iteration > 7) hidden @endif>
                                    <div class="skill-row__label"><strong>{{ $skill->name }}</strong><span>{{ $skill->level ?: 'Developing' }} · {{ $skill->percent }}%</span></div>
                                    <div class="skill-track" role="progressbar" aria-label="{{ $skill->name }} proficiency" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $skill->percent }}" aria-valuetext="{{ $skill->level ?: 'Developing' }}, {{ $skill->percent }} percent">
                                        <span style="--skill-level: {{ max(0, min(100, (int) $skill->percent)) }}%"></span>
                                    </div>
                                </div>
                            @endforeach
                            @if ($isTechnical && $group['skills']->count() > 7)
                                <button class="skills-toggle" type="button" data-skills-toggle aria-expanded="false">Show all {{ $group['skills']->count() }} technical skills <span aria-hidden="true">↓</span></button>
                            @endif
                        </div>
                    </section>
                @endif
            @endforeach
        </div>
    @endif
</div>
<script>
(() => {
    const toggle = document.querySelector('[data-skills-toggle]');
    const list = document.querySelector('[data-technical-skills]');
    if (!toggle || !list) return;
    toggle.addEventListener('click', () => {
        const expanded = toggle.getAttribute('aria-expanded') !== 'true';
        list.querySelectorAll('.skill-row.is-extra').forEach(row => { row.hidden = !expanded; });
        toggle.setAttribute('aria-expanded', String(expanded));
        toggle.innerHTML = expanded ? 'Show fewer technical skills <span aria-hidden="true">↑</span>' : 'Show all ' + list.querySelectorAll('.skill-row').length + ' technical skills <span aria-hidden="true">↓</span>';
    });
})();
</script>
@endsection
