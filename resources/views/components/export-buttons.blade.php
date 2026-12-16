@props([
    'excelRoute',
    'pdfRoute'
])

<div class="flex items-center gap-2">
    <a href="{{ $excelRoute }}" 
       class="h-10 px-4 inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 text-sm font-bold transition-colors">
        <span class="material-symbols-outlined text-[18px]">table_view</span> Excel
    </a>
    <a href="{{ $pdfRoute }}" 
       class="h-10 px-4 inline-flex items-center gap-1.5 rounded-lg bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 text-sm font-bold transition-colors">
        <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span> PDF
    </a>
</div>