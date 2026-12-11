<x-guest-layout title="Masuk ke Lectura">
  <!-- Top-Left Back Navigation -->
  <a href="{{ url('/') }}"
     class="fixed top-4 left-4 lg:top-6 lg:left-6 z-20 min-h-[44px] px-3 rounded-md bg-surface border border-neutral-border font-label text-label-sm text-text-muted hover:text-on-surface inline-flex items-center gap-1.5 transition-colors duration-state-change">
    <i data-lucide="chevron-left" class="w-4 h-4 stroke-[1.5]"></i>
    <span>Kembali</span>
  </a>

  <!-- Centered Borderless Auth Column -->
  <main class="min-h-screen w-full flex flex-col items-center justify-center px-4 py-12">
    <div class="w-full max-w-sm flex flex-col items-center">

      <!-- App Mark Badge -->
      <div class="w-12 h-12 rounded-md bg-primary text-on-primary flex items-center justify-center shrink-0">
        <i data-lucide="calendar-clock" class="w-6 h-6 stroke-[1.5]"></i>
      </div>

      <!-- Header -->
      <header class="mt-6 text-center flex flex-col items-center">
        <h1 class="font-headline text-headline-lg text-on-surface">Masuk ke Lectura</h1>
        <p class="font-body text-body-md text-text-muted mt-1.5">
          Baru di Lectura?
          <a href="{{ route('register') }}" class="font-label text-label-lg text-on-surface hover:underline">Daftar gratis</a>
        </p>
      </header>

      <!-- Alert Status (Misal: Setelah Reset Password atau Gagal OAuth) -->
      @if (session('status'))
        <div class="w-full mt-6 rounded-md bg-emerald-tint border border-emerald-sage/30 px-3.5 py-2.5 font-body text-body-sm text-on-surface">
          {{ session('status') }}
        </div>
      @endif

      <!-- Login Form -->
      <form action="{{ route('login') }}" method="POST" class="w-full mt-8 flex flex-col gap-4">
        @csrf

        <!-- Email Input -->
        <div class="flex flex-col gap-1.5">
          <label for="login-email" class="font-label text-label-lg text-on-surface">Email mahasiswa</label>
          <input id="login-email"
                 name="email"
                 type="email"
                 value="{{ old('email') }}"
                 required
                 autofocus
                 autocomplete="email"
                 placeholder="nama@mahasiswa.ac.id"
                 class="min-h-[44px] w-full rounded-md bg-surface border px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0 {{ $errors->has('email') ? 'border-error' : 'border-neutral-border' }}">
          @error('email')
            <p class="font-label text-label-sm text-error">{{ $message }}</p>
          @enderror
        </div>

        <!-- Password Input -->
        <div x-data="{ showPassword: false }" class="flex flex-col gap-1.5">
          <label for="login-password" class="font-label text-label-lg text-on-surface">Kata sandi</label>
          <div class="relative flex items-center">
            <input id="login-password"
                   name="password"
                   :type="showPassword ? 'text' : 'password'"
                   required
                   autocomplete="current-password"
                   placeholder="Masukkan kata sandi"
                   class="min-h-[44px] w-full rounded-md bg-surface border pl-3.5 pr-11 py-2.5 font-body text-body-md text-on-surface placeholder:text-text-muted focus:border-primary focus:ring-0 {{ $errors->has('password') ? 'border-error' : 'border-neutral-border' }}">
            <button type="button"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    class="absolute right-0 top-0 min-w-[44px] min-h-[44px] flex items-center justify-center text-text-muted hover:text-on-surface transition-colors duration-state-change">
              <i x-show="!showPassword" data-lucide="eye" class="w-4 h-4 stroke-[1.5]"></i>
              <i x-show="showPassword" style="display: none;" data-lucide="eye-off" class="w-4 h-4 stroke-[1.5]"></i>
            </button>
          </div>
          @error('password')
            <p class="font-label text-label-sm text-error">{{ $message }}</p>
          @enderror

          <div class="flex items-center justify-between pt-0.5">
            <label class="inline-flex items-center gap-2 cursor-pointer">
              <input type="checkbox"
                     name="remember"
                     class="w-4 h-4 rounded-sm border-neutral-border text-primary focus:ring-0">
              <span class="font-label text-label-sm text-text-muted">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}" class="font-label text-label-sm text-text-muted hover:text-on-surface transition-colors duration-state-change">
                Lupa kata sandi?
              </a>
            @endif
          </div>
        </div>

        <!-- Primary Submit Button -->
        <button type="submit"
                class="min-h-[44px] w-full rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change mt-1">
          Masuk
        </button>
      </form>

      <!-- Divider & Google SSO -->
      <div class="w-full mt-4 flex flex-col">
        <div class="relative flex items-center justify-center">
          <div class="w-full border-t border-neutral-border"></div>
          <span class="absolute bg-canvas px-3 font-label text-label-sm text-text-muted whitespace-nowrap">atau</span>
        </div>

        <a href="{{ route('auth.google') }}"
           class="mt-6 min-h-[44px] w-full px-4 py-2.5 rounded-md bg-surface border border-neutral-border hover:border-primary/25 font-label text-label-lg text-on-surface flex items-center justify-center gap-2.5 transition-colors duration-state-change">
          <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" class="shrink-0">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"></path>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"></path>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"></path>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"></path>
          </svg>
          <span>Continue with Google</span>
        </a>
      </div>

      <!-- Legal Footer -->
      <footer class="mt-8 text-center max-w-xs">
        <p class="font-label text-label-sm leading-relaxed text-text-muted text-pretty">
          Dengan masuk, kamu menyetujui
          <a href="#terms" class="underline hover:text-on-surface">Ketentuan Layanan</a>
          dan
          <a href="#privacy" class="underline hover:text-on-surface">Kebijakan Privasi</a>
          Lectura
        </p>
      </footer>

    </div>
  </main>
</x-guest-layout>
