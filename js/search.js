const filterForm = document.getElementById('storyFiltersForm');

if (filterForm) {
    const selects = filterForm.querySelectorAll('select');
    selects.forEach(select => {
        select.addEventListener('change', () => {
            filterForm.requestSubmit();
        });
    });

    const searchInput = filterForm.querySelector('input[type="search"]');
    if (searchInput) {
        let hadValue = searchInput.value.trim() !== '';
        searchInput.addEventListener('search', () => {
            const current = searchInput.value.trim();
            if (current === '' && hadValue) {
                filterForm.requestSubmit();
            }
            hadValue = current !== '';
        });
    }
}
