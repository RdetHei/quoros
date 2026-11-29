{{-- Kartu penjelasan kata kunci (glossary).
     Muncul saat pembaca mengklik kata yang sudah ditandai penulis di chapter.
     Data penjelasan dibaca dari window.quorosKeywords (di-set oleh halaman chapter). --}}
<style>
    .reader-keyword {
        color: #c7a64a;
        border-bottom: 1px dashed rgba(199, 166, 74, 0.65);
        cursor: pointer;
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .reader-keyword:hover,
    .reader-keyword.is-active {
        color: #e6cf80;
        border-bottom-color: #e6cf80;
    }

    #keyword-card {
        position: fixed;
        z-index: 9999;
        width: 20rem;
        max-width: calc(100vw - 24px);
        max-height: calc(100vh - 24px);
        overflow-y: auto;
        background: #17171a;
        border: 1px solid rgba(199, 166, 74, 0.35);
        border-radius: 1rem;
        padding: 1rem 1.1rem;
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.55);
        color: #e8e5dd;
    }

    #keyword-card .keyword-card-head {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    #keyword-card .keyword-card-term {
        font-weight: 700;
        font-size: 0.95rem;
        color: #c7a64a;
        letter-spacing: 0.01em;
    }

    #keyword-card .keyword-card-body {
        font-size: 0.8rem;
        line-height: 1.55;
        color: #cfcbc0;
        white-space: pre-line;
        margin: 0;
    }
</style>

<div id="keyword-card" style="display:none;" role="dialog" aria-label="Penjelasan kata kunci">
    <div class="keyword-card-head">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" style="color:#c7a64a;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
        <span data-kw-term class="keyword-card-term"></span>
    </div>
    <p data-kw-body class="keyword-card-body"></p>
</div>

<script>
(function () {
    if (window.__quorosKeywordCardInit) return;
    window.__quorosKeywordCardInit = true;

    function start() {
        var card = document.getElementById('keyword-card');
        if (!card) return;

        var termEl = card.querySelector('[data-kw-term]');
        var bodyEl = card.querySelector('[data-kw-body]');
        var active = null;

        // Posisikan card agar selalu berada di dalam viewport.
        function position(el) {
            var rect = el.getBoundingClientRect();
            var cw = card.offsetWidth || 320;
            var ch = card.offsetHeight || 160;
            var pad = 12;
            var vw = window.innerWidth;
            var vh = window.innerHeight;

            var left = rect.left + rect.width / 2 - cw / 2;
            var top = rect.bottom + 8;
            if (top + ch + pad > vh) top = rect.top - ch - 8;

            card.style.left = Math.max(pad, Math.min(left, vw - cw - pad)) + 'px';
            card.style.top = Math.max(pad, Math.min(top, vh - ch - pad)) + 'px';
        }

        function hide() {
            card.style.display = 'none';
            if (active) active.classList.remove('is-active');
            active = null;
        }

        function show(el) {
            var id = el.getAttribute('data-keyword-id');
            var map = window.quorosKeywords || {};
            var entry = map[id] || map[String(id)];
            var term = (entry && entry.term) || (el.textContent || '').trim();
            var definition = (entry && entry.definition) || 'Belum ada penjelasan untuk kata kunci ini.';

            termEl.textContent = term;
            bodyEl.textContent = definition;

            if (active) active.classList.remove('is-active');
            card.style.display = 'block';
            active = el;
            el.classList.add('is-active');
            position(el);
        }

        document.addEventListener('click', function (e) {
            var kw = e.target && e.target.closest ? e.target.closest('.reader-keyword') : null;
            if (kw) {
                e.preventDefault();
                if (active === kw && card.style.display === 'block') {
                    hide();
                } else {
                    show(kw);
                }
                return;
            }
            if (card.style.display === 'block' && e.target && e.target.closest && !e.target.closest('#keyword-card')) {
                hide();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') hide();
        });

        window.addEventListener('resize', function () { if (active) position(active); }, { passive: true });
        window.addEventListener('scroll', function () { if (active) position(active); }, { passive: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
</script>
