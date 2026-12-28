@props([
    'excelRoute',
    'pdfRoute'
])

<div class="ui-export-actions">
    <a href="{{ $excelRoute }}" 
       class="ui-btn ui-btn--success">
        <span class="material-symbols-outlined text-[18px]">table_view</span> Excel
    </a>
    <a href="{{ $pdfRoute }}" 
       class="ui-btn ui-btn--danger">
        <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span> PDF
    </a>
</div>