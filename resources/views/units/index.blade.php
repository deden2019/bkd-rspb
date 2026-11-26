<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-2.5 py-1 rounded-full mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Data Master
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Master Unit Kerja</h1>
                <p class="text-sm text-slate-500 mt-0.5">Kelola daftar unit dan instalasi kerja Rumah Sakit Pertamina Balikpapan.</p>
            </div>

            <a href="{{ route('units.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-semibold text-sm shadow-sm shadow-emerald-600/20 transition-all duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Unit Kerja</span>
            </a>
        </div>

        <!-- Alert Notifikasi -->
        @if(session('success'))
            <div class="mb-5 flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm shadow-2xs">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 flex items-center gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-2xs">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

      <!-- Kartu Statistik Singkat -->
@php
    $totalUnits = $units->count();
    $totalEmployees = $units->sum('employees_count');
    $unitsWithEmployees = $units->where('employees_count', '>', 0)->count();
@endphp
<div class="mb-6" style="max-width: 780px;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px;">
        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <div class="text-xs font-medium text-slate-500">Total Unit Kerja</div>
                <div class="text-xl font-bold text-slate-900">{{ $totalUnits }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <div class="text-xs font-medium text-slate-500">Total Pegawai Terpetakan</div>
                <div class="text-xl font-bold text-slate-900">{{ $totalEmployees }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <div class="text-xs font-medium text-slate-500">Unit Memiliki Pegawai</div>
                <div class="text-xl font-bold text-slate-900">{{ $unitsWithEmployees }} <span class="text-xs font-normal text-slate-400">/ {{ $totalUnits }}</span></div>
            </div>
        </div>
    </div>
</div>

        <!-- Card Tabel + Pencarian -->
        <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm">
            <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-sm font-semibold text-slate-800">Daftar Unit Kerja</div>
                <div class="relative w-full sm:w-72">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                    <input type="text"
                           id="searchUnitInput"
                           placeholder="Cari nama unit kerja..."
                           class="w-full pl-9 pr-3.5 py-2 text-sm rounded-xl border-slate-200 bg-slate-50/70 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500/20 transition">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="unitsTable" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5 w-16">No</th>
                            <th class="py-3.5 px-5">Nama Unit Kerja</th>
                            <th class="py-3.5 px-5 w-44">Jumlah Pegawai</th>
                            <th class="py-3.5 px-5 w-52 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($units as $index => $unit)
                            @php
                                $words = preg_split('/\s+/', trim($unit->nama_unit));
                                $initials = strtoupper(substr($words[0] ?? 'U', 0, 1) . substr($words[1] ?? ($words[0] ?? 'N'), 0, 1));
                            @endphp
                            <tr class="unit-row hover:bg-emerald-50/30 transition-colors">
                                <td class="py-3.5 px-5 text-slate-400 font-medium">{{ $index + 1 }}</td>
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 border border-slate-200/70">
                                            {{ $initials }}
                                        </span>
                                        <span class="unit-name font-semibold text-slate-900">{{ $unit->nama_unit }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-5">
                                    @if($unit->employees_count > 0)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200/80">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                            {{ $unit->employees_count }} pegawai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                                            0 pegawai
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('units.edit', $unit) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200/80 hover:bg-amber-100 text-xs font-semibold transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            <span>Edit</span>
                                        </a>

                                        <form action="{{ route('units.destroy', $unit) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus unit kerja {{ $unit->nama_unit }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200/80 hover:bg-rose-100 text-xs font-semibold transition cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 px-6 text-center">
                                    <div class="mx-auto w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                                        </svg>
                                    </div>
                                    <div class="text-sm font-semibold text-slate-700">Belum ada data unit kerja</div>
                                    <p class="text-xs text-slate-400 mt-1">Klik tombol <strong>+ Tambah Unit Kerja</strong> di pojok kanan atas untuk menambahkan data baru.</p>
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
            const input = document.getElementById('searchUnitInput');
            if (!input) return;

            input.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                document.querySelectorAll('#unitsTable tbody tr.unit-row').forEach(function (row) {
                    const nameEl = row.querySelector('.unit-name');
                    const text = nameEl ? nameEl.textContent.toLowerCase() : '';
                    row.style.display = text.includes(keyword) ? '' : 'none';
                });
            });
        })();
    </script>
</x-app-layout>