<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Jabatan</h1>
                <p class="text-sm text-slate-500 mt-0.5">Tambahkan data jabatan baru untuk penempatan pegawai RSPB.</p>
            </div>

            <a href="{{ route('positions.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-semibold text-sm shadow-sm transition shrink-0">
                <span>&larr;</span>
                <span>Kembali ke Daftar</span>
            </a>
        </div>

        <!-- Alert Error Validasi -->
        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <div class="font-semibold mb-1">Periksa kembali isian form:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card Utama -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-200/80">
                <h2 class="text-base font-bold text-slate-900">Informasi Jabatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Isi nama jabatan struktural, fungsional, atau klinis yang akan digunakan pada data pegawai.</p>
            </div>

            <form action="{{ route('positions.store') }}" method="POST" class="p-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                    <div class="bg-slate-50/60 rounded-xl border border-slate-200/80 p-4">
                        <label for="nama_jabatan" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                            Nama Jabatan <span class="text-rose-600">*</span>
                        </label>
                        <input type="text"
                               id="nama_jabatan"
                               name="nama_jabatan"
                               value="{{ old('nama_jabatan') }}"
                               placeholder="Contoh: Perawat Pelaksana, Dokter Umum, Staf HC"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition @error('nama_jabatan') border-rose-500 @enderror"
                               required
                               autofocus>
                        @error('nama_jabatan')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-slate-50/60 rounded-xl border border-slate-200/80 p-4 flex flex-col justify-center">
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                            Panduan Penamaan
                        </div>
                        <p class="text-sm text-slate-600">
                            Gunakan nama jabatan baku agar pilihan jabatan saat input atau edit data pegawai mudah dicari dan konsisten.
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('positions.index') }}"
                       class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                        <span>Simpan Jabatan</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>