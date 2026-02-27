<x-guest-layout>
    <div class="mb-10">
        <h2 class="text-4xl font-black text-gray-900 mb-2 tracking-tight">Selamat Datang.</h2>
        <p class="text-gray-500 font-semibold">Gunakan akun Anda untuk melanjutkan ke dashboard.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="block text-xs font-bold uppercase tracking-widest text-gray-400 px-1">Alamat
                Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username"
                class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300"
                placeholder="email@domain.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <div class="flex items-center justify-between px-1">
                <label for="password" class="block text-xs font-bold uppercase tracking-widest text-gray-400">Kata
                    Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-[10px] font-bold uppercase tracking-widest text-gray-300 hover:text-black transition-colors"
                        href="{{ route('password.request') }}">
                        Lupa Sandi?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between px-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox"
                    class="rounded-lg border-gray-200 bg-gray-50 text-black focus:ring-black" name="remember">
                <span class="ms-3 text-xs font-bold text-gray-400 group-hover:text-gray-600 transition-colors">Ingat
                    saya</span>
            </label>
        </div>

        <div class="pt-4">
            <button type="submit"
                class="w-full h-14 bg-black text-white rounded-2xl font-bold shadow-xl shadow-black/10 hover:bg-gray-800 transition-all active:scale-[0.98]">
                Masuk Sekarang
            </button>
        </div>

        <div class="text-center pt-8 border-t border-gray-50">
            <p class="text-xs font-bold text-gray-400 leading-relaxed">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-black hover:underline ml-1">Daftar Akun Baru</a>
            </p>
        </div>
    </form>
</x-guest-layout>