<x-guest-layout>
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Panel Informasi (Desktop: 5 Kolom Kiri, Mobile: Header Ringkas di Atas) -->
        <div class="lg:col-span-5 bg-slate-900 text-white p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="mb-5">
                    <x-application-logo />
                </div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight">
                    e-File Kepegawaian RSPB
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 mt-2 leading-relaxed">
                    Sistem manajemen arsip kepegawaian, dokumen legalitas, serta pemantauan STR &amp; SIP Rumah Sakit Pertamina Balikpapan.
                </p>
            </div>

            <div class="hidden lg:block pt-6 mt-6 border-t border-slate-800 text-xs text-slate-400">
                Akses resmi administrator &amp; petugas kepegawaian.
            </div>
        </div>

        <!-- Panel Form Login (Desktop: 7 Kolom Kanan, Mobile: Satu Kolom di Bawah) -->
        <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="text-lg sm:text-xl font-bold text-slate-900">Masuk ke Akun</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Masukkan email dan password yang terdaftar.</p>
            </div>

            <x-auth-session-status class="mb-4 text-xs" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Email
                    </label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="nama@rspb.co.id"
                           class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs" />
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Password
                    </label>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan password"
                           class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs" />
                </div>

                <div class="flex items-center justify-between gap-2 pt-1">
                    <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                        <input id="remember_me"
                               type="checkbox"
                               name="remember"
                               class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                        <span class="text-xs text-slate-600">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-xs font-medium text-slate-500 hover:text-emerald-700 transition">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                        Masuk
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-guest-layout>