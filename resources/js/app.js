import { createApp } from 'vue';
import RoomSearch from './components/RoomSearch.vue';

function applyRoomTableFilter({ query, status }) {
    const rows = document.querySelectorAll('#rooms-table tbody tr[data-room-status]');
    if (!rows.length) return;

    let visibleCount = 0;

    rows.forEach((row) => {
        const rowStatus = (row.getAttribute('data-room-status') || '').toLowerCase();
        const rowSearch = (row.getAttribute('data-room-search') || '').toLowerCase();

        const matchesStatus = status === 'all' || rowStatus === status;
        const matchesQuery = !query || rowSearch.includes(query);
        const isVisible = matchesStatus && matchesQuery;

        row.style.display = isVisible ? '' : 'none';
        if (isVisible) visibleCount++;
    });

    const emptyRow = document.getElementById('rooms-filter-empty');
    if (emptyRow) {
        emptyRow.classList.toggle('hidden', visibleCount > 0);
    }
}

const searchMount = document.getElementById('vue-room-search');
if (searchMount) {
    const app = createApp(RoomSearch, {
        onFilterChange: applyRoomTableFilter,
    });
    app.mount(searchMount);
}