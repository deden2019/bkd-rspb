<x-app-layout>
    <x-slot name="header">
        <div class="rspb-header-wrap">
            <div>
                <h2 class="rspb-page-title">Data Pegawai</h2>
                <p class="rspb-page-subtitle">Master Direktori, Unit Kerja, &amp; Status Kepegawaian RSPB</p>
            </div>
            <a href="{{ route('employees.create') }}" class="rspb-btn-primary">
                <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Pegawai</span>
            </a>
        </div>
    </x-slot>

    <style>
        .rspb-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 28px 20px 48px;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #0f172a;
        }
        .rspb-header-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .rspb-page-title {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .rspb-page-subtitle {
            margin: 3px 0 0;
            font-size: 13px;
            color: #64748b;
        }
        .rspb-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #0284c7 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.22);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .rspb-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(29, 78, 216, 0.3);
        }
        .rspb-btn-primary svg {
            width: 16px;
            height: 16px;
        }

        /* Card & Toolbar */
        .rspb-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .rspb-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 22px;
            border-bottom: 1px solid #f1f5f9;
            background: #f8fafc;
        }
        .rspb-search-box {
            position: relative;
            width: 100%;
            max-width: 340px;
        }
        .rspb-search-box svg {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #94a3b8;
        }
        .rspb-search-input {
            width: 100%;
            padding: 9px 14px 9px 36px;
            font-size: 13px;
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .rspb-search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .rspb-count-pill {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 6px 12px;
            border-radius: 9999px;
        }

        /* Table */
        .rspb-table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        .rspb-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .rspb-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 14px 20px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        .rspb-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.14s ease;
        }
        .rspb-table tbody tr:last-child {
            border-bottom: none;
        }
        .rspb-table tbody tr:hover {
            background-color: #f8fafc;
        }
        .rspb-table td {
            padding: 14px 20px;
            font-size: 13.5px;
            color: #334155;
            vertical-align: middle;
        }

        /* Cell Elements */
        .rspb-nik {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12.5px;
            font-weight: 600;
            color: #475569;
            background: #f1f5f9;
            padding: 4px 8px;
            border-radius: 6px;
            display: inline-block;
        }
        .rspb-emp-cell {
            display: flex;
            align-items: center;
            gap: 11px;
        }
        .rspb-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid #dbeafe;
        }
        .rspb-emp-name {
            font-weight: 700;
            color: #0f172a;
        }

        /* Status Badges */
        .rspb-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 9999px;
            white-space: nowrap;
        }
        .rspb-badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
        }
        .rspb-badge-tetap {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .rspb-badge-tetap .rspb-badge-dot { background: #10b981; }

        .rspb-badge-kontrak {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }
        .rspb-badge-kontrak .rspb-badge-dot { background: #3b82f6; }

        .rspb-badge-other {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .rspb-badge-other .rspb-badge-dot { background: #f59e0b; }

        /* Empty State */
        .rspb-empty {
            text-align: center;
            padding: 48px 20px !important;
        }
        .rspb-empty-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 12px;
            border-radius: 14px;
            background: #f1f5f9;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .rspb-empty-icon svg {
            width: 24px;
            height: 24px;
        }
        .rspb-empty-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #334155;
        }
        .rspb-empty-sub {
            margin: 4px 0 16px;
            font-size: 13px;
            color: #94a3b8;
        }
    </style>

    <div class="rspb-container">
        <div class="rspb-card">

            <!-- Toolbar Pencarian & Info Jumlah -->
            <div class="rspb-toolbar">
                <div class="rspb-search-box">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" id="rspbSearchInput" class="rspb-search-input"
                           placeholder="Cari NIK, nama pegawai, unit, atau jabatan...">
                </div>
                <div class="rspb-count-pill">
                    Total: <strong>{{ method_exists($employees, 'total') ? $employees->total() : $employees->count() }}</strong> Pegawai
                </div>
            </div>

            <!-- Tabel Data Pegawai -->
            <div class="rspb-table-wrap">
                <table class="rspb-table" id="rspbEmployeeTable">
                    <thead>
                        <tr>
                            <th>NIK</th>
                            <th>Nama Pegawai</th>
                            <th>Unit Kerja</th>
                            <th>Jabatan</th>
                            <th>Status</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                            @php
                                $statusLower = strtolower($employee->status_pegawai ?? '');
                                $badgeClass = str_contains($statusLower, 'tetap') || str_contains($statusLower, 'organik') || str_contains($statusLower, 'aktif')
                                    ? 'rspb-badge-tetap'
                                    : (str_contains($statusLower, 'kontrak') || str_contains($statusLower, 'pkwt')
                                        ? 'rspb-badge-kontrak'
                                        : 'rspb-badge-other');
                                $initials = collect(explode(' ', trim($employee->nama ?? 'P')))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                    ->implode('');
                            @endphp
                            <tr class="rspb-data-row">
                                <td>
                                    <span class="rspb-nik">{{ $employee->nik }}</span>
                                </td>
                                <td>
                                    <div class="rspb-emp-cell">
                                        <div class="rspb-avatar">{{ $initials }}</div>
                                        <span class="rspb-emp-name">{{ $employee->nama }}</span>
                                    </div>
                                </td>
                                <td>{{ $employee->unit->nama_unit ?? '-' }}</td>
                                <td>{{ $employee->position->nama_jabatan ?? '-' }}</td>
                                <td>
                                    <span class="rspb-badge {{ $badgeClass }}">
                                        <span class="rspb-badge-dot"></span>
                                        {{ $employee->status_pegawai ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('employees.edit', $employee) }}"
                                    class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                                        Edit
                                    </a>

                                    <a href="{{ route('employees.show', $employee) }}"
                                    class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition">
                                        Detail
                                    </a>
                                </div>
                            </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="rspb-empty">
                                    <div class="rspb-empty-icon">
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <p class="rspb-empty-title">Belum ada data pegawai</p>
                                    <p class="rspb-empty-sub">Silakan tambahkan data pegawai pertama untuk mulai mengelola arsip.</p>
                                    <a href="{{ route('employees.create') }}" class="rspb-btn-primary">
                                        + Tambah Pegawai Baru
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($employees, 'links') && $employees->hasPages())
                <div style="padding: 14px 22px; border-top: 1px solid #f1f5f9;">
                    {{ $employees->links() }}
                </div>
            @endif

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('rspbSearchInput');
            const rows = document.querySelectorAll('#rspbEmployeeTable tbody tr.rspb-data-row');

            if (searchInput && rows.length) {
                searchInput.addEventListener('input', function () {
                    const keyword = this.value.toLowerCase().trim();
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(keyword) ? '' : 'none';
                    });
                });
            }
        });
    </script>
</x-app-layout>