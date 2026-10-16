{{--
    Reusable Data Table Filter Component
    — Tanpa tombol Filter (auto-submit)
--}}

@props([
    'action',
    'filters' => [],
    'method' => 'GET',
    'liveSearch' => true,
    'containerId' => 'data-table-container',
])

@php
    $hasActiveFilter = false;
    foreach ($filters as $f) {
        if (request($f['name'])) {
            $hasActiveFilter = true;
            break;
        }
    }
@endphp

<form method="{{ $method }}" action="{{ $action }}" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4" id="filter-form">
    <div class="flex flex-wrap items-center gap-3">

        @foreach($filters as $filter)
            @php
                $type        = $filter['type'] ?? 'search';
                $name        = $filter['name'];
                $placeholder = $filter['placeholder'] ?? 'Pilih...';
                $value       = $filter['value'] ?? request($name, '');
                $class       = $filter['class'] ?? null;
            @endphp

            @if($type === 'search')
                <div class="{{ $class ?? 'flex-1 min-w-[240px]' }}">
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] pointer-events-none">search</span>
                        <input type="text"
                            name="{{ $name }}"
                            value="{{ $value }}"
                            placeholder="{{ $placeholder }}"
                            data-live-search="{{ $liveSearch ? 'true' : 'false' }}"
                            class="search-input w-full h-10 pl-10 pr-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:border-[#0b5e35] outline-none text-sm transition-all">
                        <span class="search-loading absolute right-3 top-1/2 -translate-y-1/2 hidden">
                            <span class="inline-block w-4 h-4 border-2 border-slate-300 border-t-[#0b5e35] rounded-full animate-spin"></span>
                        </span>
                    </div>
                </div>

            @elseif($type === 'select')
                <div class="{{ $class ?? 'min-w-[170px]' }}">
                    <select name="{{ $name }}"
                        data-auto-submit="true"
                        class="select-modern w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:border-[#0b5e35] outline-none text-sm bg-white">
                        <option value="">{{ $placeholder }}</option>
                        @foreach($filter['options'] as $optValue => $optLabel)
                            <option value="{{ $optValue }}" {{ (string) $value === (string) $optValue ? 'selected' : '' }}>
                                {{ $optLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

            @elseif($type === 'date')
                <div class="{{ $class ?? 'min-w-[160px]' }}">
                    <input type="date" name="{{ $name }}" value="{{ $value }}" data-auto-submit="true"
                        class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:border-[#0b5e35] outline-none text-sm">
                </div>

            @elseif($type === 'month')
                <div class="{{ $class ?? 'min-w-[160px]' }}">
                    <input type="month" name="{{ $name }}" value="{{ $value }}" data-auto-submit="true"
                        class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:border-[#0b5e35] outline-none text-sm">
                </div>
            @endif
        @endforeach

        {{-- Tombol Reset (hanya muncul kalau ada filter aktif) --}}
        @if($hasActiveFilter)
            <a href="{{ $action }}"
               data-reset-filter="true"
               class="h-10 px-4 inline-flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors shrink-0">
                <span class="material-symbols-outlined text-[16px]">close</span>
                Reset
            </a>
        @endif
    </div>
</form>

@once
@push('scripts')
<script>
(function() {
    const DEBOUNCE_DELAY = 500;
    const filterForm = document.getElementById('filter-form');
    const CONTAINER_ID = '{{ $containerId }}';

    if (!filterForm) return;

    let debounceTimer;
    let currentController = null;

    function getContainer() {
        return document.getElementById(CONTAINER_ID);
    }

    function fetchTable(url) {
        const container = getContainer();
        if (!container) return;

        if (currentController) currentController.abort();
        currentController = new AbortController();

        container.style.opacity = '0.5';
        container.style.pointerEvents = 'none';

        fetch(url, {
            headers: { 'X-Partial': 'true', 'X-Requested-With': 'XMLHttpRequest' },
            signal: currentController.signal,
        })
        .then(res => res.ok ? res.text() : Promise.reject('Network error'))
        .then(html => {
            container.innerHTML = html;
            container.style.opacity = '1';
            container.style.pointerEvents = 'auto';
        })
        .catch(err => {
            if (err.name !== 'AbortError') {
                console.error('AJAX Error:', err);
                const c = getContainer();
                if (c) {
                    c.style.opacity = '1';
                    c.style.pointerEvents = 'auto';
                }
            }
        });
    }

    function updateUrl(url) {
        history.pushState({ url }, '', url);
    }

    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const params = new URLSearchParams(new FormData(filterForm));
        const url = filterForm.action + (params.toString() ? '?' + params.toString() : '');
        fetchTable(url);
        updateUrl(url);
    });

    // ==========================================
    // FIX: Inisialisasi semua listener setelah
    // DOM siap — sebelumnya querySelector dipanggil
    // langsung sehingga elemen belum ada di DOM.
    // ==========================================
    function initListeners() {
        // Live search dengan debounce
        document.querySelectorAll('.search-input[data-live-search="true"]').forEach(function(input) {
            input.addEventListener('input', function() {
                const loading = this.closest('.relative')?.querySelector('.search-loading');
                clearTimeout(debounceTimer);
                if (loading) loading.classList.remove('hidden');

                debounceTimer = setTimeout(function() {
                    if (loading) loading.classList.add('hidden');
                    filterForm.dispatchEvent(new Event('submit'));
                }, DEBOUNCE_DELAY);
            });

            // Enter langsung trigger (tanpa debounce)
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(debounceTimer);
                    filterForm.dispatchEvent(new Event('submit'));
                }
            });
        });

        // Select & date auto-submit saat berubah
        filterForm.querySelectorAll('select[data-auto-submit="true"], input[data-auto-submit="true"]').forEach(function(el) {
            el.addEventListener('change', function() {
                filterForm.dispatchEvent(new Event('submit'));
            });
        });

        // Reset filter
        document.querySelectorAll('a[data-reset-filter="true"]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                filterForm.querySelectorAll('input[name="q"]').forEach(el => el.value = '');
                filterForm.querySelectorAll('select').forEach(el => el.value = '');
                const url = filterForm.action;
                fetchTable(url);
                updateUrl(url);
            });
        });

        // Fokus ke searchbar jika ada value
        const searchInput = document.querySelector('.search-input');
        if (searchInput && searchInput.value.length > 0) {
            searchInput.focus();
            searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
        }
    }

    // Container pagination links (delegated)
    document.addEventListener('click', function(e) {
        const container = getContainer();
        if (!container) return;
        const link = e.target.closest('a[href]');
        if (link && container.contains(link) && !link.dataset.resetFilter && link.href.includes('page=')) {
            e.preventDefault();
            fetchTable(link.href);
            updateUrl(link.href);
        }
    });

    window.addEventListener('popstate', function(e) {
        if (e.state && e.state.url) {
            fetchTable(e.state.url);
        } else {
            fetchTable(window.location.href);
        }
    });

    // Jalankan segera jika DOM sudah siap, atau tunggu DOMContentLoaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initListeners);
    } else {
        initListeners();
    }
})();
</script>
@endpush
@endonce