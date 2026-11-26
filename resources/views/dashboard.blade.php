<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 tracking-tight">
                    e-File Kepegawaian RSPB
                </h2>
                <p class="text-sm text-slate-500">Dashboard Monitoring Arsip & Legalitas Tenaga Kesehatan</p>
            </div>
            <div class="flex items-center gap-2 text-xs font-medium text-slate-600 bg-white px-3.5 py-2 rounded-lg border border-slate-200 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Banner -->
            <div class="relative overflow-hidden bg-gradient-to-r from-sky-600 via-blue-600 to-indigo-700 rounded-2xl shadow-lg p-6 sm:p-8 text-white">
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-white backdrop-blur-sm mb-3">
                        Sistem Arsip Digital Terpadu
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-bold tracking-tight">
                        Selamat Datang, {{ Auth::user()->name ?? 'Admin Kepegawaian' }}!
                    </h3>
                    <p class="mt-2 text-blue-100 text-sm sm:text-base leading-relaxed">
                        Kelola berkas kepegawaian, pantau masa berlaku STR & SIP secara berkala, dan temukan dokumen arsip rumah sakit dalam satu pintu.
                    </p>
                </div>
                <!-- Dekorasi Latar Belakang -->
                <div class="hidden lg:block absolute right-8 -bottom-6 opacity-15">
                    <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 11h-4v4h-4v-4H6v-4h4V6h4v4h4v4z"/>
                    </svg>
                </div>
            </div>

            <!-- Kartu Statistik (4 Kolom) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                <!-- Card 1: Total Pegawai -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Pegawai</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-2">
                                {{ $totalPegawai ?? 0 }}
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Medis & Non-Medis</span>
                        <a href="#" class="text-blue-600 font-semibold hover:underline">Lihat Data &rarr;</a>
                    </div>
                </div>

                <!-- Card 2: Total Dokumen -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Dokumen</p>
                            <p class="text-3xl font-extrabold text-slate-800 mt-2">
                                {{ $totalDokumen ?? 0 }}
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Arsip Digital Tersimpan</span>
                        <a href="#" class="text-emerald-600 font-semibold hover:underline">Kelola Arsip &rarr;</a>
                    </div>
                </div>

                <!-- Card 3: STR Akan Habis -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">STR Akan Habis</p>
                            <p class="text-3xl font-extrabold text-amber-600 mt-2">
                                {{ $strAkanHabis ?? 0 }}
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-amber-600/80 font-medium">Perlu Perpanjangan</span>
                        <a href="#" class="text-amber-600 font-semibold hover:underline">Cek Detail &rarr;</a>
                    </div>
                </div>

                <!-- Card 4: SIP Akan Habis -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">SIP Akan Habis</p>
                            <p class="text-3xl font-extrabold text-rose-600 mt-2">
                                {{ $sipAkanHabis ?? 0 }}
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-rose-600/80 font-medium">Prioritas Tindak Lanjut</span>
                        <a href="#" class="text-rose-600 font-semibold hover:underline">Cek Detail &rarr;</a>
                    </div>
                </div>

            </div>

            <!-- Menu Fitur Utama (Grid 4 Kartu Navigasi) -->
            <div>
                <h4 class="text-base font-bold text-slate-800 mb-3">Akses Cepat Modul</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                    <a href="#" class="flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/80 hover:border-blue-400 hover:shadow-md transition-all group">
                        <div class="p-3 rounded-lg bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Data Pegawai</h5>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Master biodata, unit kerja, jabatan, & status kepegawaian.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/80 hover:border-emerald-400 hover:shadow-md transition-all group">
                        <div class="p-3 rounded-lg bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">Dokumen Kepegawaian</h5>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Upload & arsip SK, ijazah, sertifikat pelatihan, & KTP.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/80 hover:border-amber-400 hover:shadow-md transition-all group">
                        <div class="p-3 rounded-lg bg-amber-50 text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="font-bold text-slate-800 group-hover:text-amber-600 transition-colors">Monitoring STR & SIP</h5>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Pantau masa berlaku izin praktik & surat tanda registrasi.</p>
                        </div>
                    </a>

                    <a href="#" class="flex items-start gap-4 p-5 bg-white rounded-xl border border-slate-200/80 hover:border-indigo-400 hover:shadow-md transition-all group">
                        <div class="p-3 rounded-lg bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">Laporan & Pencarian</h5>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Cari cepat arsip pegawai & cetak rekapitulasi berkas.</p>
                        </div>
                    </a>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>