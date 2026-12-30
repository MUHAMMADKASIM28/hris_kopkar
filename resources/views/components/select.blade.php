@props([
    'placeholder' => 'Pilih...',
    'options' => [],
])

@php
    $uid = 'cs-' . \Illuminate\Support\Str::random(8);

    $normalized = [];
    if (!empty($options)) {
        $options = $options instanceof \Illuminate\Support\Collection ? $options->toArray() : $options;
        $first = reset($options);
        $isList = array_is_list($options);

        foreach ($options as $k => $v) {
            if (is_array($v) && array_key_exists('value', $v)) {
                $normalized[] = ['value' => (string) ($v['value'] ?? ''), 'label' => (string) ($v['label'] ?? '')];
            } elseif ($isList) {
                // List of labels: submit the actual label, not its numeric array index.
                $normalized[] = ['value' => (string) $v, 'label' => (string) $v];
            } else {
                // Associative map: keys are submitted values and values are labels.
                $normalized[] = ['value' => (string) $k, 'label' => (string) $v];
            }
        }
    }

    $selectedValue = (string) ($attributes->get('value') ?? '');
    $wrapperClass  = $attributes->get('class', '');
    $nativeAttrs   = $attributes->except(['value', 'class']);
@endphp

<div class="custom-select relative w-full {{ $wrapperClass }}" data-select-wrapper="{{ $uid }}">
    {{-- Native select: hidden, tetap dipakai untuk form & JS filter --}}
    <select {{ $nativeAttrs }} class="sr-only" data-select-native>
        <option value="">{{ $placeholder }}</option>
        @foreach($normalized as $opt)
            <option value="{{ $opt['value'] }}" @selected($selectedValue === $opt['value'])>
                {{ $opt['label'] }}
            </option>
        @endforeach
    </select>

    {{-- Trigger --}}
    <button type="button" data-select-trigger
        class="ui-control ui-select-trigger w-full h-10 px-3 text-sm bg-white hover:border-slate-400 disabled:opacity-60 disabled:bg-slate-50 disabled:cursor-not-allowed">
        <span data-select-value class="truncate text-slate-400">{{ $placeholder }}</span>
        <span class="material-symbols-outlined text-slate-400 text-[18px] transition-transform duration-150"
              data-select-arrow>expand_more</span>
    </button>

    {{-- Dropdown panel (fixed supaya tidak ke-clip modal overflow) --}}
    <div data-select-content
        class="ui-select-panel hidden fixed z-[9999] max-h-64 overflow-y-auto p-1">
        <div class="py-1">
            @forelse($normalized as $opt)
                <button type="button" data-select-item data-value="{{ $opt['value'] }}"
                    class="w-full text-left px-3 py-2 text-sm rounded-md hover:bg-slate-100 focus:bg-slate-100 outline-none flex items-center justify-between gap-2">
                    <span class="truncate" data-select-label>{{ $opt['label'] }}</span>
                    <span class="material-symbols-outlined text-[16px] text-[#0b5e35] hidden"
                          data-select-check>check</span>
                </button>
            @empty
                <div class="px-3 py-2 text-sm text-slate-500 text-center">Tidak ada pilihan</div>
            @endforelse
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
(function () {
    if (window.__customSelectInit) return;
    window.__customSelectInit = true;

    function initSelect(wrapper) {
        if (wrapper.dataset.selectInit) {
            if (typeof wrapper.__refreshSelect === 'function') {
                wrapper.__refreshSelect();
            }
            return;
        }
        wrapper.dataset.selectInit = '1';

        const native    = wrapper.querySelector('[data-select-native]');
        const trigger   = wrapper.querySelector('[data-select-trigger]');
        const content   = wrapper.querySelector('[data-select-content]');
        const valueSpan = wrapper.querySelector('[data-select-value]');
        const arrow     = wrapper.querySelector('[data-select-arrow]');
        const placeholder = native.options[0]?.textContent?.trim() || 'Pilih...';

        wrapper.__refreshSelect = function() {
            content.innerHTML = ''; 
            let html = '<div class="py-1">';
            let hasOptions = false;

            Array.from(native.options).forEach(opt => {
                if (opt.value === '') return; 
                hasOptions = true;
                html += `
                    <button type="button" data-select-item data-value="${opt.value}"
                        class="w-full text-left px-3 py-2 text-sm rounded-md hover:bg-slate-100 focus:bg-slate-100 outline-none flex items-center justify-between gap-2">
                        <span class="truncate" data-select-label>${opt.textContent}</span>
                        <span class="material-symbols-outlined text-[16px] text-[#0b5e35] hidden"
                              data-select-check>check</span>
                    </button>
                `;
            });

            if (!hasOptions) {
                html += `<div class="px-3 py-2 text-sm text-slate-500 text-center">Tidak ada pilihan</div>`;
            }
            html += '</div>';
            content.innerHTML = html;

            // Pasang event listener ke setiap pilihan
            content.querySelectorAll('[data-select-item]').forEach(item => {
                item.addEventListener('click', function (e) {
                    e.stopPropagation();
                    native.value = item.dataset.value; 
                    closeDropdown();
                    native.dispatchEvent(new Event('change', { bubbles: true }));
                });
            });

            syncUI();
        };

        function syncUI() {
            const val = native.value;
            let label = placeholder, found = false;
            content.querySelectorAll('[data-select-item]').forEach(function (item) {
                const check = item.querySelector('[data-select-check]');
                if (item.dataset.value === val) {
                    label = (item.querySelector('[data-select-label]')?.textContent || '').trim();
                    check?.classList.remove('hidden');
                    found = true;
                } else {
                    check?.classList.add('hidden');
                }
            });
            valueSpan.textContent = label;
            valueSpan.classList.toggle('text-slate-400', !found);
            valueSpan.classList.toggle('text-slate-900', found);
            trigger.disabled = native.disabled;
        }

        function openDropdown() {
            document.querySelectorAll('[data-select-wrapper][data-select-open]').forEach(function (w) {
                if (w !== wrapper) {
                    w.querySelector('[data-select-content]')?.classList.add('hidden');
                    w.dataset.selectOpen = '';
                    const a = w.querySelector('[data-select-arrow]');
                    if (a) a.style.transform = '';
                }
            });
            const rect = trigger.getBoundingClientRect();
            const viewportPadding = 8;
            const gap = 4;
            const panelWidth = Math.min(rect.width, window.innerWidth - (viewportPadding * 2));
            const panelLeft = Math.max(viewportPadding, Math.min(rect.left, window.innerWidth - panelWidth - viewportPadding));
            const spaceBelow = window.innerHeight - rect.bottom - viewportPadding - gap;
            const spaceAbove = rect.top - viewportPadding - gap;
            const openAbove = spaceBelow < 180 && spaceAbove > spaceBelow;
            const availableHeight = Math.max(120, Math.min(256, openAbove ? spaceAbove : spaceBelow));
            content.style.top = openAbove
                ? Math.max(viewportPadding, rect.top - Math.min(content.scrollHeight, availableHeight) - gap) + 'px'
                : (rect.bottom + gap) + 'px';
            content.style.left = panelLeft + 'px';
            content.style.minWidth = panelWidth + 'px';
            content.style.maxWidth = 'calc(100vw - 16px)';
            content.style.maxHeight = availableHeight + 'px';
            content.classList.remove('hidden');
            wrapper.dataset.selectOpen = '1';
            if (arrow) arrow.style.transform = 'rotate(180deg)';
        }

        function closeDropdown() {
            content.classList.add('hidden');
            wrapper.dataset.selectOpen = '';
            if (arrow) arrow.style.transform = '';
        }

        trigger.addEventListener('click', function (e) {
            e.stopPropagation();
            wrapper.dataset.selectOpen ? closeDropdown() : openDropdown();
        });

        native.addEventListener('change', syncUI);

        try {
            const desc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
            if (desc && desc.set) {
                Object.defineProperty(native, 'value', {
                    configurable: true,
                    get: function () { return desc.get.call(this); },
                    set: function (v) { desc.set.call(this, v); syncUI(); }
                });
            }
        } catch (e) { /* fallback */ }

        // KUNCI PERBAIKAN: Panggil __refreshSelect agar event listener terpasang saat pertama kali load
        wrapper.__refreshSelect();
    }

    function initAll() {
        document.querySelectorAll('[data-select-wrapper]').forEach(initSelect);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
    window.initCustomSelects = initAll;

    document.addEventListener('click', function (e) {
        document.querySelectorAll('[data-select-wrapper][data-select-open]').forEach(function (w) {
            if (!w.contains(e.target)) {
                w.querySelector('[data-select-content]')?.classList.add('hidden');
                w.dataset.selectOpen = '';
                const a = w.querySelector('[data-select-arrow]');
                if (a) a.style.transform = '';
            }
        });
    });

    function closeAll(e) {
        document.querySelectorAll('[data-select-wrapper][data-select-open]').forEach(function (w) {
            const content = w.querySelector('[data-select-content]');
            if (content && (content === e?.target || content.contains(e?.target))) return;
            content?.classList.add('hidden');
            w.dataset.selectOpen = '';
            const a = w.querySelector('[data-select-arrow]');
            if (a) a.style.transform = '';
        });
    }
    window.addEventListener('scroll', closeAll, true);
    window.addEventListener('resize', closeAll);
})();
</script>
@endpush
@endonce