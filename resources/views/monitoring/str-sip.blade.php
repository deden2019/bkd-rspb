<x-app-layout>
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Monitoring STR &amp; SIP</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Pantau masa berlaku Surat Tanda Registrasi (STR) dan Surat Izin Praktik (SIP) pegawai RSPB.
                </p>
            </div>

            <form method="GET" action="{{ route('monitoring.str-sip') }}" class="flex items-center gap-2">
                <label for="days" class="text-xs font-semibold text-slate-600">Peringatan:</label>
                <select id="days" name="days" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700">
                    <option value="30" @selected($warningDays == 30)>H-30 Hari</option>
                    <option value="60" @selected($warningDays == 60)>H-60 Hari</option>
                    <option value="90" @selected($warningDays == 90)>H-90 Hari</option>
                </select>
            </form>
        </div>

        <!-- Ringkasan -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('monitoring.str-sip', ['status' => 'expired', 'days' => $warningDays]) }}"
               class="rounded-2xl border border-rose-200 bg-rose-50/70 p-4 hover:bg-rose-50 transition">
                <div class="text-xs font-bold uppercase tracking-wider text-rose-700">Kedaluwarsa</div>
                <div class="text-2xl font-extrabold text-rose-900 mt-1">{{ $summary['expired'] }}</div>
            </a>

            <a href="{{ route('monitoring.str-sip', ['status' => 'warning', 'days' => $warningDays]) }}"
               class="rounded-2xl border border-amber-200 bg-amber-50/70 p-4 hover:bg-amber-50 transition">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-700">Segera Habis (≤ {{ $warningDays }} hr)</div>
                <div class="text-2xl font-extrabold text-amber-900 mt-1">{{ $summary['warning'] }}</div>
            </a>

            <a href="{{ route('monitoring.str-sip', ['status' => 'active', 'days' => $warningDays]) }}"
               class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 hover:bg-emerald-50 transition">
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-700">Aktif</div>
                <div class="text-2xl font-extrabold text-emerald-900 mt-1">{{ $summary['active'] }}</div>
            </a>

            <a href="{{ route('monitoring.str-sip', ['status' => 'tanpa_tanggal', 'days' => $warningDays]) }}"
               class="rounded-2xl border border-slate-200 bg-white p-4 hover:bg-slate-50 transition">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-600">Tanpa Tanggal</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $summary['no_expiry'] }}</div>
            </a>
        </div>

        <!-- Filter -->
        <form method="GET" action="{{ route('monitoring.str-sip') }}"
              class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center gap-3">
            <input type="hidden" name="days" value="{{ $warningDays }}">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama, NIK, no. pegawai, atau no. dokumen..."
                   class="flex-1 min-w-[220px] rounded-xl border border-slate-300 px-3.5 py-2 text-sm">

            <select name="jenis" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Jenis (STR/SIP)</option>
                <option value="STR" @selected(request('jenis') === 'STR')>STR</option>
                <option value="SIP" @selected(request('jenis') === 'SIP')>SIP</option>
            </select>

            <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="expired" @selected(request('status') === 'expired')>Kedaluwarsa</option>
                <option value="warning" @selected(request('status') === 'warning')>Segera Habis</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="tanpa_tanggal" @selected(request('status') === 'tanpa_tanggal')>Tanpa Tanggal</option>
            </select>

            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold">
                Filter
            </button>
            <a href="{{ route('monitoring.str-sip') }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold">
                Reset
            </a>
        </form>

        <!-- Tabel -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5">Pegawai</th>
                            <th class="py-3.5 px-5">Dokumen</th>
                            <th class="py-3.5 px-5">Nomor Dokumen</th>
                            <th class="py-3.5 px-5">Berlaku Sampai</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($items as $doc)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3.5 px-5">
                                    <div class="font-bold text-slate-900">{{ $doc->employee->nama ?? '-' }}</div>
                                    <div class="text-xs text-slate-500">
                                        NIK: {{ $doc->employee->nik ?? '-' }}
                                        @if(!empty($doc->employee->nomor_pegawai))
                                            • No. Peg: {{ $doc->employee->nomor_pegawai }}
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-5 font-semibold text-slate-700">
                                    {{ $doc->documentType->nama ?? $doc->documentType->kode ?? '-' }}
                                </td>
                                <td class="py-3.5 px-5 font-mono text-xs text-slate-700">
                                    {{ $doc->nomor_dokumen ?? '-' }}
                                </td>
                                <td class="py-3.5 px-5 text-slate-700">
                                    {{ !empty($doc->tanggal_berakhir) ? \Carbon\Carbon::parse($doc->tanggal_berakhir)->format('d M Y') : '-' }}
                                </td>
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    @if($doc->monitoring_status === 'expired')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                            Lewat {{ abs($doc->sisa_hari) }} hari
                                        </span>
                                    @elseif($doc->monitoring_status === 'warning')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                            Sisa {{ $doc->sisa_hari }} hari
                                        </span>
                                    @elseif($doc->monitoring_status === 'active')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            Aktif (sisa {{ $doc->sisa_hari }} hari)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                            Tanpa tanggal
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    @if($doc->employee)
                                        <a href="{{ route('employees.show', $doc->employee) }}"
                                           class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold">
                                            Buka Arsip
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 px-5 text-center text-slate-500">
                                    Belum ada data dokumen STR/SIP yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>