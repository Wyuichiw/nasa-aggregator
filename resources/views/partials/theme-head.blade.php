<script>
    (function () {
        var storageKey = 'nasa-aggregator-theme';
        var saved;
        try { saved = window.localStorage.getItem(storageKey); } catch (_) { saved = null; }
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        var theme = saved === 'light' || saved === 'dark' ? saved : (prefersDark ? 'dark' : 'light');

        function applyTheme(next) {
            document.documentElement.dataset.theme = next;
            document.documentElement.style.colorScheme = next;
            var meta = document.querySelector('meta[name="theme-color"]');
            if (meta) meta.content = next === 'dark' ? '#0B1020' : '#F7F8FC';
            document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
                button.setAttribute('aria-label', next === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
                button.setAttribute('title', next === 'dark' ? 'Light theme' : 'Dark theme');
                button.setAttribute('aria-pressed', next === 'dark' ? 'true' : 'false');
            });
        }
        applyTheme(theme);
        document.addEventListener('click', function (event) {
            var toggle = event.target.closest('[data-theme-toggle]');
            if (!toggle) return;
            theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            try { window.localStorage.setItem(storageKey, theme); } catch (_) { /* no storage available */ }
            applyTheme(theme);
        });
        document.addEventListener('DOMContentLoaded', function () { applyTheme(theme); });
    })();
</script>
