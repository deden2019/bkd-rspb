<x-app-layout>
    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Data Pegawai</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Perbarui profil, unit kerja, jabatan, dan status kepegawaian <strong>{{ $employee->nama }}</strong>.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('employees.show', $employee) }}"
                   class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                    Detail
                </a>
                <a href="{{ route('employees.index') }}"
                   class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                    &larr; Kembali
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <div class="font-semibold mb-1">Periksa kembali input berikut:</div>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
            <form method="POST" action="{{ route('employees.update', $employee) }}" class="space-y-5">
                @csrf
                @method('PUT')

                @php
                    $currentStatus = old('status_pegawai', $employee->status_pegawai);
                    $dobVal = old('tanggal_lahir', !empty($employee->tanggal_lahir) ? \Carbon\Carbon::parse($employee->tanggal_lahir)->format('Y-m-d') : '');
                    $awalVal = old('awal_kontrak', !empty($employee->awal_kontrak) ? \Carbon\Carbon::parse($employee->awal_kontrak)->format('Y-m-d') : '');
                    $akhirVal = old('akhir_kontrak', !empty($employee->akhir_kontrak) ? \Carbon\Carbon::parse($employee->akhir_kontrak)->format('Y-m-d') : '');
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nik" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            NIK *
                        </label>
                        <input id="nik"
                               type="text"
                               name="nik"
                               value="{{ old('nik', $employee->nik) }}"
                               required
                               class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                    </div>

                    <div>
                        <label for="nomor_pegawai" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Nomor Pegawai
                        </label>
                        <input id="nomor_pegawai"
                               type="text"
                               name="nomor_pegawai"
                               value="{{ old('nomor_pegawai', $employee->nomor_pegawai ?? '') }}"
                               placeholder="Contoh: RSPB-00123"
                               class="w-full rounded-xl border @error('nomor_pegawai') border-rose-500 @else border-slate-300 @enderror bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                        @error('nomor_pegawai')
                            <p class="text-xs font-semibold text-rose-600 mt-1">{{ $message }}</p>
                        @else
                            <p class="text-[11px] text-slate-400 mt-1">Harus unik dan tidak sama dengan pegawai lain.</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Nama Lengkap *
                        </label>
                        <input id="nama"
                               type="text"
                               name="nama"
                               value="{{ old('nama', $employee->nama) }}"
                               required
                               class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Email
                        </label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email', $employee->email) }}"
                               class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                    </div>

                    <div>
                        <label for="telepon" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Telepon
                        </label>
                        <input id="telepon"
                               type="text"
                               name="telepon"
                               value="{{ old('telepon', $employee->telepon) }}"
                               class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="unit_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Unit Kerja *
                        </label>
                        <select id="unit_id"
                                name="unit_id"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                            <option value="">-- Pilih Unit --</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}" @selected(old('unit_id', $employee->unit_id) == $unit->id)>
                                    {{ $unit->nama_unit ?? $unit->nama ?? $unit->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
    <label for="position_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
        Jabatan / Posisi *
    </label>
    @php
        $selectedPositionId = old('position_id', $employee->position_id);
        $positionCollection = $positions ?? collect();
    @endphp
    <select id="position_id"
            name="position_id"
            required
            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
        <option value="">-- Pilih Posisi --</option>
        @foreach($positionCollection as $position)
            @php
                $posLabel = $position->nama_posisi
                    ?? $position->nama_jabatan
                    ?? $position->jabatan
                    ?? $position->nama
                    ?? $position->name
                    ?? ('Posisi #' . $position->id);
            @endphp
            <option value="{{ $position->id }}" @selected($selectedPositionId == $position->id)>
                {{ $posLabel }}
            </option>
        @endforeach
    </select>

    @if($positionCollection->isEmpty())
        <p class="text-[11px] text-amber-700 mt-1">
            Data master Posisi masih kosong. Tambahkan data di menu <strong>Setting &rarr; Posisi</strong>.
        </p>
    @endif
</div>

                    <div>
                        <label for="status_pegawai" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Status Pegawai *
                        </label>
                        <select id="status_pegawai"
                                name="status_pegawai"
                                required
                                onchange="toggleEmployeeContractFields()"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                            @foreach(['PWTT', 'PWT', 'PWT Project', 'Tetap', 'Kontrak'] as $statusOpt)
                                <option value="{{ $statusOpt }}" @selected($currentStatus === $statusOpt)>
                                    {{ $statusOpt }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="tanggal_lahir" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Tanggal Lahir <span id="dobRequiredStar" class="text-rose-600">*</span>
                        </label>
                        <input id="tanggal_lahir"
                               type="date"
                               name="tanggal_lahir"
                               value="{{ $dobVal }}"
                               class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                    </div>

                    <div id="awalKontrakWrapper">
                        <label for="awal_kontrak" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Awal Kontrak / Masuk
                        </label>
                        <input id="awal_kontrak"
                               type="date"
                               name="awal_kontrak"
                               value="{{ $awalVal }}"
                               class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                    </div>

                    <div id="akhirKontrakWrapper">
                        <label for="akhir_kontrak" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Akhir Kontrak
                        </label>
                        <input id="akhir_kontrak"
                               type="date"
                               name="akhir_kontrak"
                               value="{{ $akhirVal }}"
                               class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                    </div>
                </div>

                @if(!empty($employee->tanggal_pensiun))
                    <div class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-3 text-xs text-slate-600">
                        Perkiraan Tanggal Pensiun (Usia 56 Tahun):
                        <strong class="text-slate-900">{{ \Carbon\Carbon::parse($employee->tanggal_pensiun)->format('d M Y') }}</strong>
                    </div>
                @endif

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('employees.index') }}"
                       class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>

    <script>
        function toggleEmployeeContractFields() {
            const statusEl = document.getElementById('status_pegawai');
            const akhirWrap = document.getElementById('akhirKontrakWrapper');
            const akhirInput = document.getElementById('akhir_kontrak');
            const dobStar = document.getElementById('dobRequiredStar');

            if (!statusEl) return;
            const status = statusEl.value;
            const isContract = status === 'PWT' || status === 'PWT Project';

            if (akhirWrap) {
                akhirWrap.style.display = isContract ? 'block' : 'none';
            }
            if (akhirInput && !isContract) {
                akhirInput.value = '';
            }
            if (dobStar) {
                dobStar.style.display = status === 'PWTT' ? 'inline' : 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', toggleEmployeeContractFields);
    </script>
</x-app-layout>