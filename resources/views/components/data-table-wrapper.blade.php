{{--
    Reusable Data Table Wrapper

    Pemakaian:
    <x-data-table-wrapper :paginator="$divisis">
        <table>...</table>
    </x-data-table-wrapper>
--}}

@props([
    'paginator' => null,   // Laravel paginator object
    'empty' => false,      // Jika tidak ada data
])

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    {{-- Table Content --}}
    <div class="overflow-x-auto">
        {{ $slot }}
    </div>

    {{-- Pagination --}}
    @if($paginator && $paginator->total() > 0)
        <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            {{-- Info --}}
            <div class="text-xs text-slate-500 font-medium">
                Menampilkan
                <span class="font-bold text-slate-800">{{ $paginator->firstItem() }}</span>
                –
                <span class="font-bold text-slate-800">{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-bold text-slate-800">{{ $paginator->total() }}</span>
                data
            </div>

            {{-- Pagination Links --}}
            <div>
                {{ $paginator->links() }}
            </div>
        </div>
    @endif
</div>