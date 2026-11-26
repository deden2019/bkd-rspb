<x-app-layout>
    <x-slot name="header">
        <div class="rspb-header-wrap">
            <div>
                <h2 class="rspb-page-title">Tambah Pegawai</h2>
                <p class="rspb-page-subtitle">Input Data Induk Pegawai Baru ke Sistem e-File RSPB</p>
            </div>
            <a href="{{ route('employees.index') }}" class="rspb-btn-secondary">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </x-slot>

    <style>
        .rspb-container {
            max-width: 920px;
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

        /* Form Card */
        .rspb-form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .rspb-form-head {
            padding: 20px 28px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .rspb-form-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: #eff6ff;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .rspb-form-icon svg {
            width: 20px;
            height: 20px;
        }
        .rspb-form-head-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }
        .rspb-form-head-desc {
            margin: 2px 0 0;
            font-size: 12.5px;
            color: #64748b;
        }

        .rspb-form-body {
            padding: 28px;
        }
        .rspb-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 22px;
        }
        @media (max-width: 680px) {
            .rspb-grid-2 {
                grid-template-columns: minmax(0, 1fr);
            }
            .rspb-form-body {
                padding: 20px;
            }
        }
        .rspb-col-span-2 {
            grid-column: 1 / -1;
        }

        .rspb-field {
            display: flex;
            flex-direction: column;
        }
        .rspb-label {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 7px;
        }
        .rspb-req {
            color: #e11d48;
            margin-left: 2px;
        }
        .rspb-input,
        .rspb-select {
            width: 100%;
            box-sizing: border-box;
            padding: 10.5px 14px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        .rspb-input:focus,
        .rspb-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .rspb-input-error {
            border-color: #e11d48;
            background: #fff1f2;
        }
        .rspb-error-msg {
            margin-top: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #e11d48;
        }
        .rspb-hint {
            margin-top: 5px;
            font-size: 11.5px;
            color: #94a3b8;
        }

        /* Alert Error Global */
        .rspb-alert-danger {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 22px;
            font-size: 13px;
        }
        .rspb-alert-danger ul {
            margin: 6px 0 0 18px;
            padding: 0;
        }

        /* Form Footer */
        .rspb-form-foot {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }
        .rspb-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            font-size: 13.5px;
            font-weight: 600;
            color: #475569;
            background: #f1f5f9;
            border-radius: 10px;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }
        .rspb-btn-cancel:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
        .rspb-btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10.5px 22px;
            font-size: 13.5px;
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.24);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .rspb-btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.32);
        }
        .rspb-btn-submit svg {
            width: 17px;
            height: 17px;
        }
    </style>

    <div class="rspb-container">
        <div class="rspb-form-card">

            <div class="rspb-form-head">
                <div class="rspb-form-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="rspb-form-head-title">Formulir Biodata &amp; Penempatan Pegawai</h3>
                    <p class="rspb-form-head-desc">Pastikan NIK dan penempatan unit kerja sudah sesuai dengan SK/data kepegawaian.</p>
                </div>
            </div>

            <div class="rspb-form-body">

                @if ($errors->any())
                    <div class="rspb-alert-danger">
                        <strong>Periksa kembali inputan berikut:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

              <form action="{{ route('employees.store') }}" method="POST">
    @csrf

    <div class="rspb-grid-2">

        <!-- NIK -->
        <div class="rspb-field">
            <label for="nik" class="rspb-label">
                NIK <span class="rspb-req">*</span>
            </label>
            <input type="text"
                   id="nik"
                   name="nik"
                   value="{{ old('nik') }}"
                   placeholder="Contoh: 6471012345670001 atau NIP/NIK internal"
                   class="rspb-input @error('nik') rspb-input-error @enderror"
                   required>
            <span class="rspb-hint">Masukkan nomor identitas unik pegawai.</span>
            @error('nik')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>

        <!-- Nomor Pegawai -->
    <div class="rspb-field">
        <label for="nomor_pegawai" class="rspb-label">
            Nomor Pegawai
        </label>
        <input type="text"
               id="nomor_pegawai"
               name="nomor_pegawai"
               value="{{ old('nomor_pegawai', $employee->nomor_pegawai ?? '') }}"
               placeholder="Contoh: RSPB-00123"
               class="rspb-input @error('nomor_pegawai') rspb-input-error @enderror">
        <span class="rspb-hint">Nomor induk internal pegawai (tidak boleh sama).</span>
        @error('nomor_pegawai')
            <span class="rspb-error-msg">{{ $message }}</span>
        @enderror
    </div>

        <!-- Nama Pegawai -->
        <div class="rspb-field">
            <label for="nama" class="rspb-label">
                Nama Pegawai <span class="rspb-req">*</span>
            </label>
            <input type="text"
                   id="nama"
                   name="nama"
                   value="{{ old('nama') }}"
                   placeholder="Contoh: dr. Andi Wijaya / Budi Santoso, S.Kep"
                   class="rspb-input @error('nama') rspb-input-error @enderror"
                   required>
            <span class="rspb-hint">Nama lengkap beserta gelar bila ada.</span>
            @error('nama')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email -->
        <div class="rspb-field">
            <label for="email" class="rspb-label">
                Email
            </label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Contoh: nama@rspertaminabalikpapan.com"
                   class="rspb-input @error('email') rspb-input-error @enderror">
            @error('email')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>

        <!-- Telepon -->
        <div class="rspb-field">
            <label for="telepon" class="rspb-label">
                Telepon / No. HP
            </label>
            <input type="text"
                   id="telepon"
                   name="telepon"
                   value="{{ old('telepon') }}"
                   placeholder="Contoh: 081234567890"
                   class="rspb-input @error('telepon') rspb-input-error @enderror">
            @error('telepon')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>

        <!-- Tanggal Lahir -->
        <div class="rspb-field">
            <label for="tanggal_lahir" class="rspb-label">
                Tanggal Lahir <span class="rspb-req">*</span>
            </label>
            <input type="date"
                   id="tanggal_lahir"
                   name="tanggal_lahir"
                   value="{{ old('tanggal_lahir') }}"
                   class="rspb-input @error('tanggal_lahir') rspb-input-error @enderror">
            <span class="rspb-hint">Digunakan untuk menghitung masa pensiun usia 56 tahun (PWTT).</span>
            @error('tanggal_lahir')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>

        <!-- Status Pegawai -->
        <div class="rspb-field">
            <label for="status_pegawai" class="rspb-label">
                Status Pegawai <span class="rspb-req">*</span>
            </label>
            <select id="status_pegawai"
                    name="status_pegawai"
                    class="rspb-select @error('status_pegawai') rspb-input-error @enderror"
                    required>
                <option value="PWTT" {{ old('status_pegawai', 'PWTT') == 'PWTT' ? 'selected' : '' }}>PWTT</option>
                <option value="PWT" {{ old('status_pegawai') == 'PWT' ? 'selected' : '' }}>PWT</option>
                <option value="PWT Project" {{ old('status_pegawai') == 'PWT Project' ? 'selected' : '' }}>PWT Project</option>
            </select>
            @error('status_pegawai')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>

        <!-- Unit Kerja -->
        <div class="rspb-field">
            <label for="unit_id" class="rspb-label">
                Unit Kerja <span class="rspb-req">*</span>
            </label>
            <select id="unit_id"
                    name="unit_id"
                    class="rspb-select @error('unit_id') rspb-input-error @enderror"
                    required>
                <option value="">-- Pilih Unit Kerja --</option>
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                        {{ $unit->nama_unit }}
                    </option>
                @endforeach
            </select>
            @error('unit_id')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>

        <!-- Jabatan -->
        <div class="rspb-field">
            <label for="position_id" class="rspb-label">
                Jabatan <span class="rspb-req">*</span>
            </label>
            <select id="position_id"
                    name="position_id"
                    class="rspb-select @error('position_id') rspb-input-error @enderror"
                    required>
                <option value="">-- Pilih Jabatan --</option>
                @foreach($positions as $position)
                    <option value="{{ $position->id }}" {{ old('position_id') == $position->id ? 'selected' : '' }}>
                        {{ $position->nama_jabatan }}
                    </option>
                @endforeach
            </select>
            @error('position_id')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>

    </div>

    <!-- Khusus PWT dan PWT Project: Awal Kontrak & Akhir Kontrak -->
    <div id="contractFields" class="rspb-grid-2" style="margin-top: 16px; display: none;">
        <div class="rspb-field">
            <label for="awal_kontrak" class="rspb-label">
                Awal Kontrak <span class="rspb-req">*</span>
            </label>
            <input type="date"
                   id="awal_kontrak"
                   name="awal_kontrak"
                   value="{{ old('awal_kontrak') }}"
                   class="rspb-input @error('awal_kontrak') rspb-input-error @enderror">
            @error('awal_kontrak')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>

        <div class="rspb-field">
            <label for="akhir_kontrak" class="rspb-label">
                Akhir Kontrak <span class="rspb-req">*</span>
            </label>
            <input type="date"
                   id="akhir_kontrak"
                   name="akhir_kontrak"
                   value="{{ old('akhir_kontrak') }}"
                   class="rspb-input @error('akhir_kontrak') rspb-input-error @enderror">
            @error('akhir_kontrak')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- Khusus PWTT: Awal Kontrak & Masa Pensiun Otomatis (Usia 56 Tahun) -->
    <div id="pwttFields" class="rspb-grid-2" style="margin-top: 16px; display: none;">
        <div class="rspb-field">
            <label for="awal_kontrak_pwtt" class="rspb-label">
                Awal Kontrak <span class="rspb-req">*</span>
            </label>
            <input type="date"
                   id="awal_kontrak_pwtt"
                   name="awal_kontrak"
                   value="{{ old('awal_kontrak') }}"
                   class="rspb-input @error('awal_kontrak') rspb-input-error @enderror">
            @error('awal_kontrak')
                <span class="rspb-error-msg">{{ $message }}</span>
            @enderror
        </div>

        <div class="rspb-field">
            <label for="tanggal_pensiun_preview" class="rspb-label">
                Masa Pensiun (Usia 56 Tahun)
            </label>
            <input type="date"
                   id="tanggal_pensiun_preview"
                   readonly
                   class="rspb-input"
                   style="background-color: #f8fafc; color: #334155;">
            <span class="rspb-hint">Otomatis terhitung 56 tahun dari tanggal lahir (atau awal kontrak jika tanggal lahir kosong).</span>
        </div>
    </div>

    <div class="rspb-form-foot">
        <a href="{{ route('employees.index') }}" class="rspb-btn-cancel">
            Batal
        </a>
        <button type="submit" class="rspb-btn-submit">
            <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <span>Simpan Data Pegawai</span>
        </button>
    </div>

</form>

            </div>
        </div>
    </div>

    
<script>
    (function () {
        const statusSelect = document.getElementById('status_pegawai');
        const birthInput = document.getElementById('tanggal_lahir');
        const contractBox = document.getElementById('contractFields');
        const pwttBox = document.getElementById('pwttFields');
        const awalContract = document.getElementById('awal_kontrak');
        const akhirContract = document.getElementById('akhir_kontrak');
        const awalPwtt = document.getElementById('awal_kontrak_pwtt');
        const pensiunPreview = document.getElementById('tanggal_pensiun_preview');

        function hitungPensiunDariTanggalLahir() {
            if (!pensiunPreview) return;

            if (!birthInput || !birthInput.value) {
                pensiunPreview.value = '';
                return;
            }

            const parts = birthInput.value.split('-').map(Number);
            if (parts.length !== 3) {
                pensiunPreview.value = '';
                return;
            }

            const [year, month, day] = parts;
            if (!year || !month || !day) {
                pensiunPreview.value = '';
                return;
            }

            const pensiunYear = year + 56;
            const lastDayOfMonth = new Date(pensiunYear, month, 0).getDate();
            const safeDay = Math.min(day, lastDayOfMonth);

            const mm = String(month).padStart(2, '0');
            const dd = String(safeDay).padStart(2, '0');
            pensiunPreview.value = `${pensiunYear}-${mm}-${dd}`;
        }

        function syncStatusUI() {
            const status = statusSelect ? statusSelect.value : '';
            const isContract = (status === 'PWT' || status === 'PWT Project');
            const isPwtt = (status === 'PWTT');

            if (contractBox) contractBox.style.display = isContract ? 'grid' : 'none';
            if (pwttBox) pwttBox.style.display = isPwtt ? 'grid' : 'none';

            if (awalContract) {
                awalContract.disabled = !isContract;
                awalContract.required = isContract;
            }
            if (akhirContract) {
                akhirContract.disabled = !isContract;
                akhirContract.required = isContract;
            }
            if (awalPwtt) {
                awalPwtt.disabled = !isPwtt;
                awalPwtt.required = isPwtt;
            }

            if (isPwtt) {
                hitungPensiunDariTanggalLahir();
            } else if (pensiunPreview) {
                pensiunPreview.value = '';
            }
        }

        if (statusSelect) statusSelect.addEventListener('change', syncStatusUI);
        if (birthInput) {
            birthInput.addEventListener('change', hitungPensiunDariTanggalLahir);
            birthInput.addEventListener('input', hitungPensiunDariTanggalLahir);
        }

        syncStatusUI();
    })();
</script>
</x-app-layout>