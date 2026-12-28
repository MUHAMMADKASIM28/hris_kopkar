{{-- Komponen Skeleton Screen --}}
<div id="global-skeleton" class="fixed inset-0 z-[99999] bg-slate-50 flex">
    
    {{-- Skeleton Sidebar --}}
    <div class="hidden lg:flex flex-col w-64 bg-[#063826] h-full p-4 gap-4">
        <div class="h-12 w-full bg-[#0b4d2c] rounded-lg animate-pulse mb-4"></div>
        <div class="h-8 w-3/4 bg-[#0b4d2c] rounded animate-pulse mt-4"></div>
        <div class="h-8 w-full bg-[#0b4d2c] rounded animate-pulse"></div>
        <div class="h-8 w-full bg-[#0b4d2c] rounded animate-pulse"></div>
        <div class="h-8 w-5/6 bg-[#0b4d2c] rounded animate-pulse"></div>
    </div>

    {{-- Skeleton Konten Utama --}}
    <div class="flex-1 flex flex-col h-full">
        
        {{-- Skeleton Header --}}
        <div class="h-14 sm:h-16 w-full bg-white border-b border-slate-200 px-3 sm:px-6 flex items-center justify-between gap-3 shrink-0">
            <div class="h-6 w-32 sm:w-48 max-w-[65%] bg-slate-200 rounded animate-pulse"></div>
            <div class="h-8 w-8 bg-slate-200 rounded-full animate-pulse"></div>
        </div>

        {{-- Skeleton Body --}}
        <div class="p-3 sm:p-4 lg:p-6 flex flex-col gap-4 sm:gap-6 min-w-0 overflow-y-auto overflow-x-hidden">
            
            {{-- Skeleton Judul Halaman --}}
            <div class="flex flex-col gap-2">
                <div class="h-8 w-40 sm:w-64 max-w-full bg-slate-300 rounded animate-pulse"></div>
                <div class="h-4 w-56 sm:w-96 max-w-full bg-slate-200 rounded animate-pulse"></div>
            </div>

            {{-- Skeleton Cards (4 Kotak) --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4">
                <div class="h-24 sm:h-32 min-w-0 bg-white rounded-xl border border-slate-200 p-3 sm:p-4 shadow-sm">
                    <div class="h-4 w-16 sm:w-24 max-w-full bg-slate-200 rounded animate-pulse mb-4"></div>
                    <div class="h-7 sm:h-8 w-16 bg-slate-300 rounded animate-pulse"></div>
                </div>
                <div class="h-24 sm:h-32 min-w-0 bg-white rounded-xl border border-slate-200 p-3 sm:p-4 shadow-sm">
                    <div class="h-4 w-16 sm:w-24 max-w-full bg-slate-200 rounded animate-pulse mb-3 sm:mb-4"></div>
                    <div class="h-7 sm:h-8 w-16 bg-slate-300 rounded animate-pulse"></div>
                </div>
                <div class="h-24 sm:h-32 min-w-0 bg-white rounded-xl border border-slate-200 p-3 sm:p-4 shadow-sm">
                    <div class="h-4 w-16 sm:w-24 max-w-full bg-slate-200 rounded animate-pulse mb-3 sm:mb-4"></div>
                    <div class="h-7 sm:h-8 w-16 bg-slate-300 rounded animate-pulse"></div>
                </div>
                <div class="h-24 sm:h-32 min-w-0 bg-white rounded-xl border border-slate-200 p-3 sm:p-4 shadow-sm">
                    <div class="h-4 w-16 sm:w-24 max-w-full bg-slate-200 rounded animate-pulse mb-3 sm:mb-4"></div>
                    <div class="h-7 sm:h-8 w-16 bg-slate-300 rounded animate-pulse"></div>
                </div>
            </div>

            {{-- Skeleton Tabel --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-3 sm:p-4 flex flex-col gap-3 sm:gap-4 min-w-0">
                <div class="h-10 w-full bg-slate-200 rounded animate-pulse"></div>
                <div class="h-10 sm:h-12 w-full bg-slate-100 rounded animate-pulse"></div>
                <div class="h-12 w-full bg-slate-100 rounded animate-pulse"></div>
                <div class="h-12 w-full bg-slate-100 rounded animate-pulse"></div>
                <div class="h-12 w-full bg-slate-100 rounded animate-pulse"></div>
                <div class="h-12 w-full bg-slate-100 rounded animate-pulse"></div>
            </div>

        </div>
    </div>
</div>