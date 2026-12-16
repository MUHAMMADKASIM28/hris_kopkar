@props([
    'perPage' => 10,
    'searchPlaceholder' => 'Cari...',
    'filters' => [],
])

@php
    $uniqueId = 'dt-' . uniqid();
@endphp

<style>
    [data-dt-wrapper] table > thead { background-color: #0b5e35; }
    [data-dt-wrapper] table > thead > tr { background-color: transparent; border-bottom: 0; }
    [data-dt-wrapper] table > thead > tr > th {
        color: #ffffff;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.05em;
        padding-top: 14px;
        padding-bottom: 14px;
        transition: background-color 0.2s ease;
    }

    /* Header Sortable */
    [data-dt-wrapper] th.sortable {
        cursor: pointer;
        user-select: none;
    }
    [data-dt-wrapper] th.sortable:hover {
        background-color: #094d2b !important;
    }
    [data-dt-wrapper] th.sortable .sort-icon {
        opacity: 0.4;
        font-size: 14px;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }
    [data-dt-wrapper] th.sortable:hover .sort-icon {
        opacity: 1;
    }
    [data-dt-wrapper] th.sort-asc .sort-icon,
    [data-dt-wrapper] th.sort-desc .sort-icon {
        opacity: 1;
        color: #a7f3d0;
    }
    [data-dt-wrapper] th.sort-asc .sort-icon { transform: rotate(0deg); }
    [data-dt-wrapper] th.sort-desc .sort-icon { transform: rotate(180deg); }

    [data-dt-reset] { transition: all 0.15s ease; }
    [data-dt-reset]:active { transform: scale(0.95); }
</style>

<div class="space-y-3" data-dt-wrapper="{{ $uniqueId }}" data-dt-per-page="{{ $perPage }}">
    {{-- FILTER BAR --}}
    <div class="flex flex-wrap items-center gap-3 bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <div class="flex-1 min-w-[240px]">
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                <input type="text" data-dt-search="{{ $uniqueId }}" placeholder="{{ $searchPlaceholder }}" class="w-full h-10 pl-10 pr-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:border-[#0b5e35] outline-none text-sm">
            </div>
        </div>

        @foreach($filters as $filter)
            <div class="min-w-[170px]">
                <x-select :data-dt-filter="$uniqueId" :data-dt-field="$filter['field']" :placeholder="$filter['placeholder'] ?? 'Semua'" :options="$filter['options']" />
            </div>
        @endforeach

        <button type="button" data-dt-reset="{{ $uniqueId }}" class="hidden h-10 px-4 inline-flex items-center gap-1.5 text-sm font-bold text-white bg-red-500 hover:bg-red-600 rounded-lg shadow-sm">
            <span class="material-symbols-outlined text-[16px]">close</span> Reset
        </button>
    </div>

    {{-- TABLE --}}
    <div class="rounded-md border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                {{ $header }}
                <tbody data-dt-body="{{ $uniqueId }}" class="[&_tr:last-child]:border-0">
                    {{ $slot }}
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div data-dt-pagination="{{ $uniqueId }}" class="px-5 py-4 border-t border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Menampilkan <span class="font-bold text-slate-800" data-dt-from="{{ $uniqueId }}">0</span> - <span class="font-bold text-slate-800" data-dt-to="{{ $uniqueId }}">0</span> dari <span class="font-bold text-slate-800" data-dt-total="{{ $uniqueId }}">0</span> data
            </div>
            <div class="flex items-center gap-1" data-dt-buttons="{{ $uniqueId }}"></div>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-dt-body]').forEach(function(body) {
        initDataTable(body.dataset.dtBody);
    });

    function initDataTable(id) {
        const body      = document.querySelector('[data-dt-body="' + id + '"]');
        const fromEl    = document.querySelector('[data-dt-from="' + id + '"]');
        const toEl      = document.querySelector('[data-dt-to="' + id + '"]');
        const totalEl   = document.querySelector('[data-dt-total="' + id + '"]');
        const buttonsEl = document.querySelector('[data-dt-buttons="' + id + '"]');
        const searchEl  = document.querySelector('[data-dt-search="' + id + '"]');
        const resetBtn  = document.querySelector('[data-dt-reset="' + id + '"]');
        const wrapper   = document.querySelector('[data-dt-wrapper="' + id + '"]');
        const table     = body.closest('table');
        const theadRow  = table.querySelector('thead tr');

        if (!body || !searchEl) return;

        const perPage = parseInt(wrapper?.dataset.dtPerPage) || 10;
        let allRows = Array.from(body.querySelectorAll('tr')).filter(row => row.dataset.empty !== 'true');

        if (allRows.length === 0) return;

        // Siapkan baris kosong untuk search
        const emptyRow = document.createElement('tr');
        emptyRow.dataset.empty = 'true';
        emptyRow.style.display = 'none';
        emptyRow.innerHTML = `
            <td colspan="99" class="py-12 text-center">
                <div class="flex flex-col items-center justify-center text-slate-400">
                    <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mb-3 border border-slate-200">
                        <span class="material-symbols-outlined text-3xl text-slate-300">search_off</span>
                    </div>
                    <p class="text-sm font-bold text-slate-700">Data tidak ditemukan</p>
                    <p class="text-xs mt-1 text-slate-500">Coba ubah kata kunci pencarian atau filter Anda.</p>
                </div>
            </td>
        `;

        // ==========================================
        // LOGIKA SORTING
        // ==========================================
        let currentSortCol = -1;
        let currentSortDir = 'asc';

        if (theadRow) {
            const ths = Array.from(theadRow.querySelectorAll('th'));
            
            ths.forEach((th, index) => {
                if (th.textContent.trim().toLowerCase() === 'aksi' || index === ths.length - 1) return;

                th.classList.add('sortable');
                const originalText = th.innerHTML;
                
                // Simpan teks asli dan tambahkan ikon
                th.innerHTML = `
                    <div class="flex items-center gap-1">
                        <span>${originalText}</span>
                        <span class="material-symbols-outlined sort-icon">arrow_downward</span>
                    </div>
                `;

                th.addEventListener('click', function() {
                    ths.forEach(header => header.classList.remove('sort-asc', 'sort-desc'));

                    if (currentSortCol === index) {
                        currentSortDir = currentSortDir === 'asc' ? 'desc' : 'asc';
                    } else {
                        currentSortCol = index;
                        currentSortDir = 'asc';
                    }
                    th.classList.add('sort-' + currentSortDir);

                    allRows.sort((a, b) => {
                        // MENGGUNAKAN textContent (Jauh lebih cepat dari innerText)
                        let valA = a.children[index].textContent.trim();
                        let valB = b.children[index].textContent.trim();

                        let numA = parseFloat(valA.replace(/[^0-9.-]+/g,""));
                        let numB = parseFloat(valB.replace(/[^0-9.-]+/g,""));

                        if (!isNaN(numA) && !isNaN(numB)) {
                            return currentSortDir === 'asc' ? numA - numB : numB - numA;
                        }

                        return currentSortDir === 'asc' 
                            ? valA.localeCompare(valB) 
                            : valB.localeCompare(valA);
                    });

                    currentPage = 1;
                    render();
                });
            });
        }

        let currentPage = 1;
        let searchQuery = '';
        let activeFilters = {};

        function getFilteredRows() {
            return allRows.filter(function(row) {
                if (searchQuery) {
                    // MENGGUNAKAN textContent
                    const text = row.textContent.toLowerCase();
                    if (!text.includes(searchQuery)) return false;
                }
                for (const [field, value] of Object.entries(activeFilters)) {
                    if (!value) continue;
                    if (row.dataset[field] !== value) return false;
                }
                return true;
            });
        }

        function render() {
            const filteredRows = getFilteredRows();
            const total = filteredRows.length;
            const totalPages = Math.ceil(total / perPage) || 1;

            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const start = (currentPage - 1) * perPage;
            const end = Math.min(start + perPage, total);

            // ==========================================
            // OPTIMASI DOM (Mencegah loading lambat)
            // ==========================================
            // 1. Buat DocumentFragment (wadah tak terlihat di memori)
            const fragment = document.createDocumentFragment();
            
            // 2. Ambil baris yang akan ditampilkan dan masukkan ke fragment
            filteredRows.slice(start, end).forEach(r => {
                r.style.display = '';
                fragment.appendChild(r); // Memindahkan node di memori (Sangat Cepat)
            });

            // 3. Kosongkan tabel saat ini
            body.innerHTML = '';

            // 4. Masukkan semua baris sekaligus ke layar (Hanya 1x Reflow)
            body.appendChild(fragment);

            // 5. Tampilkan empty state jika kosong
            if (total === 0) {
                emptyRow.style.display = '';
                body.appendChild(emptyRow);
            }

            if (fromEl) fromEl.textContent = total > 0 ? start + 1 : 0;
            if (toEl) toEl.textContent = end;
            if (totalEl) totalEl.textContent = total;

            renderPagination(totalPages);

            const hasFilter = searchQuery || Object.values(activeFilters).some(v => v);
            if (resetBtn) resetBtn.classList.toggle('hidden', !hasFilter);
        }

        function renderPagination(totalPages) {
            if (!buttonsEl) return;
            buttonsEl.innerHTML = '';
            if (totalPages <= 1) return;

            const btnBase = 'h-8 min-w-[32px] px-3 inline-flex items-center justify-center rounded-md text-xs font-medium transition-colors border';

            const prevBtn = document.createElement('button');
            prevBtn.type = 'button';
            prevBtn.className = btnBase + ' border-slate-200 bg-white text-slate-600 hover:bg-slate-100 ' + (currentPage === 1 ? 'opacity-50 cursor-not-allowed' : '');
            prevBtn.disabled = currentPage === 1;
            prevBtn.innerHTML = '<span class="material-symbols-outlined text-[16px]">chevron_left</span>';
            prevBtn.addEventListener('click', function() {
                if (currentPage > 1) { currentPage--; render(); }
            });
            buttonsEl.appendChild(prevBtn);

            let startPage = Math.max(1, currentPage - 2);
            let endPage = Math.min(totalPages, startPage + 4);
            if (endPage - startPage < 4) startPage = Math.max(1, endPage - 4);

            for (let i = startPage; i <= endPage; i++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                const isActive = i === currentPage;
                btn.className = 'h-8 min-w-[32px] px-3 inline-flex items-center justify-center rounded-md text-xs font-medium transition-colors border ' +
                    (isActive ? 'bg-[#0b5e35] text-white border-[#0b5e35]' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-100');
                btn.textContent = i;
                btn.addEventListener('click', function() {
                    currentPage = i;
                    render();
                });
                buttonsEl.appendChild(btn);
            }

            const nextBtn = document.createElement('button');
            nextBtn.type = 'button';
            nextBtn.className = btnBase + ' border-slate-200 bg-white text-slate-600 hover:bg-slate-100 ' + (currentPage === totalPages ? 'opacity-50 cursor-not-allowed' : '');
            nextBtn.disabled = currentPage === totalPages;
            nextBtn.innerHTML = '<span class="material-symbols-outlined text-[16px]">chevron_right</span>';
            nextBtn.addEventListener('click', function() {
                if (currentPage < totalPages) { currentPage++; render(); }
            });
            buttonsEl.appendChild(nextBtn);
        }

        searchEl.addEventListener('input', function() {
            searchQuery = this.value.toLowerCase().trim();
            currentPage = 1;
            render();
        });

        document.querySelectorAll('[data-dt-filter="' + id + '"]').forEach(function(el) {
            el.addEventListener('change', function() {
                activeFilters[this.dataset.dtField] = this.value;
                currentPage = 1;
                render();
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                searchEl.value = '';
                searchQuery = '';
                activeFilters = {};
                document.querySelectorAll('[data-dt-filter="' + id + '"]').forEach(s => s.value = '');
                currentPage = 1;
                render();
            });
        }

        render();
    }
});
</script>
@endpush
@endonce