<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documents = [
            // Dokumen Identitas Dasar
            ['nama_dokumen' => 'KTP', 'wajib' => 1, 'punya_expired' => 0],
            ['nama_dokumen' => 'KK', 'wajib' => 1, 'punya_expired' => 0],
            ['nama_dokumen' => 'NPWP', 'wajib' => 1, 'punya_expired' => 0],

            // File Pekerja Utama (Urutan 1 - 17 sesuai SPO)
            ['nama_dokumen' => '1. Daftar Riwayat Hidup Singkat', 'wajib' => 1, 'punya_expired' => 0],
            ['nama_dokumen' => '2. Primary Resource', 'wajib' => 1, 'punya_expired' => 0],
            ['nama_dokumen' => '3. STR & SIP', 'wajib' => 1, 'punya_expired' => 1],
            ['nama_dokumen' => '4. Penilaian dan Sertifikat Kompetensi', 'wajib' => 0, 'punya_expired' => 1],
            ['nama_dokumen' => '5. Penugasan dan Kewenangan Klinis', 'wajib' => 0, 'punya_expired' => 1],
            ['nama_dokumen' => '6. SK (Pengangkatan / Jabatan / Mutasi)', 'wajib' => 1, 'punya_expired' => 0],
            ['nama_dokumen' => '7. Uraian Jabatan', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => '8. Surat Perintah dan Surat Tugas', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => '9. Sertifikat Pelatihan', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => '10. SMK dan Merit Increase', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => '11. Usulan dan Surat Kenaikan Golongan', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => '12. Hasil Pemeriksaan Kesehatan Berkala (MCU)', 'wajib' => 0, 'punya_expired' => 1],
            ['nama_dokumen' => '13. Surat Peringatan dan Surat Teguran', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => '14. Kontrak Kerja', 'wajib' => 0, 'punya_expired' => 1],
            ['nama_dokumen' => '15. Proses Seleksi Penerimaan Pekerja', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => '16. Berkas Surat Lamaran', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => '17. SK Pensiun dan Berkas Pensiun', 'wajib' => 0, 'punya_expired' => 0],

            // File Pekerja Pendukung (Klinis / Komite)
            ['nama_dokumen' => 'Pendukung - Kredensial/Rekredensial (STR & SIP)', 'wajib' => 0, 'punya_expired' => 1],
            ['nama_dokumen' => 'Pendukung - Ijazah/Sertifikat Pendidikan', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => 'Pendukung - Sertifikat Kompetensi', 'wajib' => 0, 'punya_expired' => 1],
            ['nama_dokumen' => 'Pendukung - Sertifikat Pelatihan/Seminar Relevan', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => 'Pendukung - Hasil Kredensial/Rekredensial', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => 'Pendukung - Rekomendasi Kewenangan Klinis', 'wajib' => 0, 'punya_expired' => 1],
            ['nama_dokumen' => 'Pendukung - Clinical Privilege (SPK & RKK)', 'wajib' => 0, 'punya_expired' => 1],
            ['nama_dokumen' => 'Pendukung - Evaluasi Kinerja Profesi (OPPE)', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => 'Pendukung - Dokumen Audit Medis', 'wajib' => 0, 'punya_expired' => 0],
            ['nama_dokumen' => 'Pendukung - Dokumentasi Subkomite Kredensial/Mutu/Etik', 'wajib' => 0, 'punya_expired' => 0],
        ];

        foreach ($documents as $doc) {
            DB::table('document_types')->updateOrInsert(
                ['nama_dokumen' => $doc['nama_dokumen']],
                [
                    'wajib' => $doc['wajib'],
                    'punya_expired' => $doc['punya_expired'],
                ]
            );
        }
    }
}