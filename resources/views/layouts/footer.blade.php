<!-- Footer -->
<footer class="portfolio-footer py-5 mt-5" id="contact">
    <div class="container">
        <div class="row g-4">
            <!-- About Section -->
            <div class="col-lg-4" data-aos="fade-up">
                <h5 class="mb-3 gradient-text">About This Portfolio</h5>
                @if($profile && $profile->bio)
                    <p class="mb-3 text-light">{{ $profile->bio }}</p>
                @endif
                <div class="social-links">
                    @if($contact)
                        @if($contact->github_url)
                            <a href="{{ $contact->github_url }}" class="text-light me-3" target="_blank" rel="noopener noreferrer" aria-label="GitHub profile">
                                <i class="fab fa-github fa-lg" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if($contact->linkedin_url)
                            <a href="{{ $contact->linkedin_url }}" class="text-light me-3" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn profile">
                                <i class="fab fa-linkedin fa-lg" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if($contact->instagram_url)
                            <a href="{{ $contact->instagram_url }}" class="text-light me-3" target="_blank" rel="noopener noreferrer" aria-label="Instagram profile">
                                <i class="fab fa-instagram fa-lg" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if($contact->website_url)
                            <a href="{{ $contact->website_url }}" class="text-light me-3" target="_blank" rel="noopener noreferrer" aria-label="Personal website">
                                <i class="fas fa-globe fa-lg" aria-hidden="true"></i>
                            </a>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <h5 class="mb-3 gradient-text">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="/" class="text-light text-decoration-none hover-link">
                            <i class="fas fa-home me-2"></i>Home
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="/projects" class="text-light text-decoration-none hover-link">
                            <i class="fas fa-briefcase me-2"></i>Projects
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="/experiences" class="text-light text-decoration-none hover-link">
                            <i class="fas fa-building me-2"></i>Experience
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="/skills" class="text-light text-decoration-none hover-link">
                            <i class="fas fa-code me-2"></i>Skills
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="/educations" class="text-light text-decoration-none hover-link">
                            <i class="fas fa-graduation-cap me-2"></i>Education
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="/contacts" class="text-light text-decoration-none hover-link">
                            <i class="fas fa-envelope me-2"></i>Contact
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <h5 class="mb-3 gradient-text">Get In Touch</h5>
                @if($contact)
                    <div class="contact-info">
                        @if($contact->email)
                            <p class="mb-2 text-light">
                                <i class="fas fa-envelope me-2 text-pink"></i>
                                <a href="mailto:{{ $contact->email }}" class="text-muted text-decoration-none">{{ $contact->email }}</a>
                            </p>
                        @endif
                        @if($contact->phone)
                            <p class="mb-2 text-light">
                                <i class="fas fa-phone me-2 text-pink"></i>
                                <a href="tel:{{ $contact->phone }}" class="text-light text-decoration-none">{{ $contact->phone }}</a>
                            </p>
                        @endif
                        @if($contact->city || $contact->country)
                            <p class="mb-2 text-light">
                                <i class="fas fa-map-marker-alt me-2 text-pink"></i>
                                {{ $contact->city }}@if($contact->city && $contact->country),@endif {{ $contact->country }}
                            </p>
                        @endif
                    </div>
                @else
                    <p class="text-light">Contact information will be displayed here.</p>
                @endif
            </div>
        </div>

        <!-- Copyright -->
        <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
        <div class="text-center">
            <p class="mb-0 text-light">
                &copy; {{ date('Y') }}
                @if($profile)
                    {{ $profile->full_name }}
                @else
                    Portfolio
                @endif
                . Built with <i class="fas fa-heart text-danger"></i> using Laravel & Bootstrap.
            </p>
        </div>
    </div>
</footer>

@if (filled(config('services.rag.api_key')))
    <button class="portfolio-assistant-toggle" id="portfolioAssistantToggle" type="button"
        aria-haspopup="dialog" aria-controls="portfolioAssistantDialog" aria-expanded="false">
        <i class="fas fa-wand-magic-sparkles" aria-hidden="true"></i>
        <span>Ask my portfolio</span>
    </button>

    <dialog class="portfolio-assistant-dialog" id="portfolioAssistantDialog" aria-labelledby="portfolioAssistantTitle">
        <div class="portfolio-assistant-heading">
            <div>
                <h2 id="portfolioAssistantTitle">Ask about my experience</h2>
                <p>Answers are grounded in the projects and résumé information on this site.</p>
            </div>
            <button class="portfolio-assistant-close" id="portfolioAssistantClose" type="button" aria-label="Close assistant">&times;</button>
        </div>
        <form id="portfolioAssistantForm">
            <label for="portfolioAssistantQuestion">Your question</label>
            <textarea id="portfolioAssistantQuestion" name="question" rows="3" maxlength="500" required
                placeholder="For example, what did I build during my internship?"></textarea>
            <button class="portfolio-assistant-submit" type="submit">Ask</button>
        </form>
        <div class="portfolio-assistant-answer" id="portfolioAssistantAnswer" aria-live="polite" role="status"></div>
        <p class="portfolio-assistant-sources" id="portfolioAssistantSources"></p>
    </dialog>

    <script>
        (() => {
            const toggle = document.getElementById('portfolioAssistantToggle');
            const dialog = document.getElementById('portfolioAssistantDialog');
            const close = document.getElementById('portfolioAssistantClose');
            const form = document.getElementById('portfolioAssistantForm');
            const question = document.getElementById('portfolioAssistantQuestion');
            const answer = document.getElementById('portfolioAssistantAnswer');
            const sources = document.getElementById('portfolioAssistantSources');
            const submit = form.querySelector('[type="submit"]');

            toggle.addEventListener('click', () => {
                dialog.showModal();
                toggle.setAttribute('aria-expanded', 'true');
                question.focus();
            });

            close.addEventListener('click', () => {
                dialog.close();
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            });

            dialog.addEventListener('close', () => toggle.setAttribute('aria-expanded', 'false'));

            form.addEventListener('submit', async event => {
                event.preventDefault();
                answer.textContent = 'Looking through the portfolio…';
                sources.textContent = '';
                submit.disabled = true;

                try {
                    const response = await fetch('/api/ask', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ question: question.value.trim() })
                    });
                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'The assistant is temporarily unavailable.');
                    }

                    answer.textContent = data.answer;
                    sources.textContent = data.sources.length
                        ? 'Sources: ' + data.sources.map(source => `${source.type} — ${source.title}`).join(', ')
                        : '';
                } catch (error) {
                    answer.textContent = error.message || 'The assistant is temporarily unavailable. Please try again later.';
                } finally {
                    submit.disabled = false;
                }
            });
        })();
    </script>
@endif

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 50,
        easing: 'ease-out-cubic'
    });

    // Simple scroll to top functionality
    const scrollTop = () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    };

    // Add scroll to top button if needed
    const addScrollTop = () => {
        const footer = document.querySelector('footer');
        if (!footer) return;

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.innerHTML = '<span aria-hidden="true">↑</span>';
        btn.setAttribute('aria-label', 'Back to top');
        btn.className = 'scroll-top-btn';
        btn.onclick = scrollTop;

        document.body.appendChild(btn);

        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                btn.classList.add('show');
            } else {
                btn.classList.remove('show');
            }
        });
    };

    // Initialize on load
    window.addEventListener('load', addScrollTop);
</script>

@vite('resources/js/app.js')

<style>
    .portfolio-assistant-toggle {
        position: fixed;
        right: 88px;
        bottom: 30px;
        z-index: 1001;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        border: 0;
        border-radius: 999px;
        padding: 0.8rem 1.1rem;
        color: #fff;
        background: var(--gradient-pink);
        box-shadow: var(--shadow-lg);
        font-weight: 700;
    }

    .portfolio-assistant-dialog {
        position: fixed;
        inset: auto 1rem 92px auto;
        width: min(440px, calc(100vw - 2rem));
        max-height: min(640px, calc(100dvh - 2rem));
        margin: 0;
        padding: 1.25rem;
        border: 1px solid rgba(255, 105, 180, 0.35);
        border-radius: 1.25rem;
        color: var(--color-text);
        background: #fff;
        box-shadow: 0 24px 60px rgba(30, 41, 59, 0.24);
    }

    .portfolio-assistant-dialog::backdrop {
        background: rgba(30, 41, 59, 0.32);
        backdrop-filter: blur(2px);
    }

    .portfolio-assistant-heading {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .portfolio-assistant-heading h2 {
        margin: 0 0 0.4rem;
        color: var(--color-text);
        font-size: 1.25rem;
        font-weight: 800;
    }

    .portfolio-assistant-heading p,
    .portfolio-assistant-sources {
        margin: 0;
        color: var(--color-text-muted);
        font-size: 0.85rem;
    }

    .portfolio-assistant-close {
        align-self: flex-start;
        border: 0;
        background: transparent;
        color: var(--color-text-muted);
        font-size: 1.7rem;
        line-height: 1;
    }

    .portfolio-assistant-dialog label {
        display: block;
        margin-bottom: 0.4rem;
        font-weight: 700;
    }

    .portfolio-assistant-dialog textarea {
        width: 100%;
        resize: vertical;
        border: 1px solid var(--color-gray);
        border-radius: 0.75rem;
        padding: 0.75rem;
        color: var(--color-text);
    }

    .portfolio-assistant-submit {
        margin-top: 0.65rem;
        border: 0;
        border-radius: 999px;
        padding: 0.6rem 1rem;
        color: #fff;
        background: var(--gradient-pink);
        font-weight: 700;
    }

    .portfolio-assistant-submit:disabled {
        cursor: wait;
        opacity: 0.65;
    }

    .portfolio-assistant-answer {
        margin-top: 1rem;
        white-space: pre-wrap;
    }

    .portfolio-assistant-sources {
        margin-top: 0.75rem;
    }

    @media (max-width: 767.98px), (max-width: 991.98px) and (hover: none) and (pointer: coarse) {
        .portfolio-assistant-toggle {
            right: 16px;
            bottom: calc(96px + env(safe-area-inset-bottom, 0px));
            max-width: calc(100vw - 32px);
            padding: 0.7rem 0.9rem;
        }

        .portfolio-assistant-dialog {
            inset: auto 0.5rem calc(168px + env(safe-area-inset-bottom, 0px)) auto;
        }
    }

    /* Footer Styles */
    footer {
        background: linear-gradient(135deg, #402832 0%, #2f2028 100%);
        margin-top: 5rem;
    }

    footer h5 {
        color: #fff7f8;
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 1.5rem !important;
    }

    footer p {
        line-height: 1.8;
        font-size: 0.95rem;
        color: #f8f9fa !important;
    }

    .social-links a {
        color: #ffffff;
        transition: all 0.3s ease;
        display: inline-block;
        font-size: 1.5rem;
    }

    .social-links a:hover {
        color: #ff9ac2 !important;
        transform: translateY(-3px);
    }

    .hover-link {
        transition: all 0.3s ease !important;
        position: relative;
        padding-left: 0 !important;
        color: #ffffff !important;
        font-weight: 500;
    }

    .hover-link:hover {
        color: #ff9ac2 !important;
        padding-left: 10px !important;
    }

    .contact-info a {
        color: #ffffff !important;
        transition: color 0.3s ease;
        text-decoration: none !important;
        font-weight: 500;
    }

    .contact-info a:hover {
        color: #ff9ac2 !important;
    }

    .scroll-top-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 45px;
        height: 45px;
        background: var(--gradient-pink);
        color: white;
        border: none;
        border-radius: 50%;
        font-size: 1.5rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s var(--transition-smooth);
        box-shadow: var(--shadow-lg);
        z-index: 1000;
    }

    .scroll-top-btn.show {
        opacity: 1;
        transform: translateY(0);
    }

    .scroll-top-btn:hover {
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 10px 25px -5px rgba(255, 105, 180, 0.4);
    }

    .text-pink {
        color: #ff9ac2 !important;
    }

    footer a:hover {
        color: #ff9ac2 !important;
        transition: color 0.3s ease;
    }

    @media (max-width: 767.98px), (max-width: 991.98px) and (hover: none) and (pointer: coarse) {
        .scroll-top-btn {
            bottom: calc(96px + env(safe-area-inset-bottom, 0px));
            right: auto;
            left: 16px;
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
        }

        footer .col-lg-4 {
            text-align: center;
            margin-bottom: 2rem;
        }

        footer h5 {
            font-size: 1rem;
        }

        footer p {
            font-size: 0.9rem;
        }
    }
</style>

</body>
</html>
