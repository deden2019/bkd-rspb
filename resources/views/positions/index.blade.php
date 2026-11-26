<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Master Jabatan</h1>
                <p class="text-sm text-slate-500 mt-0.5">Daftar jabatan struktural, fungsional, dan klinis pegawai RSPB.</p>
            </div>

            <a href="{{ route('positions.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm shadow-sm transition shrink-0">
                <span>+</span>
                <span>Tambah Jabatan</span>
            </a>
        </div>

        <!-- Alert Notifikasi -->
        @if(session('success'))
            <div class="mb-6 px-4 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <!-- Kartu Statistik Ringkas -->
        @php
            $totalPositions = $positions->count();
            $totalEmployees = $positions->sum('employees_count');
            $positionsWithEmployees = $positions->where('employees_count', '>', 0)->count();
        @endphp
        <div class="mb-6" style="max-width: 780px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px;">
                <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/70 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500">Total Jabatan</div>
                        <div class="text-xl font-bold text-slate-900">{{ $totalPositions }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 border border-blue-200/70 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500">Pegawai Terpetakan</div>
                        <div class="text-xl font-bold text-slate-900">{{ $totalEmployees }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/70 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500">Jabatan Terisi</div>
                        <div class="text-xl font-bold text-slate-900">
                            {{ $positionsWithEmployees }}
                            <span class="text-xs font-normal text-slate-400">/ {{ $totalPositions }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Tabel + Pencarian -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Daftar Jabatan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola jabatan yang tersedia untuk penempatan pegawai.</p>
                </div>

                <div class="w-full sm:w-72 shrink-0">
                    <input type="text"
                           id="searchPositionInput"
                           placeholder="Cari nama jabatan..."
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="positionsTable" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-6 w-16">No</th>
                            <th class="py-3.5 px-6">Nama Jabatan</th>
                            <th class="py-3.5 px-6 w-44">Jumlah Pegawai</th>
                            <th class="py-3.5 px-6 w-48 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($positions as $index => $position)
                            @php
                                $words = preg_split('/\s+/', trim($position->nama_jabatan));
                                $initials = strtoupper(substr($words[0] ?? 'J', 0, 1) . substr($words[1] ?? ($words[0] ?? 'B'), 0, 1));
                            @endphp
                            <tr class="position-row hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-6 text-slate-400 font-semibold">{{ $index + 1 }}</td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-xl bg-blue-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ $initials }}
                                        </span>
                                        <span class="position-name font-semibold text-slate-900">{{ $position->nama_jabatan }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    @if($position->employees_count > 0)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            {{ $position->employees_count }} pegawai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-500 whitespace-nowrap">
                                            0 pegawai
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('positions.edit', $position) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 text-xs font-semibold transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('positions.destroy', $position) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus jabatan {{ $position->nama_jabatan }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 text-xs font-semibold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 px-6 text-center text-slate-400 text-sm">
                                    Belum ada data jabatan. Klik <strong>+ Tambah Jabatan</strong> untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        (function () {
            const input = document.getElementById('searchPositionInput');
            if (!input) return;

            input.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                document.querySelectorAll('#positionsTable tbody tr.position-row').forEach(function (row) {
                    const nameEl = row.querySelector('.position-name');
                    const text = nameEl ? nameEl.textContent.toLowerCase() : '';
                    row.style.display = text.includes(keyword) ? '' : 'none';
                });
            });
        })();
    </script>
</x-app-layout>