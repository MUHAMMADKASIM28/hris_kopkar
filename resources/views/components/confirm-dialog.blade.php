{{-- Global Confirm Dialog --}}
<div id="global-confirm-modal" class="opacity-0 pointer-events-none fixed inset-0 z-[9999] flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden transform scale-95 transition-transform duration-300" id="global-confirm-box">
        
        <div class="p-6 text-center">
            {{-- Ikon (Akan berubah warna sesuai tipe) --}}
            <div id="global-confirm-icon-bg" class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 border-[6px]">
                <span id="global-confirm-icon" class="material-symbols-outlined text-3xl">help</span>
            </div>

            {{-- Teks --}}
            <h3 id="global-confirm-title" class="font-['Plus_Jakarta_Sans'] font-bold text-xl text-slate-900 mb-2">Konfirmasi</h3>
            <p id="global-confirm-message" class="text-sm text-slate-500 mb-6">Apakah Anda yakin?</p>
            
            {{-- Tombol --}}
            <div class="flex items-center justify-center gap-3">
                <button type="button" onclick="closeConfirm()" class="px-4 py-2.5 w-full rounded-lg bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 transition-colors">
                    Batal
                </button>
                <button type="button" id="global-confirm-btn" onclick="executeConfirm()" class="px-4 py-2.5 w-full rounded-lg text-white font-bold shadow-md transition-colors">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        const modal = document.getElementById('global-confirm-modal');
        const box = document.getElementById('global-confirm-box');
        const btn = document.getElementById('global-confirm-btn');
        const titleEl = document.getElementById('global-confirm-title');
        const msgEl = document.getElementById('global-confirm-message');
        const iconBg = document.getElementById('global-confirm-icon-bg');
        const iconEl = document.getElementById('global-confirm-icon');

        let confirmCallback = null;

        window.showConfirm = function(options) {
            // options: { title, message, type, confirmText, onConfirm }
            const type = options.type || 'warning';
            
            // Set Teks
            titleEl.textContent = options.title || 'Konfirmasi';
            const isPermanentDelete = /permanen/i.test(options.title || '');
            let message = options.message || 'Apakah Anda yakin ingin melanjutkan?';

            // Hapus dari daftar aktif berarti soft delete: data masuk Tempat Sampah.
            if (type === 'danger' && !isPermanentDelete) {
                message = message
                    .replace(/Tindakan ini tidak dapat dibatalkan\.?/gi, '')
                    .replace(/Data yang dihapus permanen tidak dapat dikembalikan\.?/gi, '');
                message += '<br><br><span class="font-semibold text-red-700">Data ini akan dipindahkan ke Tempat Sampah dan masih dapat dipulihkan.</span>';
            }

            msgEl.innerHTML = message;
            btn.textContent = (type === 'danger' && !isPermanentDelete)
                ? 'Ya, Pindahkan ke Tempat Sampah'
                : (options.confirmText || 'Ya, Lanjutkan');
            confirmCallback = options.onConfirm;

            // Set Gaya berdasarkan Tipe
            let colorClass = '';
            if (type === 'danger') {
                iconBg.className = 'w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 border-[6px] bg-red-50 border-red-100 text-red-600';
                btn.className = 'px-4 py-2.5 w-full rounded-lg bg-red-600 hover:bg-red-700 text-white font-bold shadow-md transition-colors';
                iconEl.textContent = 'delete_forever';
            } else if (type === 'success') {
                iconBg.className = 'w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 border-[6px] bg-emerald-50 border-emerald-100 text-emerald-600';
                btn.className = 'px-4 py-2.5 w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-md transition-colors';
                iconEl.textContent = 'check_circle';
            } else {
                // Default Warning
                iconBg.className = 'w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 border-[6px] bg-amber-50 border-amber-100 text-amber-600';
                btn.className = 'px-4 py-2.5 w-full rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-bold shadow-md transition-colors';
                iconEl.textContent = 'warning';
            }

            // Tampilkan Modal
            modal.classList.remove('opacity-0', 'pointer-events-none');
            box.classList.remove('scale-95');
            box.classList.add('scale-100');
        };

        window.closeConfirm = function() {
            modal.classList.add('opacity-0', 'pointer-events-none');
            box.classList.remove('scale-100');
            box.classList.add('scale-95');
            confirmCallback = null; // Reset
        };

        window.executeConfirm = function() {
            if (typeof confirmCallback === 'function') {
                confirmCallback();
            }
            closeConfirm();
        };

        // Klik di luar kotak untuk menutup
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeConfirm();
        });

        // Tekan ESC untuk menutup
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !modal.classList.contains('pointer-events-none')) {
                closeConfirm();
            }
        });

        // ========================================================
        // OTOMATISASI UNTUK FORM
        // Jika form memiliki atribut `data-confirm`, form akan dicegat
        // ========================================================
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form.dataset.confirm && form.dataset.confirmed !== 'true') {
                e.preventDefault();
                
                window.showConfirm({
                    title: form.dataset.confirmTitle || 'Konfirmasi',
                    message: form.dataset.confirm,
                    type: form.dataset.confirmType || 'warning',
                    confirmText: form.dataset.confirmText || 'Ya, Lanjutkan',
                    onConfirm: function() {
                        form.dataset.confirmed = 'true';
                        if (e.submitter && e.submitter.form === form) {
                            form.requestSubmit(e.submitter); // Pertahankan tombol aksi yang dipilih.
                        } else {
                            form.requestSubmit(); // Memicu submit ulang (bypass pengecekan)
                        }
                        setTimeout(() => delete form.dataset.confirmed, 1000);
                    }
                });
            }
        });
    })();
</script>