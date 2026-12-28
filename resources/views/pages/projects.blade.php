@extends('layouts.content')
@section('title', 'Project archive — Kendra Abellana')
@section('meta_description', 'Browse Kendra Abellana’s software, research, and academic projects.')

@section('content')
@php
    $projectTechnologies = $projects->flatMap(fn ($project) => explode(',', $project->tech_stack ?? ''))
        ->map(fn ($technology) => trim($technology))->filter()
        ->unique(fn ($technology) => strtolower($technology))
        ->sort(fn ($left, $right) => strcasecmp($left, $right))->values();
@endphp
<div class="portfolio-frame projects-page" data-project-browser>
    <header class="page-heading page-heading--projects">
        <h1>Project <em>archive</em></h1>
        <p>A collection of software, research, and academic work shaped by collaboration and curiosity.</p>
    </header>

    <div class="project-archive">
        <aside class="archive-sidebar" aria-label="Project archive controls">
            <label class="archive-search">
                <span class="sr-only">Search projects</span><i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" placeholder="Search projects…" data-project-search autocomplete="off">
            </label>
            <label class="archive-select">
                <span>Technology</span>
                <select data-project-filter aria-label="Filter projects by technology">
                    <option value="">All technologies</option>
                    @foreach ($projectTechnologies as $technology)<option value="{{ $technology }}">{{ $technology }}</option>@endforeach
                </select>
            </label>
            <label class="archive-select">
                <span>Sort by</span>
                <select data-project-sort aria-label="Sort projects">
                    <option value="newest">Newest first</option><option value="oldest">Oldest first</option>
                    <option value="title-asc">Title A–Z</option><option value="title-desc">Title Z–A</option>
                </select>
            </label>
            <div class="archive-view" role="group" aria-label="Project view">
                <button type="button" data-project-view="list" aria-pressed="true" aria-label="List view"><i class="fas fa-list" aria-hidden="true"></i></button>
                <button type="button" data-project-view="grid" aria-pressed="false" aria-label="Grid view"><i class="fas fa-table-cells-large" aria-hidden="true"></i></button>
            </div>
            <button class="archive-clear" type="button" data-project-clear hidden>Clear filters <span aria-hidden="true">×</span></button>
        </aside>

        <section class="archive-results" aria-label="Projects">
            <div class="archive-results__top"><p data-project-results aria-live="polite">Showing {{ $projects->count() }} projects</p><span>SELECTED WORK</span></div>
            <div class="project-list" data-view="list">
                @forelse ($projects as $project)
                    @php
                        $projectImageSrc = $project->image_url
                            ? (filter_var($project->image_url, FILTER_VALIDATE_URL) ? $project->image_url : asset($project->image_url))
                            : '';
                        $projectTags = collect(explode(',', $project->tech_stack ?? ''))->map(fn ($tag) => trim($tag))->filter()->values();
                    @endphp
                    <article class="project-entry" role="button" tabindex="0" aria-label="View details for {{ $project->title }}"
                        data-project-card data-project-title="{{ $project->title }}" data-project-year="{{ $project->year ?? 0 }}"
                        data-project-tech="{{ $projectTags->implode('|') }}" data-project-description="{{ $project->description }}"
                        data-project-image="{{ $projectImageSrc }}" data-project-live="{{ $project->live_url ?? '' }}">
                        <span class="project-entry__index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="project-entry__image{{ $projectImageSrc ? '' : ' is-placeholder' }}">
                            @if ($projectImageSrc)<img src="{{ $projectImageSrc }}" alt="" loading="lazy">@else<span aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>@endif
                        </div>
                        <div class="project-entry__copy"><h2>{{ $project->title }}</h2><p>{{ $project->year ?: 'Selected work' }} <span aria-hidden="true">·</span> Project</p>
                            <ul class="project-entry__tags" aria-label="Technologies">@foreach ($projectTags->take(3) as $tag)<li>{{ $tag }}</li>@endforeach</ul>
                        </div>
                        <span class="project-entry__arrow" aria-hidden="true">↗</span>
                    </article>
                @empty
                    <div class="empty-page"><h2>No projects yet</h2><p>New projects are on the way.</p></div>
                @endforelse
            </div>
            <div class="archive-empty" data-project-empty hidden><h2>No projects match those filters</h2><p>Try a different search or technology.</p><button type="button" data-project-clear>Clear filters</button></div>
        </section>
    </div>
</div>

<dialog class="project-dialog" data-project-dialog aria-labelledby="project-dialog-title">
    <button class="project-dialog__close" type="button" data-project-close aria-label="Close project details">×</button>
    <div class="project-dialog__image" data-project-dialog-image hidden><img alt="" data-project-dialog-img></div>
    <div class="project-dialog__body"><p class="section-label" data-project-dialog-meta></p><h2 id="project-dialog-title" data-project-dialog-title></h2><p class="project-dialog__description" data-project-dialog-description></p><ul class="project-dialog__tags" data-project-dialog-tags aria-label="Technologies used"></ul><div class="project-dialog__actions"><a class="pill-button pill-button--berry" data-project-dialog-live target="_blank" rel="noopener noreferrer" hidden>View live project <span aria-hidden="true">↗</span></a><a class="pill-button pill-button--glass" data-project-dialog-feedback>Send feedback <span aria-hidden="true">↗</span></a></div></div>
</dialog>

<script>
(() => {
    const browser = document.querySelector('[data-project-browser]');
    const dialog = document.querySelector('[data-project-dialog]');
    if (!browser || !dialog) return;
    const list = browser.querySelector('.project-list');
    const cards = Array.from(list.querySelectorAll('[data-project-card]'));
    const search = browser.querySelector('[data-project-search]');
    const technology = browser.querySelector('[data-project-filter]');
    const sort = browser.querySelector('[data-project-sort]');
    const counter = browser.querySelector('[data-project-results]');
    const empty = browser.querySelector('[data-project-empty]');
    const clearButtons = Array.from(browser.querySelectorAll('[data-project-clear]'));
    const clearTop = browser.querySelector('.archive-clear');
    const viewButtons = Array.from(browser.querySelectorAll('[data-project-view]'));
    const normalize = value => value.trim().toLocaleLowerCase();

    const render = () => {
        const query = normalize(search.value);
        const selected = normalize(technology.value);
        const ordered = [...cards].sort((a, b) => {
            const yearDiff = (Number(a.dataset.projectYear) || 0) - (Number(b.dataset.projectYear) || 0);
            const titleDiff = a.dataset.projectTitle.localeCompare(b.dataset.projectTitle, undefined, { sensitivity: 'base' });
            if (sort.value === 'oldest') return yearDiff || titleDiff;
            if (sort.value === 'title-asc') return titleDiff;
            if (sort.value === 'title-desc') return -titleDiff;
            return -yearDiff || titleDiff;
        });
        ordered.forEach(card => {
            const terms = card.dataset.projectTech.split('|').map(normalize);
            const matches = (!query || normalize(card.textContent).includes(query)) && (!selected || terms.includes(selected));
            card.hidden = !matches; list.append(card);
        });
        const shown = ordered.filter(card => !card.hidden).length;
        counter.textContent = 'Showing ' + shown + ' of ' + cards.length + ' ' + (cards.length === 1 ? 'project' : 'projects');
        empty.hidden = shown > 0 || cards.length === 0;
        clearTop.hidden = !query && !selected && sort.value === 'newest';
    };
    const clearAll = () => { search.value = ''; technology.value = ''; sort.value = 'newest'; render(); search.focus(); };
    search.addEventListener('input', render); technology.addEventListener('change', render); sort.addEventListener('change', render);
    clearButtons.forEach(button => button.addEventListener('click', clearAll));
    viewButtons.forEach(button => button.addEventListener('click', () => {
        list.dataset.view = button.dataset.projectView; viewButtons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    }));

    const closeButton = dialog.querySelector('[data-project-close]');
    const title = dialog.querySelector('[data-project-dialog-title]');
    const meta = dialog.querySelector('[data-project-dialog-meta]');
    const description = dialog.querySelector('[data-project-dialog-description]');
    const tags = dialog.querySelector('[data-project-dialog-tags]');
    const imageWrap = dialog.querySelector('[data-project-dialog-image]');
    const image = dialog.querySelector('[data-project-dialog-img]');
    const live = dialog.querySelector('[data-project-dialog-live]');
    const feedback = dialog.querySelector('[data-project-dialog-feedback]');
    const feedbackEmail = @json($feedbackEmail ?? '');
    let opener = null;
    const openProject = card => {
        opener = card; title.textContent = card.dataset.projectTitle;
        meta.textContent = (card.dataset.projectYear || 'Selected work') + ' · Project';
        description.textContent = card.dataset.projectDescription; tags.replaceChildren();
        card.dataset.projectTech.split('|').filter(Boolean).forEach(label => { const item = document.createElement('li'); item.textContent = label.trim(); tags.append(item); });
        if (card.dataset.projectImage) { image.src = card.dataset.projectImage; image.alt = 'Preview of ' + card.dataset.projectTitle; imageWrap.hidden = false; }
        else { image.removeAttribute('src'); imageWrap.hidden = true; }
        if (card.dataset.projectLive) { live.href = card.dataset.projectLive; live.hidden = false; } else { live.removeAttribute('href'); live.hidden = true; }
        const subject = encodeURIComponent('Project feedback: ' + card.dataset.projectTitle);
        const body = encodeURIComponent('Hi Kendra,\n\nI have feedback or suggestions for “' + card.dataset.projectTitle + '”:\n\n');
        feedback.href = 'mailto:' + feedbackEmail + '?subject=' + subject + '&body=' + body;
        dialog.showModal(); closeButton.focus();
    };
    cards.forEach(card => {
        card.addEventListener('click', () => openProject(card));
        card.addEventListener('keydown', event => { if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openProject(card); } });
    });
    closeButton.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
    dialog.addEventListener('close', () => opener?.focus());
    render();
})();
</script>
@endsection
