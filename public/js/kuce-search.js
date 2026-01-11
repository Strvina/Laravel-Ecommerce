document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('input[name="breed"]');
    const gridContainer = document.querySelector('#kuceGrid');

    const fetchResults = debounce(() => {
    const breed = searchInput.value;
    const params = new URLSearchParams({ breed });

    if (loader) loader.classList.remove('hidden');
    gridContainer.classList.add('opacity-50');

    fetch(`/kuces/search?${params.toString()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => res.text())
        .then(html => gridContainer.innerHTML = html)
        .catch(console.error)
        .finally(() => {
            if (loader) loader.classList.add('hidden');
            gridContainer.classList.remove('opacity-50');
        });
}, 300);


    searchInput.addEventListener('input', fetchResults);
});
