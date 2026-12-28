@extends('layouts.content')
@section('title', 'Featured Projects')

@push('styles')
<style>
    /* Projects Grid */
    .projects-grid {
        display: flex;
        flex-direction: column;
        gap: 2.5rem;
        max-width: 1000px;
        margin: 0 auto;
    }

    /* Section Header */
    .section-header {
        text-align: center;
        margin-bottom: 4rem;
        animation: fadeInDown 0.6s ease;
    }

    .section-header h2 {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 1rem;
        letter-spacing: -1px;
        position: relative;
        display: inline-block;
    }

    .section-header h2::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--color-pink), #ff9acb);
        border-radius: 2px;
        animation: expandWidth 1.5s ease-in-out infinite;
    }

    .section-header p {
        font-size: 1.2rem;
        color: var(--color-text-muted);
        max-width: 600px;
        margin: 0 auto;
    }

    /* Project Card */
    .project-card {
        background: white;
        border-radius: 30px;
        overflow: hidden;
        border: 1px solid rgba(255, 105, 180, 0.1);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 30px rgba(255,105,180,0.05);
        position: relative;
        animation: fadeInUp 0.6s ease;
        animation-fill-mode: both;
    }

    .project-card:nth-child(1) { animation-delay: 0.1s; }
    .project-card:nth-child(2) { animation-delay: 0.2s; }
    .project-card:nth-child(3) { animation-delay: 0.3s; }
    .project-card:nth-child(4) { animation-delay: 0.4s; }
    .project-card:nth-child(5) { animation-delay: 0.5s; }

    .project-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--color-pink), #ff9acb, var(--color-pink));
        transform: translateX(-100%);
        transition: transform 0.6s ease;
    }

    .project-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: var(--color-pink);
        box-shadow: 0 30px 50px rgba(255,105,180,0.15);
    }

    .project-card:hover::before {
        transform: translateX(0);
    }

    .project-content {
        display: flex;
        align-items: center;
        padding: 2.5rem;
        gap: 2.5rem;
        position: relative;
        z-index: 1;
    }

    /* Project Image */
    .project-image {
        flex-shrink: 0;
        width: 200px;
        height: 200px;
        border-radius: 20px;
        overflow: hidden;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border: 2px solid transparent;
        transition: all 0.4s ease;
        position: relative;
    }

    .project-image::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255,105,180,0.2), transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: 1;
    }

    .project-card:hover .project-image {
        border-color: var(--color-pink);
        transform: rotate(2deg) scale(1.05);
    }

    .project-card:hover .project-image::before {
        opacity: 1;
    }

    .project-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .project-card:hover .project-image img {
        transform: scale(1.1);
    }

    /* Project Info */
    .project-info {
        flex: 1;
    }

    .project-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .project-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--color-text);
        margin: 0;
        letter-spacing: -0.5px;
        position: relative;
        display: inline-block;
    }

    .project-title::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--color-pink), #ff9acb);
        transition: width 0.3s ease;
    }

    .project-card:hover .project-title::after {
        width: 100%;
    }

    .project-year {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--color-pink);
        background: rgba(255, 105, 180, 0.1);
        padding: 0.5rem 1.2rem;
        border-radius: 50px;
        border: 1px solid rgba(255, 105, 180, 0.2);
        backdrop-filter: blur(5px);
        transition: all 0.3s ease;
    }

    .project-card:hover .project-year {
        background: var(--color-pink);
        color: white;
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(255,105,180,0.3);
    }

    .project-description {
        color: var(--color-text-muted);
        font-size: 1rem;
        line-height: 1.8;
        margin-bottom: 1.5rem;
        padding-right: 1rem;
    }

    /* Tech Stack */
    .tech-stack-label {
        color: var(--color-pink);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        margin: 0 0 0.55rem;
        text-transform: uppercase;
    }

    .tech-stack {
        display: flex;
        flex-wrap: wrap;
        gap: 0.8rem;
    }

    .tech-tag {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--color-pink);
        background: rgba(255, 105, 180, 0.08);
        padding: 0.4rem 1rem;
        border-radius: 50px;
        border: 1px solid rgba(255, 105, 180, 0.15);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .tech-tag::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,105,180,0.2);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .tech-tag:hover {
        background: var(--color-pink);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255,105,180,0.3);
    }

    .tech-tag:hover::before {
        width: 200px;
        height: 200px;
    }

    .project-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .project-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        min-height: 44px;
        padding: 0.65rem 1.15rem;
        border: 1px solid var(--color-pink);
        border-radius: 999px;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .project-action-primary {
        background: var(--color-pink);
        color: #fff;
    }

    .project-action-primary:hover,
    .project-action-primary:focus-visible {
        background: #e94b98;
        border-color: #e94b98;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(255, 105, 180, 0.25);
    }

    .project-action-feedback {
        background: #fff;
        color: var(--color-pink);
    }

    .project-action-feedback:hover,
    .project-action-feedback:focus-visible {
        background: rgba(255, 105, 180, 0.08);
        color: #e94b98;
        transform: translateY(-2px);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        background: linear-gradient(135deg, white, #fafafa);
        border-radius: 30px;
        border: 1px solid rgba(255,105,180,0.1);
        animation: fadeInUp 0.6s ease;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--color-pink);
        opacity: 0.3;
        margin-bottom: 1.5rem;
        animation: bounce 2s ease-in-out infinite;
    }

    .empty-state h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        background: linear-gradient(90deg, var(--color-pink), #ff9acb);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .empty-state p {
        color: var(--color-text-muted);
        font-size: 1.1rem;
    }

    /* Animations */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes expandWidth {
        0% { width: 40px; opacity: 0.5; }
        50% { width: 120px; opacity: 1; }
        100% { width: 40px; opacity: 0.5; }
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .section-header h2 {
            font-size: 2.5rem;
        }

        .project-content {
            flex-direction: column;
            align-items: stretch;
            padding: 1.8rem;
            gap: 1.5rem;
        }

        .project-info {
            width: 100%;
            min-width: 0;
        }

        .project-image {
            width: 100%;
            height: 220px;
        }

        .project-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .project-title {
            font-size: 1.5rem;
        }
    }

    /* Hover effect for cards */
    .project-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 50% 50%, rgba(255,105,180,0.1), transparent 70%);
        opacity: 0;
        transition: opacity 0.5s ease;
        pointer-events: none;
    }

    .project-card:hover::after {
        opacity: 1;
    }
</style>
@endpush

@section('content')
@php
    $projectTechnologies = $projects
        ->flatMap(fn ($project) => explode(',', $project->tech_stack ?? ''))
        ->map(fn ($technology) => trim($technology))
        ->filter()
        ->unique(fn ($technology) => strtolower($technology))
        ->sort(fn ($left, $right) => strcasecmp($left, $right))
        ->values();
@endphp

<div class="container py-5 projects-page" data-project-browser>
    <!-- Section Header - Same spacing as other pages -->
    <div class="section-header" data-aos="fade-up">
        <p class="page-eyebrow">SELECTED WORK</p>
        <h1 class="gradient-text">Featured Projects</h1>
        <p>Open a live demo or use any project’s feedback button to email me suggestions.</p>
    </div>

    <div class="projects-toolbar">
        <div class="project-browser-controls">
            <label class="project-control project-search-control">
                <span class="project-control-label">Search projects</span>
                <span class="project-search-input-wrap">
                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" data-project-search placeholder="Try a title, tool, or keyword" autocomplete="off">
                </span>
            </label>

            <label class="project-control project-sort-control">
                <span class="project-control-label">Sort</span>
                <select data-project-sort>
                    <option value="newest">Newest first</option>
                    <option value="oldest">Oldest first</option>
                    <option value="title-asc">Title: A to Z</option>
                    <option value="title-desc">Title: Z to A</option>
                </select>
            </label>

            <div class="project-control project-view-control">
                <span class="project-control-label" id="project-view-label">Layout</span>
                <div class="project-view-toggle" role="group" aria-labelledby="project-view-label">
                    <button type="button" data-project-view="tiles" aria-pressed="true" aria-label="Show projects as tiles">
                        <i class="fas fa-grip" aria-hidden="true"></i>
                        <span>Tiles</span>
                    </button>
                    <button type="button" data-project-view="list" aria-pressed="false" aria-label="Show projects as a list">
                        <i class="fas fa-list" aria-hidden="true"></i>
                        <span>List</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="project-filter-section">
            <div class="project-filter-heading">
                <span class="project-control-label" id="project-filter-label">Filter by technology</span>
                <button class="project-clear-filters" type="button" data-project-clear hidden>Clear filters <span aria-hidden="true">×</span></button>
            </div>
            <div class="project-filter-chips" role="group" aria-labelledby="project-filter-label">
                <button class="project-filter-chip is-selected" type="button" data-project-filter="" aria-pressed="true">
                    <span>All projects</span>
                    <span class="project-filter-count">{{ $projects->count() }}</span>
                </button>
                @foreach($projectTechnologies as $technology)
                    @php
                        $technologyCount = $projects->filter(function ($project) use ($technology) {
                            return collect(explode(',', $project->tech_stack ?? ''))
                                ->contains(fn ($item) => strcasecmp(trim($item), $technology) === 0);
                        })->count();
                    @endphp
                    <button class="project-filter-chip" type="button" data-project-filter="{{ strtolower($technology) }}" aria-pressed="false">
                        <span>{{ $technology }}</span>
                        <span class="project-filter-count">{{ $technologyCount }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
    <p class="projects-results" data-project-results aria-live="polite"></p>

    <!-- Projects List -->
    <div class="projects-grid" data-view="tiles">
        @forelse($projects as $proj)
            <div class="project-card"
                 data-project-card
                 data-project-title="{{ $proj->title }}"
                 data-project-year="{{ $proj->year ?? 0 }}"
                 data-project-tech="{{ strtolower($proj->tech_stack ?? '') }}"
                 data-aos="fade-up"
                 data-aos-delay="{{ $loop->index * 100 }}">
                <div class="project-content">
                    <!-- Project Image with local asset path -->
                    <div class="project-image">
                        @if($proj->image_url)
                        <img src="{{ asset($proj->image_url) }}" alt="{{ $proj->title }}">
                        @else
                        <div role="img" aria-label="{{ $proj->title }}" style="height:100%;display:grid;place-items:center;background:linear-gradient(135deg,#fff0f6,#ffc9e2);color:var(--color-pink);font-size:3rem;"><i class="fas fa-code" aria-hidden="true"></i></div>
                        @endif
                        <div class="image-overlay"></div>
                    </div>

                    <!-- Project Info -->
                    <div class="project-info">
                        <div class="project-header">
                            <h3 class="project-title">{{ $proj->title }}</h3>
                            <span class="project-year">
                                <i class="far fa-calendar-alt me-1"></i>
                                {{ $proj->year }}
                            </span>
                        </div>
                        
                        @if($proj->description)
                            <p class="project-description">{{ $proj->description }}</p>
                        @endif

                        @if($proj->tech_stack)
                        @php
                            $stackLabel = match ($proj->title) {
                                'Salinlahi' => 'Contribution Areas',
                                'ICONCEAL' => 'Research Focus',
                                default => 'Tech Stack',
                            };
                        @endphp
                        <div class="tech-stack-group">
                            <p class="tech-stack-label">{{ $stackLabel }}</p>
                            <div class="tech-stack" aria-label="{{ $stackLabel }}">
                                @foreach(explode(',', $proj->tech_stack) as $tech)
                                    <span class="tech-tag">
                                        <i class="fas fa-circle me-1" style="font-size: 0.4rem;"></i>
                                        {{ trim($tech) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @php
                            $projectUrl = $proj->live_url;
                            if (!$projectUrl && $proj->title === 'Personal Portfolio') {
                                $projectUrl = 'https://abellana-portfolio-psi.vercel.app';
                            }
                            $liveUrlScheme = $projectUrl ? parse_url($projectUrl, PHP_URL_SCHEME) : null;
                            $hasLiveUrl = $projectUrl && in_array(strtolower((string) $liveUrlScheme), ['http', 'https'], true);
                            $feedbackSubject = rawurlencode('Feedback and suggestions: ' . $proj->title);
                            $feedbackBody = rawurlencode("Hi Kendra,\n\nI have feedback or suggestions for \"{$proj->title}\":\n\n");
                        @endphp
                        <div class="project-actions">
                            @if($hasLiveUrl)
                                <a class="project-action project-action-primary"
                                   href="{{ $projectUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="Check out {{ $proj->title }} (opens in a new tab)">
                                    <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    Check it out
                                </a>
                            @endif
                            <a class="project-action project-action-feedback"
                               href="mailto:{{ $feedbackEmail }}?subject={{ $feedbackSubject }}&amp;body={{ $feedbackBody }}"
                               aria-label="Send feedback or suggestions about {{ $proj->title }} by email">
                                <i class="fas fa-comment-dots" aria-hidden="true"></i>
                                Send feedback
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state" data-aos="fade-up">
                <i class="fas fa-laptop-code"></i>
                <h3>No Projects Yet</h3>
                <p>Check back soon for exciting updates!</p>
                <div class="mt-4">
                    <i class="fas fa-arrow-down fa-2x" style="color: var(--color-pink); opacity: 0.3; animation: bounce 2s infinite;"></i>
                </div>
            </div>
        @endforelse
    </div>
    <div class="projects-filter-empty" data-project-empty hidden>
        <h3>No projects match those filters</h3>
        <p>Try another search or technology.</p>
        <button type="button" data-project-clear>Clear filters</button>
    </div>
</div>

<script>
    (() => {
        const browser = document.querySelector('[data-project-browser]');
        if (!browser) return;

        const grid = browser.querySelector('.projects-grid');
        const cards = Array.from(grid.querySelectorAll('[data-project-card]'));
        const search = browser.querySelector('[data-project-search]');
        const filterButtons = Array.from(browser.querySelectorAll('[data-project-filter]'));
        const sort = browser.querySelector('[data-project-sort]');
        const results = browser.querySelector('[data-project-results]');
        const empty = browser.querySelector('[data-project-empty]');
        const viewButtons = Array.from(browser.querySelectorAll('[data-project-view]'));
        const clear = browser.querySelector('.project-clear-filters');
        const clearButtons = Array.from(browser.querySelectorAll('[data-project-clear]'));
        let selectedTechnology = '';
        browser.classList.add('projects-browser-ready');
        if (cards.length === 0) {
            browser.classList.add('projects-browser-empty');
            return;
        }

        const sortCards = (left, right) => {
            const leftYear = Number(left.dataset.projectYear) || 0;
            const rightYear = Number(right.dataset.projectYear) || 0;
            const titleOrder = left.dataset.projectTitle.localeCompare(right.dataset.projectTitle, undefined, { sensitivity: 'base' });

            switch (sort.value) {
                case 'oldest': return leftYear - rightYear || titleOrder;
                case 'title-asc': return titleOrder;
                case 'title-desc': return -titleOrder;
                default: return rightYear - leftYear || titleOrder;
            }
        };

        const updateProjects = () => {
            const query = search.value.trim().toLocaleLowerCase();
            const orderedCards = [...cards].sort(sortCards);

            orderedCards.forEach((card) => {
                const matchesSearch = !query || card.textContent.toLocaleLowerCase().includes(query);
                const projectTechnologies = card.dataset.projectTech.split(',').map((item) => item.trim());
                const matchesTechnology = !selectedTechnology || projectTechnologies.includes(selectedTechnology);
                card.hidden = !(matchesSearch && matchesTechnology);
                grid.append(card);
            });

            const visibleCount = orderedCards.filter((card) => !card.hidden).length;
            results.textContent = `Showing ${visibleCount} of ${cards.length} ${cards.length === 1 ? 'project' : 'projects'}`;
            empty.hidden = visibleCount !== 0 || cards.length === 0;
            clear.hidden = !query && !selectedTechnology && sort.value === 'newest';
        };

        search.addEventListener('input', updateProjects);
        sort.addEventListener('change', updateProjects);

        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                selectedTechnology = button.dataset.projectFilter;
                filterButtons.forEach((item) => {
                    const selected = item === button;
                    item.classList.toggle('is-selected', selected);
                    item.setAttribute('aria-pressed', String(selected));
                });
                updateProjects();
            });
        });

        viewButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const view = button.dataset.projectView;
                grid.dataset.view = view;
                viewButtons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
            });
        });

        const clearFilters = () => {
            search.value = '';
            sort.value = 'newest';
            selectedTechnology = '';
            filterButtons.forEach((item, index) => {
                const selected = index === 0;
                item.classList.toggle('is-selected', selected);
                item.setAttribute('aria-pressed', String(selected));
            });
            updateProjects();
            search.focus();
        };

        clearButtons.forEach((button) => button.addEventListener('click', clearFilters));

        updateProjects();
    })();
</script>

@endsection

