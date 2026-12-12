# Checkpoint PENDIS

## 10 Desember 2026 — Keputusan teknis dan urutan pelaksanaan

- Keputusan teknis pembatasan akses empat divisi disetujui dan didokumentasikan.
- Empat divisi pemroses dan enam SOP tetap menjadi batas pekerjaan.
- Unit pemohon, divisi akun pengguna, dan unit tujuan pengajuan dipisahkan.
- Unit tujuan default mengikuti divisi akun pemohon, tetapi tetap dapat dipilih ulang.
- Akses daftar, detail, tindakan, dokumen, dan riwayat dibatasi di backend berdasarkan unit tujuan.
- Admin memiliki akses lintas divisi.
- Workflow existing dipertahankan; tidak membangun workflow engine baru.
- Digitalisasi dibatasi pada aktivitas yang memang memerlukan interaksi di PENDIS sesuai SOP.
- Staging tidak disentuh.
- Dokumen keputusan: `docs/KEPUTUSAN-TEKNIS-PEMBATASAN-AKSES-DIVISI.md`.
- Urutan kerja: `docs/URUTAN-PELAKSANAAN-KERJA-PENDIS.md`.
- Status saat keputusan dicatat: dokumentasi keputusan dan rencana kerja; implementasi kode dan pengujian belum dilakukan.
- Waktu pencatatan awal: 10 Desember 2026, 21:24 WIB.

## 12 Desember 2026 — Tahap 1: Baseline dan pemeriksaan teknis

- Status: **SELESAI — pemeriksaan statis repository dan snapshot SQL.**
- Branch sumber: `main`.
- Commit dasar yang diperiksa: `181720b54a46823887f02ee52446f5b4d120a591`.
- Ruang kerja aplikasi: `machine/`; staging tidak diubah.
- Pemeriksaan meliputi struktur Laravel, composer, routes, middleware, controller, model, view, migration, serta snapshot SQL database yang tersedia.
- Ditemukan Laravel 7.x dan struktur migration yang belum merepresentasikan skema khusus aplikasi.
- Ditemukan bahwa `master_unit_kerja` berisi unit pemohon, bukan empat divisi pemroses.
- Ditemukan bahwa belum ada atribut divisi pada model/akun pengguna dan belum ada unit tujuan pada submission/form.
- Ditemukan bahwa middleware `auth` belum membatasi akses berdasarkan role/divisi pada endpoint workflow, detail, proses, dokumen, dan riwayat.
- Jalur tambahan yang perlu diperhitungkan: tracking publik dan detail notifikasi yang mengambil submission.
- Dicatat risiko role default akun baru (`role_id = 1`, Admin pada komentar skema) dan belum terlihatnya pemeriksaan `is_active` pada method login.
- Dicatat ketidakkonsistenan status Legal Drafting dan Approval Pimpinan untuk diverifikasi terhadap enam SOP sebelum perubahan workflow.
- Daftar file utama yang menjadi titik pemeriksaan implementasi dicatat pada laporan baseline.
- Laporan lengkap: `docs/BASELINE-PEMERIKSAAN-TEKNIS-PENDIS.md`.
- Pengujian runtime/integrasi belum dilakukan. Database aktif tidak terhubung; skema yang dibaca berasal dari snapshot SQL bertanggal 9 Desember 2026. Kecocokan snapshot dengan database produksi belum dapat dipastikan.
- Perubahan kode, migration, dan data: **tidak ada**.
- Waktu penyelesaian pemeriksaan dan pencatatan checkpoint: **12 Desember 2026, 07:23:03 WIB**.
- Commit laporan baseline: `31023379bd8465f87a00c28894bcff99c7737abb`.

### Gerbang sebelum Tahap 2

1. Verifikasi skema dan konfigurasi database aktif.
2. Konfirmasi apakah tracking publik memang harus tetap menampilkan data lintas divisi.
3. Pastikan mekanisme penetapan role akun baru agar akun petugas tidak otomatis menjadi Admin.
4. Setelah ketiga hal tersebut jelas, lanjutkan definisi master empat divisi dan atribut divisi pengguna.

