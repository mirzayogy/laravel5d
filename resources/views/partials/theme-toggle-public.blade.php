<button type="button" id="lk-public-theme-toggle" class="btn btn-outline-secondary lk-theme-fab rounded-circle shadow-sm"
    aria-label="Ganti mode terang atau gelap" title="Ganti mode terang atau gelap">
    <i class="bi bi-sun-fill" id="lk-theme-icon-light" aria-hidden="true"></i>
    <i class="bi bi-moon-fill d-none" id="lk-theme-icon-dark" aria-hidden="true"></i>
</button>

<script>
(() => {
    const btn = document.getElementById('lk-public-theme-toggle');
    const lightIcon = document.getElementById('lk-theme-icon-light');
    const darkIcon = document.getElementById('lk-theme-icon-dark');
    if (!btn) return;

    const sync = (theme) => {
        const isDark = theme === 'dark';
        lightIcon.classList.toggle('d-none', isDark);
        darkIcon.classList.toggle('d-none', !isDark);
        btn.setAttribute('aria-pressed', String(isDark));
    };

    sync(document.documentElement.getAttribute('data-bs-theme') || 'light');

    btn.addEventListener('click', () => {
        const current = document.documentElement.getAttribute('data-bs-theme') || 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        document.documentElement.style.colorScheme = next;
        try { localStorage.setItem('lte-theme', next); } catch {}
        sync(next);
    });
})();
</script>
