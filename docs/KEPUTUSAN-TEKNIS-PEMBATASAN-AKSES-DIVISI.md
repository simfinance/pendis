# Keputusan Teknis — Pembatasan Akses Berdasarkan Divisi

Tanggal keputusan: 10 Desember 2026
Status: Disetujui sebagai acuan implementasi

## 1. Prinsip pelaksanaan

Melanjutkan aplikasi dari branch `main` dengan perubahan minimum. Mempertahankan struktur, fitur, dan workflow existing selama masih memenuhi kebutuhan. Tidak membangun ulang aplikasi atau membuat workflow engine baru.

Sumber kode tunggal adalah repository ini. Implementasi aplikasi berada pada `machine/`. Folder staging tidak termasuk pekerjaan dan tidak boleh diubah.

## 2. Ruang lingkup SOP

Empat divisi pemroses dan enam SOP yang menjadi batas pekerjaan:

| Divisi | SOP |
|---|---|
| Kepegawaian | SOP 07 Mutasi Jabatan Fungsional Pustakawan; SOP 10 Mutasi Jabatan Fungsional Penerjemah |
| Hukum | SOP 01 Telaah Surat Keputusan Direktur Jenderal Pendidikan Islam |
| Kerja Sama | SOP 01 Telaah Nota Kesepahaman MoU dan Perjanjian Kerja Sama dari Direktorat Bidang Pendidikan Islam |
| Ortala | SOP 09 Pengusulan Perubahan Ortaker PTKIN; SOP 17 Pelaksanaan Survei Kepuasan Masyarakat (SKM) |

Sembilan jenis pengajuan baru merupakan penambahan master jenis pengajuan. Penambahan jenis tidak otomatis membuat workflow baru. Workflow hanya mengikuti SOP yang termasuk ruang lingkup pekerjaan.

## 3. Pemisahan identitas data

Tiga konsep berikut wajib dipisahkan:

- **Divisi akun pengguna**: divisi tempat petugas bekerja.
- **Unit pemohon**: unit asal pihak yang mengajukan; makna existing dipertahankan.
- **Unit tujuan**: divisi yang bertanggung jawab memproses pengajuan.

Tidak boleh menggunakan `unit_pemohon` sebagai pengganti divisi petugas atau unit tujuan.

## 4. Perubahan data minimum

Rencana perubahan:

- Menambahkan atribut divisi pada akun pengguna.
- Menambahkan atribut unit tujuan pada pengajuan.
- Menggunakan empat divisi pemroses yang disepakati.
- Admin menetapkan divisi setiap petugas.
- Admin memiliki kewenangan lintas divisi.

Nama kolom, tipe data, dan strategi migration final ditentukan setelah pemeriksaan skema aktual di branch kerja. Perubahan harus kompatibel dengan data lama dan tidak menghapus kolom existing.

## 5. Form pengajuan

- Unit tujuan otomatis terisi berdasarkan divisi akun pemohon.
- Pemohon tetap dapat memilih unit tujuan lain dari empat divisi.
- Unit tujuan divalidasi di backend.
- Unit pemohon dan unit tujuan disimpan secara terpisah.
- Setelah pengajuan disimpan, unit tujuan menjadi pemilik pengajuan.

## 6. Otorisasi

Akses dibatasi berdasarkan unit tujuan pada seluruh jalur yang relevan:

- Daftar pengajuan.
- Detail pengajuan.
- Tindakan pemrosesan.
- Akses lihat dan unduh dokumen.
- Riwayat pengajuan.

Validasi wajib dilakukan di backend/controller atau lapisan otorisasi yang digunakan endpoint. Menyembunyikan menu atau tombol saja tidak cukup. Admin tetap dapat mengakses lintas divisi.

Akun petugas yang belum memiliki divisi tidak boleh memperoleh akses pemrosesan lintas divisi. Pengajuan lama yang belum memiliki unit tujuan tidak boleh otomatis dianggap milik divisi tertentu; admin menetapkan unit tujuan untuk data lama yang masih perlu diproses.

## 7. Workflow dan digitalisasi

Workflow existing di main dipertahankan:

1. Verifikasi OKH.
2. Reviu Substansi.
3. Legal Drafting.
4. Approval Pimpinan.

Penyesuaian workflow hanya dilakukan jika pencocokan terhadap SOP membuktikan ada kebutuhan yang tidak didukung proses existing. Tidak membuat enam workflow baru secara otomatis.

Untuk persetujuan yang memang dilakukan di PENDIS, klik Submit dapat sekaligus menjadi persetujuan dan meneruskan pengajuan ke tahap berikutnya. Tidak menambahkan tahap persetujuan yang tidak diminta SOP.

Aktivitas manual, aktivitas pada aplikasi eksternal, dan aktivitas yang tidak memerlukan interaksi digital di PENDIS tidak dibuat menjadi status, tombol, atau riwayat semu.

## 8. Tidak termasuk ruang lingkup

- Workflow engine dinamis atau editor SOP.
- Pembuatan ulang aplikasi.
- Tanda tangan elektronik baru.
- Pelacakan aktivitas offline.
- Penggabungan branch eksperimen workflow secara otomatis.
- Perubahan pada folder staging.
- Implementasi SOP di luar enam SOP yang ditetapkan.

## 9. Urutan implementasi

1. Buat branch kerja dari main dan periksa kode serta skema aktual di `machine/`.
2. Tambahkan atribut divisi pengguna dan unit tujuan pengajuan melalui migration yang kompatibel.
3. Tambahkan pengaturan divisi pada manajemen pengguna.
4. Tambahkan pilihan unit tujuan pada form, dengan default dan validasi backend.
5. Terapkan pembatasan pada daftar, detail, tindakan, dokumen, dan riwayat.
6. Uji akses antar-divisi, admin, pengajuan baru, data lama, dan regresi workflow existing.
7. Commit perubahan dan perbarui checkpoint.

## 10. Kriteria penerimaan

- Admin dapat menetapkan divisi petugas.
- Empat divisi dapat dibedakan dengan benar.
- Unit tujuan terisi default sesuai divisi akun dan dapat dipilih ulang oleh pemohon.
- Unit pemohon dan unit tujuan tetap terpisah.
- Petugas hanya dapat melihat dan memproses pengajuan divisinya.
- Akses langsung melalui URL/request backend tetap ditolak jika tidak berwenang.
- Dokumen dan riwayat mengikuti aturan akses pengajuan.
- Admin tetap memiliki akses lintas divisi.
- Workflow existing tidak rusak.
- Data lama tetap aman.
- Perubahan tercatat dalam commit dan checkpoint.

---

Dokumen ini mencatat keputusan teknis dan batas implementasi. Dokumen ini bukan pernyataan bahwa perubahan kode telah selesai atau telah diuji.


## Addendum keputusan — Satu sumber data divisi

Tanggal: 12 Desember 2026

Keputusan terbaru pengguna memperbarui ketentuan pemisahan data pada bagian sebelumnya:

1. `master_divisi` menjadi satu-satunya master divisi yang digunakan fitur aplikasi.
2. Tidak ada fitur aktif yang boleh membaca atau menulis ke `master_unit_kerja`.
3. Form Pengajuan menggunakan `master_divisi` sebagai Divisi Pemohon.
4. Jenis Layanan dan Divisi Pemohon pada form hanya ditampilkan jika pasangan `division_id` dan `master_layanan_id` tersedia di `workflow_configs`.
5. Backend wajib memvalidasi pasangan konfigurasi yang sama sebelum menyimpan pengajuan.
6. Data lama pada `submissions.unit_pemohon` dipertahankan sebagai teks historis. Nilai ID lama dikonversi menjadi nama unit sebelum tabel `master_unit_kerja` dihapus. Data lama tidak dipetakan secara asumtif ke salah satu dari empat divisi.
7. Pengajuan baru menyimpan referensi divisi pada `submissions.divisi_pemohon_id`.
8. Fitur master Unit Kerja, controller, model, route, view, dan entri menu navigasinya dihentikan. Setelah backup, aktifkan maintenance mode, jalankan skrip migrasi penggantian tabel, deploy kode baru, lalu nonaktifkan maintenance mode. Skrip menyalin nama unit lama ke teks historis sebelum menghapus `master_unit_kerja`.

Addendum ini menjadi acuan terbaru dan menggantikan ketentuan sebelumnya yang menyatakan bahwa `master_unit_kerja` tetap menjadi master Unit Pemohon.


## Addendum lanjutan — Workflow dinamis dan identitas pemohon

Tanggal: 12 Desember 2026

Keputusan terbaru pengguna memperbarui bagian workflow dan identitas pengajuan:

1. `workflow_config_steps` menjadi satu-satunya sumber tahapan/status proses. Seluruh endpoint, daftar tugas, tampilan proses, dan transisi tahap statis diganti dengan alur generik berdasarkan urutan `urutan`.
2. `menu_group_id` pada setiap tahap menentukan kelompok petugas. Penerima tugas harus cocok dengan kelompok pada `menu_akses.menu_group_id` dan divisi akun pada `users.id_divisi` yang sama dengan divisi pengajuan.
3. Notifikasi aplikasi dikirim kepada penerima tugas yang cocok. Email hanya dikirim kepada penerima yang sama apabila konfigurasi SMTP berstatus aktif.
4. Konfigurasi workflow yang telah dipakai pengajuan tidak boleh diubah/hapus agar referensi tahapan dan riwayat pengajuan tetap stabil. Pengelolaan versi konfigurasi baru belum termasuk implementasi sederhana saat ini.
5. `master_status` dan kolom `submissions.status` dihentikan. Tahap aktif disimpan melalui `current_workflow_step_id`, konfigurasi yang dipakai melalui `workflow_config_id`, dan kondisi terminal melalui `submission_state`.
6. `nama_mitra` diganti dengan `nama_pemohon`; `email_mitra` diganti dengan `email_pemohon`.
7. `unit_pemohon` dinyatakan tidak digunakan lagi dan dihapus setelah seluruh referensi aplikasi diganti. Data pengajuan lama bersifat dummy sehingga tidak perlu dipertahankan pada kolom tersebut.
8. Tabel dan tampilan tahap statis (verifikasi, reviu, legal drafting, approval) dihentikan. Tugas petugas ditampilkan melalui satu antrean workflow generik.

Addendum ini menjadi keputusan terbaru untuk implementasi workflow dan menggantikan ketentuan terdahulu yang masih mempertahankan kolom `unit_pemohon` sebagai teks historis.
