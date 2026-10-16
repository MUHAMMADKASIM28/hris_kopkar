@props([
    'paginator',
    'columns' => [],
    'empty' => 'Belum ada data.',
])

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    @foreach($columns as $col)
                        <th class="py-3 px-4 font-semibold {{ $col['align'] ?? '' }}">
                            {{ $col['label'] }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($paginator as $row)
                    <tr class="hover:bg-slate-50 transition-colors">
                        @foreach($columns as $col)
                            <td class="py-3 px-4 {{ $col['align'] ?? '' }}">
                                {!! $col['render']($row) !!}
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) }}" class="py-16 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <span class="material-symbols-outlined text-slate-300 text-5xl">folder_off</span>
                                <p class="text-sm font-medium text-slate-500">
                                    @if(request()->except(['page']))
                                        Tidak ada data yang cocok dengan filter.
                                    @else
                                        {{ $empty }}
                                    @endif
                                </p>
                                @if(count(request()->except(['page'])))
                                    <a href="{{ url()->current() }}" class="text-xs font-bold text-[#0b5e35] hover:underline mt-1">
                                        Reset Filter
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($paginator->total() > 0)
        <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Menampilkan
                <span class="font-bold text-slate-800">{{ $paginator->firstItem() }}</span>
                –
                <span class="font-bold text-slate-800">{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-bold text-slate-800">{{ $paginator->total() }}</span>
                data
            </div>
            <div>{{ $paginator->links() }}</div>
        </div>
    @endif
</div>