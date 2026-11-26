<x-app-layout>
    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Arsip Dokumen Pegawai</h1>
                <p class="text-sm text-slate-500 mt-0.5">Daftar dan pencarian dokumen kepegawaian serta legalitas RSPB.</p>
            </div>

            <a href="{{ route('employees.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm shadow-sm transition shrink-0">
                <span>+</span>
                <span>Upload via Pegawai</span>
            </a>
        </div>

        <!-- Kartu Statistik Ringkas -->
        <div class="mb-6" style="max-width: 780px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px;">
                <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/70 flex items-center justify-center shrink-0">
                        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500">Total Dokumen</div>
                        <div class="text-xl font-bold text-slate-900">{{ $totalDocs }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/70 flex items-center justify-center shrink-0">
                        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500">Hampir Habis (30 Hari)</div>
                        <div class="text-xl font-bold text-slate-900">{{ $expiringDocs }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 border border-rose-200/70 flex items-center justify-center shrink-0">
                        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500">Sudah Kedaluwarsa</div>
                        <div class="text-xl font-bold text-slate-900">{{ $expiredDocs }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 mb-6">
            <form method="GET" action="{{ route('documents.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Cari Pegawai / No. Dokumen</label>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Nama, NIP, atau nomor dokumen..."
                           class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                </div>

                <div>
    <label for="filter_document_type_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
        Jenis Dokumen
    </label>

    @php
        $docCollection = $documentTypes ?? collect();

        $utamaDocs = $docCollection->filter(
            fn ($d) => preg_match('/^(?:[1-9]|1[0-7])\./', trim($d->nama_dokumen ?? '')) === 1
        );

        $pendukungDocs = $docCollection->filter(
            fn ($d) => str_starts_with(trim($d->nama_dokumen ?? ''), 'Pendukung')
        );

        $lainnyaDocs = $docCollection->reject(
            fn ($d) => $utamaDocs->contains('id', $d->id) || $pendukungDocs->contains('id', $d->id)
        );
    @endphp

    <select id="filter_document_type_id"
            name="document_type_id"
            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3 py-2 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
        <option value="">Semua Jenis</option>

        @if($lainnyaDocs->isNotEmpty())
            <optgroup label="Dokumen Dasar">
                @foreach($lainnyaDocs as $docType)
                    <option value="{{ $docType->id }}" @selected(request('document_type_id') == $docType->id)>
                        {{ $docType->nama_dokumen }}
                    </option>
                @endforeach
            </optgroup>
        @endif

        @if($utamaDocs->isNotEmpty())
            <optgroup label="File Pekerja Utama (SPO)">
                @foreach($utamaDocs as $docType)
                    <option value="{{ $docType->id }}" @selected(request('document_type_id') == $docType->id)>
                        {{ $docType->nama_dokumen }}
                    </option>
                @endforeach
            </optgroup>
        @endif

        @if($pendukungDocs->isNotEmpty())
            <optgroup label="File Pekerja Pendukung (Klinis / Komite)">
                @foreach($pendukungDocs as $docType)
                    <option value="{{ $docType->id }}" @selected(request('document_type_id') == $docType->id)>
                        {{ $docType->nama_dokumen }}
                    </option>
                @endforeach
            </optgroup>
        @endif
    </select>
</div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Unit Kerja</label>
                    <select name="unit_id"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3 py-2 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                        <option value="">Semua Unit</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" @selected(request('unit_id') == $unit->id)>
                                {{ $unit->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Status Berlaku</label>
                    <select name="status"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white px-3 py-2 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15 transition">
                        <option value="">Semua Status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif / Tanpa Batas</option>
                        <option value="expiring" @selected(request('status') === 'expiring')>Akan Habis (30 Hari)</option>
                        <option value="expired" @selected(request('status') === 'expired')>Kedaluwarsa</option>
                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-5 flex items-center justify-end gap-2 pt-2">
                    <a href="{{ route('documents.index') }}"
                       class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                        Reset
                    </a>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Dokumen -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5 w-14">No</th>
                            <th class="py-3.5 px-5">Pegawai &amp; Unit</th>
                            <th class="py-3.5 px-5">Jenis &amp; Nomor</th>
                            <th class="py-3.5 px-5">Masa Berlaku</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($documents as $index => $doc)
                            @php
                                $empName = $doc->employee->nama_lengkap ?? $doc->employee->nama ?? '-';
                                $unitName = $doc->employee->unit->nama_unit ?? '-';
                                $docTypeName = $doc->documentType->nama_dokumen ?? $doc->jenis_dokumen ?? 'Dokumen';
                                $docNumber = $docNumberCol ? ($doc->{$docNumberCol} ?? '-') : '-';
                                $expiryVal = $expiryCol ? ($doc->{$expiryCol} ?? null) : null;
                                $expiryDate = $expiryVal ? \Carbon\Carbon::parse($expiryVal) : null;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-4 px-5 text-slate-400 font-semibold">
                                    {{ $documents->firstItem() + $index }}
                                </td>
                                <td class="py-4 px-5">
                                    <div class="font-semibold text-slate-900">{{ $empName }}</div>
                                    <div class="text-xs text-slate-500">{{ $unitName }}</div>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="font-semibold text-slate-800">{{ $docTypeName }}</div>
                                    <div class="text-xs text-slate-500">No: {{ $docNumber }}</div>
                                </td>
                                <td class="py-4 px-5">
                                    @if(!$expiryDate)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                            Tetap / Tidak Ada Masa Berlaku
                                        </span>
                                    @elseif($expiryDate->isPast())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Habis: {{ $expiryDate->format('d M Y') }}
                                        </span>
                                    @elseif($expiryDate->lte(now()->addDays(30)))
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            {{ $expiryDate->format('d M Y') }} ({{ now()->diffInDays($expiryDate) }} hr lagi)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aktif s/d {{ $expiryDate->format('d M Y') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @if(\Illuminate\Support\Facades\Route::has('employees.documents.download'))
                                            <a href="{{ route('employees.documents.download', $doc) }}"
                                               class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                                                Unduh
                                            </a>
                                        @endif

                                        @if($doc->employee && \Illuminate\Support\Facades\Route::has('employees.show'))
                                            <a href="{{ route('employees.show', $doc->employee) }}"
                                               class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 text-xs font-semibold transition">
                                                Detail Pegawai
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 px-6 text-center text-slate-400">
                                    Belum ada data dokumen yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($documents->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>