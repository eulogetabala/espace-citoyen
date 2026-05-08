(function () {
    var grid = document.getElementById('cese-consultations-grid');
    if (!grid) return;

    var input = document.getElementById('cese-search-input');
    var btn = document.querySelector('.cese-search-btn');
    var theme = document.getElementById('cese-theme-filter');
    var status = document.getElementById('cese-status-filter');
    var cards = grid.querySelectorAll('.cese-card');

    function normalize(s) {
        return (s || '').toLowerCase().trim();
    }

    function applyFilters() {
        var q = normalize(input ? input.value : '');
        var th = theme ? theme.value : '';
        var st = status ? status.value : '';

        cards.forEach(function (card) {
            var title = normalize(card.getAttribute('data-title'));
            var themes = normalize(card.getAttribute('data-themes'));
            var cardStatus = normalize(card.getAttribute('data-status'));

            var okText = !q || title.indexOf(q) !== -1;
            var okTheme = !th || themes.indexOf(th) !== -1;
            var okStatus = !st || cardStatus === st;

            card.classList.toggle('is-hidden', !(okText && okTheme && okStatus));
        });
    }

    if (input) input.addEventListener('input', applyFilters);
    if (btn) btn.addEventListener('click', applyFilters);
    if (theme) theme.addEventListener('change', applyFilters);
    if (status) status.addEventListener('change', applyFilters);

    grid.addEventListener('click', function (e) {
        var card = e.target.closest('.cese-card--clickable');
        if (!card || !grid.contains(card) || card.classList.contains('is-hidden')) return;
        if (e.target.closest('a')) return;
        var href = card.getAttribute('data-href');
        if (href) window.location.href = href;
    });
})();
