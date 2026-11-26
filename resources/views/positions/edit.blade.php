<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Jabatan</h1>
                <p class="text-sm text-slate-500 mt-0.5">Perbarui data &amp; informasi Jabatan pegawai RSPB.</p>
            </div>

            <a href="{{ route('positions.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-semibold text-sm shadow-sm transition shrink-0">
                <span>&larr;</span>
                <span>Kembali ke Daftar</span>
            </a>
        </div>

        <!-- Alert Validasi -->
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
        @php
            $words = preg_split('/\s+/', trim($position->nama_jabatan));
            $initials = strtoupper(substr($words[0] ?? 'J', 0, 1) . substr($words[1] ?? ($words[0] ?? 'B'), 0, 1));
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">

            <!-- Ringkasan Jabatan -->
            <div class="px-6 py-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-600 text-white font-bold text-base flex items-center justify-center shrink-0">
                        {{ $initials }}
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $position->nama_jabatan }}</h2>
                        <div class="flex flex-wrap items-center gap-2 mt-1">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-white text-slate-600 border border-slate-200">
                                ID Jabatan: #{{ $position->id }}
                            </span>
                            @if(isset($position->employees_count))
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    {{ $position->employees_count }} Pegawai
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Edit -->
            <form action="{{ route('positions.update', $position) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                    <div class="bg-slate-50/60 rounded-xl border border-slate-200/80 p-4">
                        <label for="nama_jabatan" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                            Nama Jabatan <span class="text-rose-600">*</span>
                        </label>
                        <input type="text"
                               id="nama_jabatan"
                               name="nama_jabatan"
                               value="{{ old('nama_jabatan', $position->nama_jabatan) }}"
                               placeholder="Masukkan nama jabatan"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition @error('nama_jabatan') border-rose-500 @enderror"
                               required
                               autofocus>
                        @error('nama_jabatan')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-slate-50/60 rounded-xl border border-slate-200/80 p-4 flex flex-col justify-center">
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                            Informasi Sinkronisasi
                        </div>
                        <p class="text-sm text-slate-600">
                            Perubahan nama jabatan akan otomatis terlihat pada data pegawai yang menggunakan jabatan ini.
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
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>