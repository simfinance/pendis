# Analisis Skema Basis Data untuk Integrasi SOP OKH

Tanggal pemeriksaan: 9 Desember 2026
Waktu pemeriksaan: 19.55 WIB
Sumber: ekspor SQL `pent6488_pendisconnect` yang diberikan pada Project.

## Ringkasan

Ekspor SQL menggambarkan struktur aplikasi yang sedang digunakan. Struktur ini dapat menjadi dasar integrasi bertahap, tetapi belum menyediakan penyimpanan khusus untuk identitas SOP, tahapan aktif SOP, keputusan cabang, maupun penugasan pelaksana berdasarkan jabatan dalam SOP.

Pemeriksaan ini hanya membaca struktur dan contoh data. Tidak ada koneksi atau perubahan terhadap basis data aktif.

## Temuan tabel

| Tabel | Struktur yang relevan | Dampak terhadap integrasi SOP |
|---|---|---|
| `submissions` | `id_master_layanan`, `jenis_dokumen`, `tipe_pengajuan`, `status`, `created_by` | Belum ada kolom kode SOP atau nomor tahapan aktif. |
| `master_layanan` | `id`, `nama_layanan`, `is_deleted` | Dapat menjadi petunjuk layanan yang sudah ada, tetapi bukan relasi eksplisit ke SOP. |
| `master_jenis_dokumen` | `id_master_layanan`, `nama_dokumen` | Mengelompokkan jenis dokumen berdasarkan layanan. Bukan master jenis pengajuan. |
| `master_jenis_pengajuan` | `id`, `nama_pengajuan`, `catatan`, `is_deleted` | Belum memiliki kolom unit bidang atau kode SOP. Data saat ekspor hanya memuat dua jenis pengajuan lama. |
| `master_unit_kerja` | `id`, `nama_unit_kerja` | Menyimpan unit pemohon, bukan unit pemilik SOP atau unit pelaksana internal. |
| `users` | `id`, `role_id`, `user`, `nama`, `email`, `is_active` | Role umum tersedia, tetapi jabatan seperti Sekretaris, Ketua Tim, Kasubtim, dan Pelaksana/Fungsional belum direpresentasikan sebagai penugasan SOP. |
| `history` | `id_submission`, `activity`, `status_tujuan`, `catatan`, `userid` | Dapat merekam aktivitas umum. Belum memiliki kolom khusus kode SOP, nomor tahap, keputusan cabang, dan tujuan pengembalian tahap. |
| `submissions_verifikasi`, `submission_review`, `submission_legal`, `submission_approval` | Tabel proses lama per tahap | Menunjukkan proses lama yang sudah terpisah. Jangan menggantinya dengan alur SOP tanpa migrasi dan kompatibilitas yang dirancang. |

## Batasan yang ditemukan

1. Dump tidak mendefinisikan foreign key untuk relasi antar tabel utama.
2. `submissions.tipe_pengajuan` bertipe teks dan contoh datanya berupa angka dalam bentuk string. Relasi ke `master_jenis_pengajuan.id` perlu diverifikasi pada kode aplikasi sebelum dipakai sebagai kontrak.
3. `master_jenis_pengajuan` tidak dapat membatasi sembilan jenis pengajuan baru hanya untuk Unit Kepegawaian tanpa mekanisme pemetaan tambahan.
4. `users.role_id` hanya menunjukkan kelompok akses umum. Pemetaan role tersebut ke aktor pada setiap SOP belum tersedia.
5. Tabel `history` tidak cukup untuk merekonstruksi keputusan bercabang secara terstruktur tanpa metadata tambahan.
6. Ekspor ini memuat data contoh dan konfigurasi SMTP. Nilai sensitif dari data tersebut tidak disalin ke dokumentasi ini.

## Keputusan teknis

- Pertahankan tabel dan alur lama agar pengajuan yang sudah berjalan tidak berubah.
- Jangan menulis sembilan jenis pengajuan langsung ke tabel master sebelum mekanisme pembatasan Unit Kepegawaian tersedia.
- Jangan mengasumsikan bahwa `id_master_layanan` sendirian sudah menjadi identitas SOP.
- Integrasi runtime SOP harus memakai penyimpanan tambahan yang eksplisit dan bersifat aditif, dengan relasi ke `submissions`.
- Penugasan aktor SOP perlu dirancang terpisah dari `role_id` umum sampai aturan pengguna/unit pelaksana dikonfirmasi.
- Semua perubahan skema harus berupa migration yang dapat ditinjau dan diuji; tidak ada perubahan database yang dijalankan dalam task ini.

## Langkah berikutnya

Task implementasi berikutnya adalah merancang migration aditif untuk mengaitkan pengajuan dengan definisi SOP dan mencatat riwayat tahapan/keputusan. Sebelum membuat mekanisme penugasan otomatis, perlu dipastikan bagaimana akun pengguna internal dipetakan ke jabatan SOP.
