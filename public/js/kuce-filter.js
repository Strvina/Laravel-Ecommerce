document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('filterForm');
    const grid = document.getElementById('kuceGrid');
    const loader = document.getElementById('loader');

    function loadResults(url, push = true, demoDelay = 0) {
        // Prikazi loader i zamagli grid
        if (loader) loader.classList.remove('hidden');
        grid.classList.add('blur-sm', 'pointer-events-none');

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                grid.innerHTML = html;
                if (push) history.pushState({}, '', url);
            })
            .catch(err => {
                console.error(err);
                alert('Greška pri učitavanju.');
            })
            .finally(() => {
                // Delay da se animacija vidi
                setTimeout(() => {
                    if (loader) loader.classList.add('hidden');
                    grid.classList.remove('blur-sm', 'pointer-events-none');
                }, demoDelay);
            });
    }

    const fetchResults = debounce(() => {
        const params = new URLSearchParams(new FormData(form));
        params.delete('page'); // reset pagination
        const url = `/kuces/filter?${params.toString()}`;
        loadResults(url, true, 0); //demo loader za testiranje
    }, 300);

    form.addEventListener('input', fetchResults);
    form.addEventListener('change', fetchResults);

    form.addEventListener('submit', e => {
        e.preventDefault();
        fetchResults();
    });

    // AJAX PAGINATION
    grid.addEventListener('click', e => {
        const link = e.target.closest('.pagination a');
        if (!link) return;
        e.preventDefault();
        loadResults(link.href, true, 1500);
    });

    // BACK / FORWARD
    window.addEventListener('popstate', () => {
        loadResults(window.location.href, false, 0);
    });

    // RESET FILTERS
    const resetBtn = document.getElementById('resetFilters');
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            form.reset();
            fetchResults();
        });
    }
});
