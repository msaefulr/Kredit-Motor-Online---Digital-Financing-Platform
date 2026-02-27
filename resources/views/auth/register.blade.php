<x-guest-layout>
    <div class="mb-10">
        <h2 class="text-4xl font-black text-gray-900 mb-2 tracking-tight">Bergabung.</h2>
        <p class="text-gray-500 font-semibold">Daftar sekarang untuk mulai mengajukan kredit motor Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div class="space-y-2">
            <label for="name" class="block text-xs font-bold uppercase tracking-widest text-gray-400 px-1">Nama
                Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300"
                placeholder="Nama sesuai KTP">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="block text-xs font-bold uppercase tracking-widest text-gray-400 px-1">Alamat
                Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300"
                placeholder="email@domain.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="block text-xs font-bold uppercase tracking-widest text-gray-400 px-1">Kata
                Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300"
                placeholder="Min. 8 karakter">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
            <label for="password_confirmation"
                class="block text-xs font-bold uppercase tracking-widest text-gray-400 px-1">Konfirmasi Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                autocomplete="new-password"
                class="w-full h-14 px-5 rounded-2xl border-gray-100 bg-gray-50/50 text-gray-900 placeholder-gray-300 focus:ring-black focus:border-black transition-all duration-300"
                placeholder="Ulangi kata sandi">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-6">
            <button type="submit"
                class="w-full h-14 bg-black text-white rounded-2xl font-bold shadow-xl shadow-black/10 hover:bg-gray-800 transition-all active:scale-[0.98]">
                Daftar Sekarang
            </button>
        </div>

        <div class="text-center pt-8 border-t border-gray-50">
            <p class="text-xs font-bold text-gray-400 leading-relaxed">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-black hover:underline ml-1">Masuk di Sini</a>
            </p>
        </div>
    </form>
</x-guest-layout>