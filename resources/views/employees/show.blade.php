<x-app-layout>

    <x-slot name="header">
        <div class="rspb-header-wrap">
            <div>
                <h2 class="rspb-page-title">Detail Pegawai</h2>
                <p class="rspb-page-subtitle">Profil Lengkap &amp; Arsip Dokumen Kepegawaian RSPB</p>
            </div>

            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('employees.edit', $employee) }}" class="rspb-btn-secondary">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Edit Pegawai</span>
                </a>

                <a href="{{ route('employees.index') }}" class="rspb-btn-secondary">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>
        </div>
    </x-slot>

<style>
        .rspb-container {
            max-width: 1200px;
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
        .rspb-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            padding: 9px 15px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .rspb-btn-secondary:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }
        .rspb-btn-secondary svg {
            width: 16px;
            height: 16px;
        }
        .rspb-btn-success {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            padding: 9.5px 16px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.22);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .rspb-btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.3);
        }
        .rspb-btn-success svg {
            width: 16px;
            height: 16px;
        }
        .rspb-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9.5px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            background: #f1f5f9;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
        }
        .rspb-btn-cancel:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Cards */
        .rspb-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 24px;
        }
        .rspb-card:last-child {
            margin-bottom: 0;
        }

        /* Profile Top Banner */
        .rspb-profile-top {
            padding: 24px 28px;
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .rspb-profile-identity {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .rspb-avatar-lg {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: linear-gradient(135deg, #0284c7 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 20px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 6px 14px rgba(29, 78, 216, 0.22);
        }
        .rspb-emp-name {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .rspb-emp-meta {
            margin: 6px 0 0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #475569;
        }
        .rspb-nik {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 3px 9px;
            border-radius: 7px;
        }

        /* Status Badges */
        .rspb-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 11px;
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

        /* Info Grid */
        .rspb-info-body {
            padding: 24px 28px;
        }
        .rspb-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 900px) {
            .rspb-info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 600px) {
            .rspb-info-grid {
                grid-template-columns: minmax(0, 1fr);
            }
            .rspb-profile-top,
            .rspb-info-body,
            .rspb-doc-head {
                padding: 18px 20px;
            }
        }
        .rspb-info-box {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 12px;
            padding: 14px 16px;
        }
        .rspb-info-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 5px;
        }
        .rspb-info-value {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
        }

        /* Documents Section */
        .rspb-doc-head {
            padding: 20px 28px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .rspb-doc-title {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
        }
        .rspb-doc-sub {
            margin: 3px 0 0;
            font-size: 12.5px;
            color: #64748b;
        }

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
            padding: 13px 22px;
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
            padding: 14px 22px;
            font-size: 13.5px;
            color: #334155;
            vertical-align: middle;
        }

        .rspb-empty {
            text-align: center;
            padding: 42px 20px !important;
        }
        .rspb-empty-icon {
            width: 46px;
            height: 46px;
            margin: 0 auto 10px;
            border-radius: 13px;
            background: #f1f5f9;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .rspb-empty-icon svg {
            width: 22px;
            height: 22px;
        }
        .rspb-empty-title {
            margin: 0;
            font-size: 14.5px;
            font-weight: 700;
            color: #334155;
        }
        .rspb-empty-sub {
            margin: 4px 0 0;
            font-size: 12.5px;
            color: #94a3b8;
        }

        /* Modal */
        .rspb-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 9999;
        }
        .rspb-modal-backdrop.is-open {
            display: flex;
        }
        .rspb-modal-box {
            width: 100%;
            max-width: 540px;
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
            overflow: hidden;
        }
        .rspb-preview-box {
            width: 100%;
            max-width: 820px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
            overflow: hidden;
        }
        .rspb-preview-body {
            padding: 16px 22px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 60vh;
            min-height: 300px;
            max-height: 600px;
            overflow: auto;
        }
        .rspb-preview-img {
            width: 100%;
            height: 100%;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08);
        }
        .rspb-preview-frame {
            width: 100%;
            height: 100%;
            min-height: 280px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
        }
        .rspb-modal-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-shrink: 0;
        }
        .rspb-modal-title {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }
        .rspb-modal-sub {
            margin: 2px 0 0;
            font-size: 12px;
            color: #64748b;
        }
        .rspb-modal-close {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
        }
        .rspb-modal-close:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        .rspb-modal-body {
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .rspb-modal-field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .rspb-modal-input,
        .rspb-modal-select {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
        }
        .rspb-modal-foot {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
            flex-shrink: 0;
        }
        @media (max-width: 640px) {
            .rspb-preview-box {
                max-width: 95vw;
                max-height: 92vh;
            }
            .rspb-preview-body {
                height: 52vh;
                min-height: 220px;
                padding: 12px;
            }
        }
    </style>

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
        $docs = $documents ?? ($employee->documents ?? collect());
    @endphp

    <div class="rspb-container">

        <!-- Kartu Biodata & Penempatan -->
        <div class="rspb-card">
            <div class="rspb-profile-top">
                <div class="rspb-profile-identity">
                    <div class="rspb-avatar-lg">{{ $initials }}</div>
                    <div>
                        <h1 class="rspb-emp-name">{{ $employee->nama }}</h1>
                        <div class="rspb-emp-meta">
                            <span class="rspb-nik">NIK: {{ $employee->nik }}</span>
                            <span class="rspb-badge {{ $badgeClass }}">
                                <span class="rspb-badge-dot"></span>
                                {{ $employee->status_pegawai ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rspb-info-body">
                <div class="rspb-info-grid">
                    <div class="rspb-info-box">
                        <span class="rspb-info-label">Unit Kerja</span>
                        <p class="rspb-info-value">{{ $employee->unit->nama_unit ?? '-' }}</p>
                    </div>

                    <div class="rspb-info-box">
                        <span class="rspb-info-label">Jabatan</span>
                        <p class="rspb-info-value">{{ $employee->position->nama_jabatan ?? '-' }}</p>
                    </div>

                    <div class="rspb-info-box">
                        <span class="rspb-info-label">Status Pegawai</span>
                        <p class="rspb-info-value">{{ $employee->status_pegawai ?? '-' }}</p>
                    </div>

                    <div class="rspb-info-box">
                        <span class="rspb-info-label">Email</span>
                        <p class="rspb-info-value">{{ $employee->email ?? '-' }}</p>
                    </div>

                    <div class="rspb-info-box">
                        <span class="rspb-info-label">Telepon</span>
                        <p class="rspb-info-value">{{ $employee->telepon ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

     <!-- Kartu Dokumen Kepegawaian -->
        <div class="rspb-card">
            <div class="rspb-doc-head">
                <div>
                    <h2 class="rspb-doc-title">Dokumen Kepegawaian</h2>
                    <p class="rspb-doc-sub">Arsip berkas, SK, sertifikat, STR, &amp; SIP milik pegawai.</p>
                </div>
                <button type="button" onclick="openRspbUploadModal()" class="rspb-btn-success">
                    <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    <span>Upload Dokumen</span>
                </button>
            </div>

            <div class="rspb-table-wrap">
                <table class="rspb-table">
                    <thead>
                        <tr>
                            <th>Jenis Dokumen</th>
                            <th>Nomor</th>
                            <th>Berlaku Sampai</th>
                            <th>File</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($docs as $doc)
                            <tr>
                                <td style="font-weight: 700; color: #0f172a;">
                                    {{ $doc->documentType->nama_dokumen ?? ($doc->documentType->nama ?? ($doc->documentType->name ?? ($doc->jenis_dokumen ?? '-'))) }}
                                </td>
                                <td>
                                    <span class="rspb-nik">{{ $doc->nomor_dokumen ?? '-' }}</span>
                                </td>
                                <td>
                                    {{ $doc->tanggal_berakhir ?? ($doc->berlaku_sampai ?? '-') }}
                                </td>
                                <td>
                                    @if(!empty($doc->file_path))
                                        @php
                                            $fileUrl = Storage::url($doc->file_path);
                                            $downloadUrl = route('employees.documents.download', $doc->id);
                                            $docLabel = $doc->documentType->nama_dokumen ?? ($doc->documentType->nama ?? ($doc->documentType->name ?? ($doc->jenis_dokumen ?? 'Dokumen')));
                                            $docTitle = $docLabel . (!empty($doc->nomor_dokumen) ? ' — ' . $doc->nomor_dokumen : '');
                                            $docNumberVal = $doc->nomor_dokumen ?? '';
                                            $expiryVal = $doc->tanggal_berakhir ?? ($doc->berlaku_sampai ?? '');
                                            $issuedVal = $doc->tanggal_terbit ?? '';
                                        @endphp
                                        <div style="display: inline-flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                            <button type="button"
                                                    onclick="openRspbPreviewModal(@js($fileUrl), @js($docTitle), @js($downloadUrl))"
                                                    style="background: none; border: none; padding: 0; color: #2563eb; font-weight: 700; font-size: 13.5px; cursor: pointer;">
                                                Lihat File &rarr;
                                            </button>

                                            <button type="button"
                                                    onclick="openRspbReplaceModal({{ $doc->id }}, @js($docLabel), @js($docNumberVal), @js($issuedVal), @js($expiryVal))"
                                                    style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; padding: 4px 10px; color: #0f172a; font-weight: 600; font-size: 12.5px; cursor: pointer;">
                                                Ganti File
                                            </button>
                                        </div>
                                    @else
                                        <span style="color: #94a3b8;">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="rspb-empty">
                                    <div class="rspb-empty-icon">
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="rspb-empty-title">Belum ada dokumen</p>
                                    <p class="rspb-empty-sub">Klik tombol <strong>Upload Dokumen</strong> untuk menambahkan berkas pegawai.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Modal Upload Dokumen Pegawai -->
    <div id="rspbUploadModal" class="rspb-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="rspbUploadTitle">
        <div class="rspb-modal-box">
            <div class="rspb-modal-head">
                <div>
                    <h3 id="rspbUploadTitle" class="rspb-modal-title">Upload Dokumen Kepegawaian</h3>
                    <p class="rspb-modal-sub">Pegawai: <strong>{{ $employee->nama }}</strong> ({{ $employee->nik }})</p>
                </div>
                <button type="button" onclick="closeRspbUploadModal()" class="rspb-modal-close" aria-label="Tutup">&times;</button>
            </div>

            <form action="{{ route('employees.documents.store', $employee->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">

                <div class="rspb-modal-body">
                    <div class="rspb-modal-field">
                        <label for="document_type_id">Jenis Dokumen *</label>
                        @php
                            $utamaDocs = ($documentTypes ?? collect())->filter(fn($d) => str_starts_with($d->nama_dokumen, '1.') || str_starts_with($d->nama_dokumen, '2.') || str_starts_with($d->nama_dokumen, '3.') || str_starts_with($d->nama_dokumen, '4.') || str_starts_with($d->nama_dokumen, '5.') || str_starts_with($d->nama_dokumen, '6.') || str_starts_with($d->nama_dokumen, '7.') || str_starts_with($d->nama_dokumen, '8.') || str_starts_with($d->nama_dokumen, '9.') || str_starts_with($d->nama_dokumen, '10.') || str_starts_with($d->nama_dokumen, '11.') || str_starts_with($d->nama_dokumen, '12.') || str_starts_with($d->nama_dokumen, '13.') || str_starts_with($d->nama_dokumen, '14.') || str_starts_with($d->nama_dokumen, '15.') || str_starts_with($d->nama_dokumen, '16.') || str_starts_with($d->nama_dokumen, '17.'));
                            $pendukungDocs = ($documentTypes ?? collect())->filter(fn($d) => str_starts_with($d->nama_dokumen, 'Pendukung'));
                            $lainnyaDocs = ($documentTypes ?? collect())->reject(fn($d) => $utamaDocs->contains('id', $d->id) || $pendukungDocs->contains('id', $d->id));
                        @endphp

                        <select id="document_type_id" name="document_type_id" class="rspb-modal-select" required>
                            <option value="">-- Pilih Jenis Dokumen --</option>

                            @if($lainnyaDocs->isNotEmpty())
                                <optgroup label="Dokumen Dasar">
                                    @foreach($lainnyaDocs as $docType)
                                        <option value="{{ $docType->id }}">{{ $docType->nama_dokumen }}</option>
                                    @endforeach
                                </optgroup>
                            @endif

                            @if($utamaDocs->isNotEmpty())
                                <optgroup label="File Pekerja Utama (SPO)">
                                    @foreach($utamaDocs as $docType)
                                        <option value="{{ $docType->id }}">{{ $docType->nama_dokumen }}</option>
                                    @endforeach
                                </optgroup>
                            @endif

                            @if($pendukungDocs->isNotEmpty())
                                <optgroup label="File Pekerja Pendukung (Klinis / Komite)">
                                    @foreach($pendukungDocs as $docType)
                                        <option value="{{ $docType->id }}">{{ $docType->nama_dokumen }}</option>
                                    @endforeach
                                </optgroup>
                            @endif
                        </select>
                    </div>

                    <div class="rspb-modal-field">
                        <label for="nomor_dokumen">Nomor Dokumen</label>
                        <input type="text" id="nomor_dokumen" name="nomor_dokumen" class="rspb-modal-input"
                               placeholder="Contoh: 123/STR/2025 atau 446/SIP/2025">
                    </div>

                    <div class="rspb-modal-field">
                        <label for="tanggal_terbit">Tanggal Terbit</label>
                        <input type="date" id="tanggal_terbit" name="tanggal_terbit" class="rspb-modal-input">
                    </div>

                    <div class="rspb-modal-field">
                        <label for="tanggal_berakhir">Berlaku Sampai (Khusus STR/SIP/Kontrak)</label>
                        <input type="date" id="tanggal_berakhir" name="tanggal_berakhir" class="rspb-modal-input">
                    </div>

                    <div class="rspb-modal-field">
                        <label for="file">File Dokumen (PDF / JPG / PNG) *</label>
                        <input type="file" id="file" name="file" class="rspb-modal-input"
                               accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                </div>

                <div class="rspb-modal-foot">
                    <button type="button" onclick="closeRspbUploadModal()" class="rspb-btn-cancel">Batal</button>
                    <button type="submit" class="rspb-btn-success">Simpan Dokumen</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ganti File Dokumen -->
    <div id="rspbReplaceModal" class="rspb-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="rspbReplaceTitle">
        <div class="rspb-modal-box">
            <div class="rspb-modal-head">
                <div>
                    <h3 id="rspbReplaceTitle" class="rspb-modal-title">Ganti File Dokumen</h3>
                    <p id="rspbReplaceSubtitle" class="rspb-modal-sub">Pegawai: <strong>{{ $employee->nama }}</strong> ({{ $employee->nik }})</p>
                </div>
                <button type="button" onclick="closeRspbReplaceModal()" class="rspb-modal-close" aria-label="Tutup">&times;</button>
            </div>

            <form id="rspbReplaceForm" method="POST" action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="rspb-modal-body">
                    <div class="rspb-modal-field">
                        <label for="replace_nomor_dokumen">Nomor Dokumen</label>
                        <input type="text" id="replace_nomor_dokumen" name="nomor_dokumen" class="rspb-modal-input">
                    </div>

                    <div class="rspb-modal-field">
                        <label for="replace_tanggal_terbit">Tanggal Terbit</label>
                        <input type="date" id="replace_tanggal_terbit" name="tanggal_terbit" class="rspb-modal-input">
                    </div>

                    <div class="rspb-modal-field">
                        <label for="replace_tanggal_berakhir">Berlaku Sampai (Khusus STR/SIP/Kontrak)</label>
                        <input type="date" id="replace_tanggal_berakhir" name="tanggal_berakhir" class="rspb-modal-input">
                    </div>

                    <div class="rspb-modal-field">
                        <label for="replace_file">File Pengganti (PDF / JPG / PNG) *</label>
                        <input type="file" id="replace_file" name="file" class="rspb-modal-input"
                               accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                </div>

                <div class="rspb-modal-foot">
                    <button type="button" onclick="closeRspbReplaceModal()" class="rspb-btn-cancel">Batal</button>
                    <button type="submit" class="rspb-btn-success">Simpan File Baru</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Preview File Dokumen -->
    <div id="rspbPreviewModal" class="rspb-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="rspbPreviewTitle">
        <div class="rspb-preview-box">
            <div class="rspb-modal-head">
                <div>
                    <h3 id="rspbPreviewTitle" class="rspb-modal-title">Pratinjau Dokumen</h3>
                    <p class="rspb-modal-sub">Pegawai: <strong>{{ $employee->nama }}</strong> ({{ $employee->nik }})</p>
                </div>
                <button type="button" onclick="closeRspbPreviewModal()" class="rspb-modal-close" aria-label="Tutup">&times;</button>
            </div>

            <div id="rspbPreviewContent" class="rspb-preview-body"></div>

            <div class="rspb-modal-foot">
                <a id="rspbPreviewDownloadLink" href="#" download class="rspb-btn-success">
                    Download
                </a>

                <a id="rspbPreviewExternalLink" href="#" target="_blank" rel="noopener" class="rspb-btn-secondary">
                    Buka di Tab Baru
                </a>
                <button type="button" onclick="closeRspbPreviewModal()" class="rspb-btn-cancel">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function openRspbPreviewModal(url, title, downloadUrl) {
            const modal = document.getElementById('rspbPreviewModal');
            const titleEl = document.getElementById('rspbPreviewTitle');
            const contentEl = document.getElementById('rspbPreviewContent');
            const linkEl = document.getElementById('rspbPreviewExternalLink');
            const downloadEl = document.getElementById('rspbPreviewDownloadLink');

            if (!modal || !contentEl) return;

            if (titleEl) titleEl.textContent = title || 'Pratinjau Dokumen';
            if (linkEl) linkEl.href = url;
            if (downloadEl) {
                downloadEl.href = downloadUrl || url;
                downloadEl.removeAttribute('download');
            }

            const cleanUrl = (url || '').split('?')[0].toLowerCase();
            if (cleanUrl.endsWith('.pdf')) {
                contentEl.innerHTML = `<iframe src="${url}" class="rspb-preview-frame" title="Pratinjau PDF"></iframe>`;
            } else {
                contentEl.innerHTML = `<img src="${url}" alt="${title || 'Dokumen'}" class="rspb-preview-img">`;
            }

            modal.classList.add('is-open');
        }

        function closeRspbPreviewModal() {
            const modal = document.getElementById('rspbPreviewModal');
            const contentEl = document.getElementById('rspbPreviewContent');
            if (contentEl) contentEl.innerHTML = '';
            if (modal) modal.classList.remove('is-open');
        }

        function openRspbReplaceModal(docId, docLabel, nomor, tanggalTerbit, tanggalBerakhir) {
            const modal = document.getElementById('rspbReplaceModal');
            const form = document.getElementById('rspbReplaceForm');
            const subtitle = document.getElementById('rspbReplaceSubtitle');
            const nomorInput = document.getElementById('replace_nomor_dokumen');
            const terbitInput = document.getElementById('replace_tanggal_terbit');
            const berakhirInput = document.getElementById('replace_tanggal_berakhir');
            const fileInput = document.getElementById('replace_file');

            if (form) form.action = `/employees/documents/${docId}`;
            if (subtitle) {
                subtitle.innerHTML = `Dokumen: <strong>${docLabel || 'Dokumen Pegawai'}</strong> &mdash; {{ $employee->nama }}`;
            }
            if (nomorInput) nomorInput.value = nomor || '';
            if (terbitInput) terbitInput.value = tanggalTerbit || '';
            if (berakhirInput) berakhirInput.value = tanggalBerakhir || '';
            if (fileInput) fileInput.value = '';

            if (modal) modal.classList.add('is-open');
        }

        function closeRspbReplaceModal() {
            const modal = document.getElementById('rspbReplaceModal');
            if (modal) modal.classList.remove('is-open');
        }

        function openRspbUploadModal() {
            const modal = document.getElementById('rspbUploadModal');
            if (modal) modal.classList.add('is-open');
        }

        function closeRspbUploadModal() {
            const modal = document.getElementById('rspbUploadModal');
            if (modal) modal.classList.remove('is-open');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeRspbUploadModal();
                closeRspbReplaceModal();
                closeRspbPreviewModal();
            }
        });

        document.addEventListener('click', function (e) {
            const uploadModal = document.getElementById('rspbUploadModal');
            const replaceModal = document.getElementById('rspbReplaceModal');
            const previewModal = document.getElementById('rspbPreviewModal');

            if (uploadModal && e.target === uploadModal) closeRspbUploadModal();
            if (replaceModal && e.target === replaceModal) closeRspbReplaceModal();
            if (previewModal && e.target === previewModal) closeRspbPreviewModal();
        });
    </script>

</x-app-layout>