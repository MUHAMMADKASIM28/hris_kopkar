@props([
    'excelRoute',
    'pdfRoute'
])

<div class="flex flex-wrap items-center gap-2">
    <a href="{{ $excelRoute }}" 
       class="ui-btn ui-btn--success flex-1 sm:flex-none">
        <span class="material-symbols-outlined text-[18px]">table_view</span> Excel
    </a>
    <a href="{{ $pdfRoute }}" 
       class="ui-btn ui-btn--danger flex-1 sm:flex-none">
        <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span> PDF
    </a>
</div>