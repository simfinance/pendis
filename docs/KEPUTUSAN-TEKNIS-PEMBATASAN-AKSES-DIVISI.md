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

Nama kolom dan tipe data ditentukan berdasarkan skema export database aktif. Perubahan struktur database disediakan sebagai skrip SQL eksplisit untuk dieksekusi langsung pada MariaDB; Laravel migration tidak digunakan. Perubahan harus kompatibel dengan data lama dan tidak menghapus kolom existing.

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
2. Tambahkan atribut divisi pengguna dan unit tujuan pengajuan melalui skrip SQL eksplisit; jangan membuat atau menjalankan Laravel migration.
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


## 11. Pemisahan role aplikasi dan aktor SOP

- `menu_group` tetap digunakan untuk role dan hak akses aplikasi.
- Jabatan/lane dalam SOP (Pelaksana/Fungsional, Kasubtim, Ketua Tim, Sekretaris, Direktur, dan Direktur Jenderal) bukan role aplikasi baru.
- Untuk setiap pengajuan SOP, penanggung jawab langkah ditetapkan kepada akun pengguna tertentu dalam divisi pemroses yang sesuai.
- Tidak dibuat tabel role khusus per jabatan SOP, editor workflow, atau workflow engine dinamis.
- Enam alur ditulis statis dan eksplisit. Riwayat aktivitas menggunakan tabel `history` existing sejauh struktur aktual mendukung.
- Persetujuan, paraf, dan pengesahan pejabat tidak dianggap sebagai tanda tangan digital PENDIS. Dokumen hasil proses diunggah pada checkpoint digital yang relevan; tidak membangun tanda tangan elektronik.
- Aktivitas manual atau eksternal tidak dicatat sebagai event yang seolah-olah dilakukan di PENDIS.
- Pilihan ini merupakan pendekatan implementasi minimum untuk menjaga biaya pengembangan dan pemeliharaan tetap rendah.


## 12. Keputusan final: PENDIS sebagai aplikasi ticketing dengan eskalasi

Tanggal keputusan: 12 Desember 2026, 14:11 WIB
Status: **Mengikat dan menggantikan ketentuan teknis sebelumnya yang bertentangan.**

PENDIS diperlakukan sebagai aplikasi ticketing sederhana. Satu pengajuan adalah satu tiket yang bergerak lurus mengikuti urutan aktivitas pada SOP terkait sampai selesai.

1. Pemohon membuat tiket dan menentukan divisi/unit tujuan.
2. Setelah tiket masuk, hanya user aktif yang menjadi bagian dari divisi tujuan yang dapat melihat dan menangani tiket tersebut. Pemeriksaan ini wajib dilakukan di backend untuk daftar, detail, tindakan, dokumen, dan riwayat.
3. User dalam divisi terkait menangani tiket dan meneruskannya melalui eskalasi berurutan sesuai SOP. Urutan aktivitas SOP tetap menjadi acuan; tidak dibuat workflow engine, konfigurasi lane, atau penugasan role per langkah.
4. Hak menangani tiket ditentukan oleh keanggotaan divisi tujuan dan hak akses aplikasi yang sudah ada. Tidak ada penguncian tindakan berdasarkan ID akun tertentu atau pemetaan jabatan SOP ke `menu_group` untuk setiap langkah.
5. Approval pejabat dilakukan melalui aksi approval di aplikasi pada titik yang ditentukan SOP. Tidak diperlukan paraf digital atau tanda tangan elektronik.
6. Jika tiket dikembalikan, tiket kembali kepada pemohon dengan catatan perbaikan. Setelah diajukan ulang, proses dimulai dari langkah pertama; riwayat dan dokumen sebelumnya tetap disimpan.
7. Setelah seluruh urutan selesai, tiket ditandai selesai. Tracking publik tetap mengikuti keputusan sebelumnya dan dapat lintas divisi.
8. Admin tetap memiliki akses lintas divisi untuk administrasi. Akses tersebut tidak mengubah aturan bahwa penanganan operasional tiket dilakukan oleh divisi tujuan.

Ketentuan ini menyederhanakan dan menggantikan rancangan penanggung jawab/role khusus per langkah pada Bagian 11. Detail aktivitas enam SOP tetap dirujuk dari dokumen sumber, tetapi implementasi aplikasinya cukup berupa tiket, status/urutan eskalasi, catatan, lampiran, approval, dan riwayat.

Kolom `sop_required_role_id` dan service `SopWorkflowAuthorization` yang sempat disiapkan bukan dasar otorisasi final dan tidak boleh dihubungkan ke endpoint atau dijadikan syarat per langkah. Evaluasi untuk tidak menggunakan/membersihkan persiapan teknis tersebut dilakukan saat implementasi ticketing berikutnya, tanpa mengubah database aktif secara sepihak.
