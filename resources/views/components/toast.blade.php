{{-- ============================================================ --}}
{{-- TOAST NOTIFICATION SYSTEM                                    --}}
{{-- Auto-show dari session flash: success, error, warning, info --}}
{{-- Bisa juga trigger manual via JS: window.showToast(...)       --}}
{{-- ============================================================ --}}

<div id="toast-container"
     class="fixed top-4 right-4 z-[9999] flex flex-col gap-3 pointer-events-none max-w-md"></div>

<script>
    (function() {
        const container = document.getElementById('toast-container');
        if (!container) return;

        // ==========================================
        // CONFIG: Tipe Toast (Ditambah edit & delete)
        // ==========================================
        const toastConfig = {
            success: { // Untuk Tambah Data / Berhasil Umum
                icon: 'check_circle',
                borderColor: 'border-emerald-200',
                iconBg: 'bg-emerald-100',
                iconColor: 'text-emerald-600',
                titleColor: 'text-emerald-800',
                title: 'Berhasil Ditambahkan'
            },
            edit: { // Untuk Edit / Update Data
                icon: 'edit_square',
                borderColor: 'border-amber-200',
                iconBg: 'bg-amber-100',
                iconColor: 'text-amber-600',
                titleColor: 'text-amber-800',
                title: 'Berhasil Diperbarui'
            },
            delete: { // Untuk Hapus Data
                icon: 'delete_forever',
                borderColor: 'border-red-200',
                iconBg: 'bg-red-100',
                iconColor: 'text-red-600',
                titleColor: 'text-red-800',
                title: 'Berhasil Dihapus'
            },
            recycle: { // Untuk data yang dipindahkan ke Tempat Sampah
                icon: 'delete',
                borderColor: 'border-red-200',
                iconBg: 'bg-red-100',
                iconColor: 'text-red-600',
                titleColor: 'text-red-800',
                title: 'Dipindahkan ke Tempat Sampah'
            },
            error: { // Error Sistem
                icon: 'error',
                borderColor: 'border-red-200',
                iconBg: 'bg-red-100',
                iconColor: 'text-red-600',
                titleColor: 'text-red-800',
                title: 'Gagal'
            },
            warning: {
                icon: 'warning',
                borderColor: 'border-amber-200',
                iconBg: 'bg-amber-100',
                iconColor: 'text-amber-600',
                titleColor: 'text-amber-800',
                title: 'Perhatian'
            },
            info: {
                icon: 'info',
                borderColor: 'border-blue-200',
                iconBg: 'bg-blue-100',
                iconColor: 'text-blue-600',
                titleColor: 'text-blue-800',
                title: 'Info'
            }
        };

        // ==========================================
        // BUAT TOAST
        // ==========================================
        function createToast(type, title, description = '', duration = 5000) {
            const config = toastConfig[type] || toastConfig.info;
            const finalTitle = title || config.title;

            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto transform translate-x-full opacity-0 transition-all duration-300 ease-out';

            toast.innerHTML = `
                <div class="bg-white ${config.borderColor} border rounded-xl shadow-lg p-4 min-w-[320px] flex items-start gap-3 backdrop-blur-sm">
                    <div class="${config.iconBg} rounded-lg w-9 h-9 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined ${config.iconColor} text-[20px]">${config.icon}</span>
                    </div>
                    <div class="flex-1 min-w-0 pt-0.5">
                        <div class="font-bold ${config.titleColor} text-sm leading-tight">${finalTitle}</div>
                        ${description ? `<div class="text-xs text-slate-500 mt-1 leading-relaxed break-words">${description}</div>` : ''}
                    </div>
                    <button type="button"
                            class="text-slate-400 hover:text-slate-600 transition-colors shrink-0 -mt-1 -mr-1 p-1"
                            onclick="this.closest('.pointer-events-auto').__removeToast()">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            `;

            // Fungsi close
            toast.__removeToast = function() {
                toast.classList.remove('translate-x-0', 'opacity-100');
                toast.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            };

            container.appendChild(toast);

            // Trigger animasi masuk
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    toast.classList.remove('translate-x-full', 'opacity-0');
                    toast.classList.add('translate-x-0', 'opacity-100');
                });
            });

            // Auto dismiss
            if (duration > 0) {
                setTimeout(() => toast.__removeToast(), duration);
            }

            return toast;
        }

        // ==========================================
        // GLOBAL FUNCTION
        // ==========================================
        window.showToast = createToast;

        // ==========================================
        // AUTO-SHOW DARI SESSION FLASH (DENGAN DETEKSI OTOMATIS)
        // ==========================================
        @if(session('success'))
            (function() {
                const msg = @json(session('success'));
                let type = 'success'; // Default: Hijau (Tambah)
                
                // Deteksi otomatis kata kunci di dalam pesan controller
                if (/dipindahkan ke tempat sampah/i.test(msg)) {
                    type = 'recycle'; // Merah: bukan penambahan, tetapi masuk Tempat Sampah
                } else if (/dihapus/i.test(msg)) {
                    type = 'delete'; // Merah: penghapusan permanen / umum
                } else if (/diperbarui|direset|diubah/i.test(msg)) {
                    type = 'edit'; // Oranye
                }
                
                // Karena title-nya null, dia akan otomatis mengambil dari config
                createToast(type, null, msg);
            })();
        @endif

        @if(session('error'))
            createToast('error', 'Gagal', @json(session('error')));
        @endif

        @if(session('warning'))
            createToast('warning', 'Perhatian', @json(session('warning')));
        @endif

        @if(session('info'))
            createToast('info', 'Info', @json(session('info')));
        @endif
    })();
</script>