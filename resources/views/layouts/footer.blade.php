<footer class="site-footer">
    <p>© {{ date('Y') }} {{ $profile->full_name ?? 'Kendra Lynne R. Abellana' }}</p>
    <a href="#main-content">Back to top <span aria-hidden="true">↗</span></a>
</footer>

@if (filled(config('services.rag.api_key')))
    <button class="portfolio-assistant-toggle" id="portfolioAssistantToggle" type="button"
        aria-haspopup="dialog" aria-controls="portfolioAssistantDialog" aria-expanded="false">
        <i class="fas fa-wand-magic-sparkles" aria-hidden="true"></i><span>Ask my portfolio</span>
    </button>
    <dialog class="portfolio-assistant-dialog" id="portfolioAssistantDialog" aria-labelledby="portfolioAssistantTitle">
        <div class="portfolio-assistant-heading">
            <div><h2 id="portfolioAssistantTitle">Ask about my experience</h2><p>Answers are grounded in the projects and résumé information on this site.</p></div>
            <button class="portfolio-assistant-close" id="portfolioAssistantClose" type="button" aria-label="Close assistant">×</button>
        </div>
        <form id="portfolioAssistantForm">
            <label for="portfolioAssistantQuestion">Your question</label>
            <textarea id="portfolioAssistantQuestion" name="question" rows="3" maxlength="500" required placeholder="For example, what did I build during my internship?"></textarea>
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
            toggle.addEventListener('click', () => { dialog.showModal(); toggle.setAttribute('aria-expanded', 'true'); question.focus(); });
            close.addEventListener('click', () => { dialog.close(); toggle.focus(); });
            dialog.addEventListener('close', () => toggle.setAttribute('aria-expanded', 'false'));
            form.addEventListener('submit', async event => {
                event.preventDefault(); answer.textContent = 'Looking through the portfolio…'; sources.textContent = ''; submit.disabled = true;
                try {
                    const response = await fetch('/api/ask', { method: 'POST', headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify({ question: question.value.trim() }) });
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'The assistant is temporarily unavailable.');
                    answer.textContent = data.answer;
                    sources.textContent = data.sources.length ? 'Sources: ' + data.sources.map(source => `${source.type} — ${source.title}`).join(', ') : '';
                } catch (error) {
                    answer.textContent = error.message || 'The assistant is temporarily unavailable. Please try again later.';
                } finally { submit.disabled = false; }
            });
        })();
    </script>
@endif
</body>
</html>
