<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - HRIS KOPKAR</title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            heading: ['"Plus Jakarta Sans"', 'sans-serif'],
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            primary: '#0B5E35',
            'primary-dark': '#084828',
            tertiary: '#063224',
            danger: '#BE123C',
            neutralLabel: '#64748B',
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Inter', sans-serif; }
    h1, h2, h3, .font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>
<body class="min-h-screen bg-slate-100 flex flex-col justify-between items-center p-4 sm:p-6 text-slate-800 antialiased selection:bg-[#0B5E35] selection:text-white">

  <!-- Ambient subtle decorative background pattern -->
  <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
    <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-emerald-100/60 blur-3xl"></div>
    <div class="absolute top-1/2 right-0 w-[480px] h-[480px] rounded-full bg-slate-200/50 blur-3xl"></div>
    <div class="absolute -bottom-32 left-1/3 w-80 h-80 rounded-full bg-[#0B5E35]/5 blur-3xl"></div>
  </div>

  <main class="w-full max-w-md my-auto py-4">
    <div class="bg-white rounded-xl shadow-lg border border-slate-200/70 overflow-hidden transition-all duration-300 hover:shadow-xl">
      
      <!-- 1. Card Header -->
      <div class="bg-[#063224] px-8 pt-8 pb-7 text-center relative overflow-hidden">
        <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/5 rounded-full blur-xl pointer-events-none"></div>
        <div class="absolute -left-8 -bottom-8 w-32 h-32 bg-emerald-400/10 rounded-full blur-xl pointer-events-none"></div>

        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white text-[#0B5E35] shadow-md mb-4 ring-4 ring-white/10 transition-transform duration-300 hover:scale-105">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"></path>
          </svg>
        </div>

        <h1 class="text-2xl font-bold font-heading text-white tracking-tight">HRIS KOPKAR</h1>
        <p class="text-white/80 text-sm font-medium mt-1 tracking-wide">Sistem Informasi Kepegawaian</p>
      </div>

      <!-- 2. Form Section -->
      <div class="p-8 pt-7">
        
        <!-- Notifikasi Error Login -->
        @if(session('error'))
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-600 text-sm font-medium text-center">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
          @csrf
          
          <!-- Email Input -->
          <div>
            <label for="email" class="block text-sm font-medium text-[#64748B] mb-1.5">Alamat Email</label>
            <div class="relative rounded-lg shadow-sm">
              <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path>
                </svg>
              </div>
              <input type="email" name="email" id="email" required placeholder="Masukkan Email" value="{{ old('email') }}" class="block w-full pl-10 pr-3.5 py-2.5 sm:py-3 text-sm rounded-lg border border-slate-300 text-slate-900 placeholder-slate-400 bg-white transition duration-150 focus:outline-none focus:border-[#0B5E35] focus:ring-2 focus:ring-[#0B5E35]/20">
            </div>
          </div>

          <!-- Password Input -->
          <div>
            <div class="flex items-center justify-between mb-1.5">
              <label for="password" class="block text-sm font-medium text-[#64748B]">Kata Sandi</label>
            </div>
            <div class="relative rounded-lg shadow-sm">
              <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"></path>
                </svg>
              </div>
              <input type="password" name="password" id="password" required placeholder="Masukkan Password" class="block w-full pl-10 pr-10 py-2.5 sm:py-3 text-sm rounded-lg border border-slate-300 text-slate-900 placeholder-slate-400 bg-white transition duration-150 focus:outline-none focus:border-[#0B5E35] focus:ring-2 focus:ring-[#0B5E35]/20">
              <button type="button" onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors focus:outline-none">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
              </button>
            </div>
          </div>

          <!-- Remember me -->
          <div class="flex items-center justify-between pt-1">
            <div class="flex items-center">
              <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-[#0B5E35] focus:ring-[#0B5E35]">
              <label for="remember" class="ml-2 block text-xs text-[#64748B] select-none font-medium">Ingat sesi saya di perangkat ini</label>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="pt-2">
            <button type="submit" class="w-full inline-flex justify-center items-center gap-2 px-5 py-3 rounded-lg text-sm font-semibold text-white bg-[#0B5E35] hover:bg-[#084828] active:bg-[#063224] focus:outline-none focus:ring-4 focus:ring-[#0B5E35]/25 shadow-sm transition-all duration-200">
              <span>Masuk ke Portal</span>
              <svg class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"></path>
              </svg>
            </button>
          </div>

        </form>
      </div>
    </div>
  </main>

  <!-- 3. Footer -->
  <footer class="w-full pb-4 sm:pb-8 text-center">
    <p class="text-xs text-[#64748B] font-medium tracking-wide">© 2026 HRIS KOPKAR</p>
  </footer>
</body>
</html>