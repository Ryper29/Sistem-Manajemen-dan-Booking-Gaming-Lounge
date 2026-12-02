<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - RYPER_HUB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-200 min-h-dvh flex items-center justify-center p-4 sm:p-6 font-sans antialiased">

    <main class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 sm:p-8 w-full max-w-sm">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-white tracking-wider inline-block mb-1">
                RYPER<span class="text-emerald-500">_</span>HUB
            </a>
            <p class="text-zinc-400 text-sm">Buat akun customer baru</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="bg-zinc-950 border border-zinc-800 border-l-[3px] border-l-rose-500 text-rose-400 px-4 py-3 rounded-lg text-sm mb-6">
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-zinc-300 mb-2">Nama lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                    autocomplete="name" placeholder="Nama kamu"
                    class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>

            <div>
                <label for="reg-email" class="block text-sm font-medium text-zinc-300 mb-2">Email</label>
                <input type="email" name="email" id="reg-email" value="{{ old('email') }}" required
                    autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false"
                    placeholder="email@kamu.com"
                    class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>

            <div>
                <label for="reg-password" class="block text-sm font-medium text-zinc-300 mb-1">Password</label>
                <p id="password-hint" class="text-xs text-zinc-500 mb-2">Minimal 8 karakter.</p>
                <div class="relative">
                    <input type="password" name="password" id="reg-password" required minlength="8"
                        autocomplete="new-password" aria-describedby="password-hint"
                        class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg pl-3.5 pr-12 py-2.5 text-zinc-100 focus:outline-none focus:border-emerald-500 transition-colors">
                    <button type="button" tabindex="-1" data-toggle-password="reg-password" aria-pressed="false" aria-label="Tampilkan password"
                        class="absolute inset-y-0 right-0 w-11 text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 rounded-r-lg transition-colors">
                        <svg data-icon-show class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg data-icon-hide class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-zinc-300 mb-2">Konfirmasi password</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                        autocomplete="new-password"
                        class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg pl-3.5 pr-12 py-2.5 text-zinc-100 focus:outline-none focus:border-emerald-500 transition-colors">
                    <button type="button" tabindex="-1" data-toggle-password="password_confirmation" aria-pressed="false" aria-label="Tampilkan konfirmasi password"
                        class="absolute inset-y-0 right-0 w-11 text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/60 rounded-r-lg transition-colors">
                        <svg data-icon-show class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg data-icon-hide class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" id="register-btn"
                class="w-full min-h-11 bg-emerald-600 hover:bg-emerald-500 text-white py-2.5 px-4 rounded-lg font-semibold text-sm transition-colors">
                Buat akun
            </button>
        </form>

        <p class="text-center text-zinc-400 text-sm mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-emerald-400 hover:text-emerald-300 font-medium transition-colors">Masuk di sini</a>
        </p>
    </main>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.dataset.togglePassword);
                if (!input) return;
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                const isConfirm = btn.dataset.togglePassword === 'password_confirmation';
                const labelBase = isConfirm ? 'konfirmasi password' : 'password';
                btn.setAttribute('aria-label', (show ? 'Sembunyikan ' : 'Tampilkan ') + labelBase);
                btn.querySelector('[data-icon-show]')?.classList.toggle('hidden', show);
                btn.querySelector('[data-icon-hide]')?.classList.toggle('hidden', !show);
            });
        });
    </script>
</body>
</html>
