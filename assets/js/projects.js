document.addEventListener('DOMContentLoaded', () => {
    const cards = [...document.querySelectorAll('[data-project-card]')];
    const search = document.getElementById('projectSearch');
    const roleFilter = document.getElementById('projectRoleFilter');
    const projectType = document.getElementById('projectTypeFilter');
    const empty = document.getElementById('projectsNoResults');
    const applyFilters = () => {
        const query = (search?.value || '').trim().toLowerCase();
        const activeRole = roleFilter?.value || 'all';
        const activeType = projectType?.value || 'all';
        let visible = 0;
        cards.forEach(card => {
            const matchesRole = activeRole === 'all' || card.dataset.category === activeRole;
            const matchesType = activeType === 'all' || card.dataset.projectType === activeType;
            const matchesSearch = !query || (card.dataset.search || '').includes(query);
            card.hidden = !(matchesRole && matchesType && matchesSearch);
            if (!card.hidden) visible++;
        });
        if (empty) empty.hidden = visible !== 0;
    };

    const updateTypeOptions = () => {
        if (!projectType) return;
        const activeRole = roleFilter?.value || 'all';
        const availableCounts = new Map();
        cards.forEach(card => {
            if (activeRole === 'all' || card.dataset.category === activeRole) {
                const type = card.dataset.projectType;
                availableCounts.set(type, (availableCounts.get(type) || 0) + 1);
            }
        });
        [...projectType.options].forEach(option => {
            if (option.value === 'all') {
                option.textContent = `All project types (${[...availableCounts.values()].reduce((sum, count) => sum + count, 0)})`;
                option.disabled = false;
                option.hidden = false;
                return;
            }
            const count = availableCounts.get(option.value) || 0;
            option.textContent = `${option.dataset.label} (${count})`;
            option.disabled = count === 0;
            option.hidden = count === 0;
        });
        const selectedOption = projectType.selectedOptions[0];
        if (selectedOption?.disabled) projectType.value = 'all';
    };

    roleFilter?.addEventListener('change', () => {
        updateTypeOptions();
        applyFilters();
    });
    projectType?.addEventListener('change', applyFilters);
    search?.addEventListener('input', applyFilters);
    updateTypeOptions();
    applyFilters();
});
