<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - RYPER_HUB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-200 min-h-dvh flex items-center justify-center p-4 sm:p-6 font-sans antialiased">

    <main class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 sm:p-8 w-full max-w-sm">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-white tracking-wider inline-block mb-1">
                RYPER<span class="text-emerald-500">_</span>HUB
            </a>
            <p class="text-zinc-400 text-sm">Masuk ke portal anggota</p>
        </div>

        @error('email')
            <div role="alert" class="bg-zinc-950 border border-zinc-800 border-l-[3px] border-l-rose-500 text-rose-400 px-4 py-3 rounded-lg text-sm mb-6">
                {{ $message }}
            </div>
        @enderror

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-zinc-300 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false"
                    placeholder="email@kamu.com"
                    class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 transition-colors">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-zinc-300 mb-2">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                        autocomplete="current-password"
                        class="w-full min-h-11 bg-zinc-950 border border-zinc-800 rounded-lg pl-3.5 pr-20 py-2.5 text-zinc-100 focus:outline-none focus:border-emerald-500 transition-colors">
                    <button type="button" data-toggle-password="password" aria-pressed="false" aria-label="Tampilkan password"
                        class="absolute inset-y-1 right-1 px-2.5 text-xs font-medium text-zinc-400 hover:text-zinc-100 rounded-md">
                        Lihat
                    </button>
                </div>
            </div>

            <button type="submit" id="login-btn"
                class="w-full min-h-11 bg-emerald-600 hover:bg-emerald-500 text-white py-2.5 px-4 rounded-lg font-semibold text-sm transition-colors">
                Masuk
            </button>
        </form>

        <p class="text-center text-zinc-400 text-sm mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-emerald-400 hover:text-emerald-300 font-medium transition-colors">Daftar di sini</a>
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
                btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                btn.textContent = show ? 'Tutup' : 'Lihat';
            });
        });
    </script>
</body>
</html>
