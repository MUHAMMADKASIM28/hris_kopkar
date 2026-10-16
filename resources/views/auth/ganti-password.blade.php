<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Wajib Ganti Sandi - HRIS Corp</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'surface-container-lowest': '#ffffff',
            'tertiary': '#194233',
            'primary': '#004424',
            'primary-container': '#0b5e35',
            'on-primary': '#ffffff',
            'tertiary-fixed': '#c0ecd7',
            'on-surface': '#0b1c30',
            'outline': '#707a70',
            'surface-container-low': '#eff4ff',
          },
          fontFamily: {
            'body-md': ['Inter', 'sans-serif'],
            'title-sm': ['Inter', 'sans-serif'],
            'headline-md': ['Plus Jakarta Sans', 'sans-serif'],
          }
        }
      }
    }
  </script>
</head>
<body class="bg-slate-100 font-body-md text-on-surface min-h-screen relative overflow-x-hidden selection:bg-[#0b5e35] selection:text-white">
  
  <!-- Background Elements -->
  <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden flex items-center justify-center">
    <div class="absolute -top-[18%] -left-[10%] w-[55vw] h-[55vw] rounded-full bg-emerald-100/40 blur-3xl"></div>
    <div class="absolute -bottom-[20%] -right-[10%] w-[50vw] h-[50vw] rounded-full bg-emerald-200/30 blur-3xl"></div>
  </div>

  <main class="relative z-10 w-full min-h-screen flex items-center justify-center p-4 sm:p-8">
    <div class="flex flex-col w-full max-w-md items-center justify-center">
      
      <div class="w-full bg-surface-container-lowest rounded-xl shadow-xl overflow-hidden border border-slate-200/60">
        
        <!-- Header -->
        <div class="relative bg-gradient-to-br from-[#063224] via-[#0b5e35] to-[#084828] px-6 py-8 text-center text-on-primary overflow-hidden">
          <div class="relative z-10 w-14 h-14 bg-white rounded-full flex items-center justify-center mx-auto mb-3.5 shadow-md">
            <span class="material-symbols-outlined text-[#0b5e35] text-3xl" style="font-variation-settings: 'FILL' 1;">key</span>
          </div>
          <h1 class="relative z-10 font-headline-md text-2xl font-bold tracking-tight text-white">Perbarui Kata Sandi</h1>
          <p class="relative z-10 font-body-md text-sm text-emerald-100 max-w-xs mx-auto mt-2 leading-relaxed">
            Demi keamanan, Anda diwajibkan mengganti kata sandi bawaan sistem sebelum dapat mengakses Dashboard.
          </p>
        </div>

        <!-- Form Section -->
        <div class="p-6 sm:p-8 space-y-5 bg-white">
          
          <!-- Notifikasi Error Validasi -->
          @if ($errors->any())
            <div class="rounded-lg bg-red-50 p-3.5 border border-red-200">
              <div class="flex items-start gap-2.5">
                <span class="material-symbols-outlined text-red-600 text-lg mt-0.5">error</span>
                <div>
                  <h4 class="font-title-sm text-sm text-red-800 font-semibold">Gagal Memperbarui Sandi</h4>
                  <ul class="text-xs text-red-600 mt-1 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              </div>
            </div>
          @endif

          <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf
            
            <!-- Input Sandi Baru -->
            <div class="space-y-1.5">
              <label class="font-title-sm text-sm text-slate-700 font-semibold" for="password">Kata Sandi Baru</label>
              <div class="relative flex items-center">
                <div class="absolute left-3.5 flex items-center pointer-events-none text-slate-400">
                  <span class="material-symbols-outlined text-lg">lock</span>
                </div>
                <input class="w-full bg-white text-slate-900 placeholder:text-slate-400 text-sm pl-11 pr-4 py-3 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0b5e35] focus:ring-2 focus:ring-[#0b5e35]/20 transition-all" id="password" name="password" type="password" required placeholder="Minimal 6 karakter">
              </div>
            </div>

            <!-- Input Konfirmasi Sandi -->
            <div class="space-y-1.5">
              <label class="font-title-sm text-sm text-slate-700 font-semibold" for="password_confirmation">Konfirmasi Sandi Baru</label>
              <div class="relative flex items-center">
                <div class="absolute left-3.5 flex items-center pointer-events-none text-slate-400">
                  <span class="material-symbols-outlined text-lg">check_circle</span>
                </div>
                <input class="w-full bg-white text-slate-900 placeholder:text-slate-400 text-sm pl-11 pr-4 py-3 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0b5e35] focus:ring-2 focus:ring-[#0b5e35]/20 transition-all" id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ketik ulang sandi baru">
              </div>
            </div>

            <!-- Tombol Submit -->
            <button class="w-full bg-[#0b5e35] hover:bg-[#084828] text-white font-semibold text-sm py-3 px-4 rounded-lg flex items-center justify-center gap-2 shadow-sm transition-all duration-200 mt-2" type="submit">
              <span>Simpan & Lanjutkan</span>
              <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </button>
          </form>

          <!-- Tombol Batal / Keluar -->
          <div class="pt-4 text-center border-t border-slate-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center gap-1.5 text-sm text-slate-500 hover:text-red-600 transition-colors font-medium">
                  <span class="material-symbols-outlined text-lg">logout</span>
                  <span>Batal dan Keluar Aplikasi</span>
                </button>
            </form>
          </div>

        </div>
      </div>
      
      <!-- Footer -->
      <footer class="mt-8 text-center">
        <p class="text-xs text-slate-500 font-medium tracking-wide">© 2026 HRIS KOPKAR</p>
      </footer>

    </div>
  </main>
</body>
</html>