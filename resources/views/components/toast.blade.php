{{-- ============================================================ --}}
{{-- TOAST NOTIFICATION SYSTEM                                    --}}
{{-- Auto-show dari session flash: success, error, warning, info --}}
{{-- Bisa juga trigger manual via JS: window.showToast(...)       --}}
{{-- ============================================================ --}}

<div id="toast-container"
     class="ui-toast-container fixed top-3 right-3 z-[9999] flex flex-col gap-2 pointer-events-none max-w-md"></div>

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

            const card = document.createElement('div');
            card.className = 'bg-white ' + config.borderColor + ' border rounded-xl shadow-lg p-3 sm:p-4 w-full min-w-0 flex items-start gap-3';

            const iconWrap = document.createElement('div');
            iconWrap.className = config.iconBg + ' rounded-lg w-9 h-9 flex items-center justify-center shrink-0';
            const icon = document.createElement('span');
            icon.className = 'material-symbols-outlined ' + config.iconColor + ' text-[20px]';
            icon.textContent = config.icon;
            icon.setAttribute('aria-hidden', 'true');
            iconWrap.appendChild(icon);

            const body = document.createElement('div');
            body.className = 'flex-1 min-w-0 pt-0.5';
            const titleEl = document.createElement('div');
            titleEl.className = 'font-bold ' + config.titleColor + ' text-sm leading-tight break-words';
            titleEl.textContent = finalTitle;
            body.appendChild(titleEl);

            if (description) {
                const descriptionEl = document.createElement('div');
                descriptionEl.className = 'text-xs text-slate-500 mt-1 leading-relaxed break-words';
                descriptionEl.textContent = description;
                body.appendChild(descriptionEl);
            }

            const closeButton = document.createElement('button');
            closeButton.type = 'button';
            closeButton.className = 'text-slate-400 hover:text-slate-600 transition-colors shrink-0 -mt-1 -mr-1 p-1';
            closeButton.setAttribute('aria-label', 'Tutup notifikasi');
            closeButton.innerHTML = '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>';
            closeButton.addEventListener('click', () => toast.__removeToast());

            card.append(iconWrap, body, closeButton);
            toast.appendChild(card);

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
                
                // Tentukan jenis toast dari tindakan utama pada kalimat pertama.
                // Jangan mendeteksi kata "dihapus" pada keterangan tambahan, misalnya
                // "dokumen berhasil disimpan dan file versi sebelumnya telah dihapus".
                const actionMessage = msg.split(/[.!?\r\n]/, 1)[0].trim();
                // Prioritaskan aksi utama (edit/update) sebelum kata "dihapus"
                // yang mungkin hanya menjelaskan penghapusan file versi lama.
                if (/berhasil diperbarui|berhasil direset|berhasil diubah/i.test(actionMessage)) {
                    type = 'edit';
                } else if (/dipindahkan ke tempat sampah/i.test(actionMessage)) {
                    type = 'recycle';
                } else if (/berhasil dihapus/i.test(actionMessage)) {
                    type = 'delete';
                }                
                // Karena title-nya null, dia akan otomatis mengambil dari config
                createToast(type, null, msg);
            })();
        @endif

        @if($errors->any())
            createToast('error', 'Validasi gagal', @json(implode(' ', $errors->all())));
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