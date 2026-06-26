document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const statusFilter = document.getElementById('statusFilter');
    const cards = document.querySelectorAll('.medicine-card');

    if (searchInput && categoryFilter && statusFilter) {
        function filterMedicines() {
            const searchValue = searchInput.value.toLowerCase().trim();
            const categoryValue = categoryFilter.value;
            const statusValue = statusFilter.value;

            cards.forEach(card => {
                const cardName = card.getAttribute('data-name');
                const cardCategory = card.getAttribute('data-category');
                const cardStatus = card.getAttribute('data-status');

                const matchesSearch = cardName.includes(searchValue);
                const matchesCategory = (categoryValue === 'all' || cardCategory === categoryValue);
                const matchesStatus = (statusValue === 'all' || cardStatus === statusValue);

                if (matchesSearch && matchesCategory && matchesStatus) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('input', filterMedicines);
        categoryFilter.addEventListener('change', filterMedicines);
        statusFilter.addEventListener('change', filterMedicines);
    }
});

function confirmDelete(medicineName) {
    return confirm(`Diqqat! Haqiqatdan ham "${medicineName}" preparatini tizimdan butunlay o'chirmoqchimisiz?`);
}