# Urutan Pelaksanaan Kerja — PENDIS

Dokumen ini merupakan urutan kerja implementasi berdasarkan keputusan teknis pada `docs/KEPUTUSAN-TEKNIS-PEMBATASAN-AKSES-DIVISI.md`.

## Prinsip kendali pekerjaan

- Mulai dari kondisi terkini branch `main`; repository ini satu-satunya sumber kode.
- Perubahan aplikasi hanya pada direktori `machine/`.
- Jangan mengubah direktori staging.
- Jangan menggabungkan branch eksperimen workflow lama secara otomatis.
- Pertahankan fitur dan alur existing. Setiap perubahan harus memiliki alasan yang dapat ditelusuri ke keputusan teknis atau SOP dalam ruang lingkup.
- Kerjakan berurutan dan validasi setiap tahap sebelum lanjut.

## Tahap 1 — Baseline dan pemeriksaan teknis

1. Ambil kondisi terbaru branch `main`.
2. Inventarisasi struktur Laravel, route, controller, model, middleware, view, migration, dan konfigurasi yang terkait dengan pengguna, pengajuan, dokumen, riwayat, serta workflow.
3. Periksa export database aktif dan data yang sudah berjalan. Untuk perubahan struktur, gunakan skrip SQL eksplisit dan jangan gunakan Laravel migration.
4. Pastikan pemetaan role admin dan role petugas berdasarkan implementasi aktual.
5. Catat endpoint yang menampilkan, mengubah, mengunduh, atau mengakses riwayat pengajuan.
6. Cocokkan kebutuhan enam SOP dengan alur existing. Tandai hanya gap yang terbukti; jangan menambah tahap berdasarkan asumsi.
7. Buat catatan baseline dan daftar file yang akan disentuh sebelum implementasi.

**Gerbang selesai:** skema, role, endpoint, dan jalur akses yang akan dilindungi sudah teridentifikasi. Tidak ada perubahan kode sebelum baseline ini jelas.

## Tahap 2 — Definisi empat divisi pemroses

1. Tetapkan empat nilai divisi sesuai nama resmi yang disepakati:
   - Kepegawaian
   - Hukum
   - Kerja Sama
   - Ortala
2. Periksa apakah master referensi yang sesuai sudah tersedia dan dapat digunakan tanpa mengubah arti tabel existing.
3. Jika belum tersedia, tentukan penyimpanan referensi paling sederhana yang konsisten dengan struktur aplikasi dan database.
4. Pastikan master unit pemohon tetap memiliki fungsi existing dan tidak dipakai sebagai pengganti divisi pemroses.

**Gerbang selesai:** empat divisi memiliki identitas yang konsisten dan tidak tercampur dengan unit asal pemohon.

## Tahap 3 — Atribut divisi pada akun pengguna

1. Rancang skrip SQL kompatibel untuk menyimpan divisi petugas. Jangan gunakan Laravel migration.
2. Nilai awal akun lama harus nullable/tidak ditetapkan; jangan menebak divisi dari nama atau unit pemohon.
3. Perbarui model pengguna sesuai pola Laravel yang sudah digunakan.
4. Tambahkan pilihan divisi pada form tambah/edit pengguna di area admin.
5. Validasi bahwa hanya empat divisi yang dapat ditetapkan.
6. Pastikan admin tetap dapat mengelola seluruh divisi.
7. Pastikan akun petugas tanpa divisi tidak memperoleh akses pemrosesan lintas divisi.

**Gerbang selesai:** admin dapat menetapkan dan mengubah divisi petugas, dan data akun lama tetap aman.

## Tahap 4 — Unit tujuan pada pengajuan

1. Rancang skrip SQL kompatibel untuk menambahkan unit tujuan pada pengajuan. Jangan gunakan Laravel migration.
2. Biarkan data pengajuan lama yang belum memiliki unit tujuan tetap null sampai ditetapkan secara sah.
3. Tambahkan pilihan empat divisi pada form pengajuan.
4. Isi nilai awal dari divisi akun pengguna yang sedang mengajukan, jika tersedia.
5. Jika akun tidak memiliki divisi, jangan memilihkan divisi secara otomatis; pemohon harus memilih unit tujuan.
6. Izinkan pemohon memilih divisi tujuan lain dari empat pilihan.
7. Validasi nilai unit tujuan di backend, bukan hanya melalui dropdown.
8. Simpan unit tujuan terpisah dari `unit_pemohon`.

**Gerbang selesai:** pengajuan baru menyimpan unit pemohon dan unit tujuan secara terpisah serta valid.

## Tahap 5 — Pembatasan akses backend

1. Buat satu aturan otorisasi yang konsisten untuk menentukan apakah pengguna boleh mengakses pengajuan.
2. Admin dapat mengakses lintas divisi.
3. Petugas hanya dapat mengakses pengajuan dengan unit tujuan yang sama dengan divisi akunnya.
4. Pengajuan dengan unit tujuan null tidak ditampilkan kepada petugas divisi sampai admin menetapkan tujuannya.
5. Terapkan aturan pada query daftar pengajuan.
6. Terapkan ulang pemeriksaan pada endpoint detail; jangan mengandalkan filter daftar.
7. Terapkan pada semua tindakan pemrosesan dan perubahan status.
8. Terapkan pada endpoint dokumen, preview, dan unduhan.
9. Terapkan pada riwayat dan endpoint terkait.
10. Pastikan permintaan langsung melalui URL atau request buatan tidak dapat melewati pembatasan.

**Gerbang selesai:** uji akses lintas divisi ditolak di backend pada seluruh jalur yang relevan, sedangkan admin tetap dapat mengakses.

## Tahap 6 — Penanganan data lama

1. Buat daftar pengajuan lama yang unit tujuannya belum terisi.
2. Sediakan cara bagi admin untuk meninjau dan menetapkan unit tujuan.
3. Jangan mengisi otomatis berdasarkan `unit_pemohon`, jenis dokumen, atau tebakan lainnya tanpa pemetaan resmi yang telah diverifikasi.
4. Pastikan pengajuan lama yang sudah selesai tidak berubah alur atau kepemilikannya secara tidak sengaja.
5. Catat hasil penetapan data lama sesuai fasilitas audit yang sudah tersedia.

**Gerbang selesai:** data aktif lama dapat ditetapkan oleh admin tanpa mengubah makna data asal.

## Tahap 7 — Validasi kesesuaian enam SOP

1. Periksa SOP 07 Pustakawan dan SOP 10 Penerjemah pada Unit Kepegawaian.
2. Periksa SOP 01 Telaah SK Dirjen pada Unit Hukum.
3. Periksa SOP 01 Telaah MoU/PKS pada Unit Kerja Sama.
4. Periksa SOP 09 Ortaker PTKIN dan SOP 17 SKM pada Unit Ortala.
5. Bandingkan pelaksana, urutan, keputusan, keluaran, dan titik digital dengan workflow existing.
6. Ubah workflow hanya pada gap minimum yang terbukti dan disetujui.
7. Jangan membangun workflow engine atau editor SOP.
8. Jangan membuat aktivitas offline atau aktivitas platform eksternal menjadi status/riwayat PENDIS yang seolah-olah terjadi di aplikasi.
9. Sembilan jenis pengajuan baru hanya ditambahkan sebagai master jenis; jangan membuat workflow baru tanpa dasar SOP yang termasuk ruang lingkup.

**Gerbang selesai:** ada matriks kesesuaian SOP dan keputusan eksplisit untuk setiap gap; tidak ada perluasan ruang lingkup.

## Tahap 8 — Pengujian regresi dan keamanan

Lakukan pengujian setidaknya untuk skenario berikut:

- Admin melihat dan mengelola pengajuan lintas empat divisi.
- Petugas Kepegawaian hanya melihat dan memproses pengajuan tujuan Kepegawaian.
- Petugas Hukum hanya melihat dan memproses pengajuan tujuan Hukum.
- Petugas Kerja Sama hanya melihat dan memproses pengajuan tujuan Kerja Sama.
- Petugas Ortala hanya melihat dan memproses pengajuan tujuan Ortala.
- Petugas tanpa divisi tidak mendapat akses pemrosesan lintas divisi.
- Pemohon dengan divisi terisi mendapat default unit tujuan yang benar.
- Pemohon dapat mengganti unit tujuan ke salah satu dari empat divisi.
- Pemohon tanpa divisi wajib memilih unit tujuan.
- Nilai unit tujuan di luar empat pilihan ditolak backend.
- Akses langsung ke detail, tindakan, dokumen, unduhan, dan riwayat milik divisi lain ditolak.
- Pengajuan lama dengan unit tujuan null hanya dapat ditangani admin sampai ditetapkan.
- Workflow existing dan notifikasi yang tidak termasuk perubahan tetap berfungsi.
- Tidak ada perubahan pada staging.

Catat lingkungan dan hasil pengujian secara jujur. Jangan menyatakan lulus untuk pengujian yang tidak dapat dijalankan.

## Tahap 9 — Review, commit, dan checkpoint

1. Tinjau diff untuk memastikan tidak ada perubahan di luar ruang lingkup.
2. Periksa konsistensi nama kolom, validasi, query, otorisasi, dan relasi.
3. Jalankan pemeriksaan sintaks dan test yang tersedia.
4. Perbarui `checkpoint.md` dengan waktu WIB aktual, file yang berubah, commit, pengujian yang benar-benar dilakukan, dan pekerjaan tersisa.
5. Commit perubahan secara terkelompok dengan pesan yang menjelaskan maksudnya.
6. Pastikan branch kerja berasal dari `main` terbaru dan tidak membawa perubahan staging atau eksperimen yang tidak disetujui.
7. Ajukan dan tinjau merge ke `main` sesuai mekanisme repository.

**Kriteria akhir:** pembatasan akses empat divisi berjalan di backend, data lama aman, workflow existing tetap terjaga, kesesuaian enam SOP terdokumentasi, dan seluruh perubahan serta hasil pengujian tercatat.


## Tahap 6 — Pemetaan dan implementasi enam SOP secara statis

1. Gunakan `docs/PEMETAAN-ENAM-SOP-WORKFLOW.md` sebagai peta sumber enam SOP.
2. Pertahankan workflow existing empat tahap untuk pengajuan lama/non-SOP.
3. Rancang enam alur statis secara eksplisit berdasarkan urutan dan aktor pada masing-masing SOP; jangan membuat workflow engine/editor generik.
4. Terapkan keputusan pengembalian yang sudah berlaku untuk seluruh enam SOP: setiap pengembalian kembali kepada pemohon dan pengajuan ulang dimulai dari langkah 1. Sebelum menetapkan penugasan akun, pastikan akun aktual untuk lane tiap langkah—terutama langkah pertama—telah ditentukan; jangan menyimpulkan lane dari role aplikasi.
5. Rancang pencatatan langkah, status aktif, riwayat, dokumen, dan output secara minimum dan kompatibel dengan skema database aktual. Perubahan database tetap berupa SQL langsung, bukan Laravel migration.
6. Jangan merekam aktivitas eksternal/manual sebagai event internal PENDIS. Catat hanya checkpoint digital yang benar-benar dilakukan aplikasi.
7. Setelah setiap task selesai, tambahkan skenario uji baru ke `docs/CHECKLIST-PENGUJIAN-PENDIS.md`. Jangan menjalankan pengujian sampai seluruh implementasi selesai.

**Gerbang selesai:** keenam alur statis sesuai SOP, aktor dan cabang telah diputuskan, workflow lama tetap utuh, dan seluruh skenario uji sudah tercatat untuk pelaksanaan di tahap akhir.


## Tahap 7 — Implementasi SOP dengan pendekatan minimum

1. Pertahankan `menu_group` untuk hak akses aplikasi; jangan menambah role jabatan SOP.
2. Tetapkan pelaksana langkah kepada akun pengguna tertentu dalam divisi pemroses.
3. Implementasikan enam alur secara statis dan eksplisit; jangan membuat workflow engine/editor.
4. Gunakan kolom pada pengajuan dan tabel `history` existing jika memadai. Hindari tabel tambahan kecuali struktur aktual membuktikan benar-benar diperlukan.
5. Simpan hanya langkah aktif, penanggung jawab saat ini, dan riwayat tindakan digital yang relevan.
6. Persetujuan/paraf/pengesahan eksternal direpresentasikan oleh dokumen hasil yang diunggah, bukan tanda tangan elektronik baru.
7. Aktivitas manual dan platform eksternal tidak dibuat menjadi riwayat palsu PENDIS.
8. Sebelum coding cabang, gunakan pemetaan jenis layanan pada export database sebagai petunjuk awal; jangan menetapkan jenis pengajuan baru ke SOP tanpa keputusan/pemetaan yang jelas.
9. Perbarui checklist pengujian setelah setiap task. Seluruh pengujian tetap ditunda sampai implementasi selesai.

**Gerbang selesai:** desain tidak menambah kompleksitas di luar kebutuhan enam SOP, dan seluruh tindakan digital dibatasi pada yang diperlukan.


## Tahap 8 — Master jenis pengajuan tambahan

1. Tambahkan sembilan jenis pengajuan yang telah disepakati melalui skrip SQL langsung.
2. Pertahankan dua jenis pengajuan existing dan semua ID lama.
3. Buat skrip idempotent agar pengulangan tidak membuat nama duplikat.
4. Jangan memasangkan sembilan jenis baru ke enam SOP tanpa dasar pemetaan yang disetujui.
5. Tambahkan skenario SQL ke checklist; eksekusi dan pengujian tetap menunggu tahap akhir.

**Gerbang selesai:** sembilan jenis tersedia sebagai pilihan master tanpa mengubah workflow existing atau data pengajuan lama.


## Tahap 9 — Penyimpanan minimum status enam SOP

- Menyiapkan desain tiga kolom nullable pada `submissions`: `sop_code`, `sop_step`, dan `sop_assigned_user_id`.
- Menggunakan `history` existing untuk aktivitas digital; tidak menambah tabel riwayat atau tabel konfigurasi langkah.
- Skrip SQL langsung: `machine/database/sql/2026-12-12_sop_minimum_state.sql`.
- Urutan eksekusi setelah backup: `2026-12-12_division_access.sql` terlebih dahulu, kemudian `2026-12-12_sop_minimum_state.sql`. Skrip master jenis pengajuan terpisah dan tidak memetakan SOP.
- Semua kolom baru nullable; tidak ada backfill atau pemetaan SOP otomatis pada data lama.
- Sebelum SQL dijalankan, cocokkan ulang dengan schema database aktif. Schema reference berasal dari export 09 Desember 2026, bukan koneksi live.
- Implementasi controller/view enam alur belum dimulai. Pemetaan layanan/dokumen dan cabang SOP yang belum dikonfirmasi tetap menjadi prasyarat untuk mengaktifkan alur terkait.
- Pengujian tetap ditunda sampai tahap akhir.


## Koreksi prinsip pelaksanaan — ticketing sederhana

Bagian Tahap 6, 7, dan 9 yang menyebut penugasan akun/role per langkah atau `sop_required_role_id` tidak lagi menjadi instruksi implementasi. Keputusan terbaru:

1. Satu pengajuan menjadi satu tiket dan dimiliki satu divisi tujuan.
2. Hanya user aktif dari divisi tujuan yang dapat menangani tiket.
3. Tiket dieskalasikan secara lurus sesuai urutan aktivitas SOP yang berlaku.
4. Tidak ada workflow engine, role/jabatan khusus per langkah, atau penugasan berdasarkan ID akun.
5. Approval dilakukan di aplikasi; tidak ada paraf digital/tanda tangan elektronik.
6. Pengembalian kepada pemohon dan pengajuan ulang memulai lagi dari langkah pertama.
7. Gunakan hanya state minimum yang diperlukan untuk mengetahui SOP dan langkah tiket. Jangan menambah `sop_required_role_id`.

Pemetaan layanan/dokumen harus tetap berdasar keputusan yang sah. Jika belum pasti, jangan aktifkan pemetaan otomatis.
