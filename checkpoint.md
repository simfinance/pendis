# Checkpoint Pengerjaan PENDIS OKH

## Task 5 — Audit ekspor SQL dan keputusan integrasi skema

- **Status:** Selesai
- **Tanggal:** 9 Desember 2026
- **Waktu selesai:** 19.55 WIB
- **Branch:** `feature/sop-okh-machine`
- **Sumber:** ekspor SQL Project `pent6488_pendisconnect`

### Pekerjaan
1. Memeriksa struktur tabel pengajuan, master layanan, jenis dokumen, jenis pengajuan, unit kerja, pengguna, riwayat, verifikasi, reviu, legal, dan approval.
2. Mengidentifikasi bahwa tabel pengajuan belum memiliki identitas SOP maupun tahapan aktif.
3. Mengidentifikasi bahwa master jenis pengajuan belum memiliki pembatasan unit.
4. Mengidentifikasi bahwa role pengguna yang tersedia masih berupa kelompok akses umum dan belum memetakan jabatan SOP.
5. Menetapkan prinsip integrasi aditif agar alur pengajuan lama tetap kompatibel.

### Berkas
- `docs/analisis-skema-database-sop-okh.md` — hasil audit dan keputusan teknis.
- `checkpoint.md` — catatan penyelesaian task.

### Batasan
Tidak ada perubahan database aktif, tidak ada migration yang dijalankan, dan tidak ada data sensitif dari dump yang disalin ke dokumentasi.

## Task 6 — Migration pencatatan identitas SOP dan riwayat tahapan

- **Status:** Selesai sebagai berkas migration; belum dijalankan pada basis data.
- **Tanggal:** 9 Desember 2026
- **Waktu selesai:** 19.56 WIB
- **Branch:** `feature/sop-okh-machine`

### Pekerjaan
1. Menambahkan kolom nullable `sop_code` dan `sop_current_step` pada tabel `submissions`.
2. Menambahkan tabel `submission_sop_histories` untuk mencatat pengajuan, kode SOP, nomor tahap, aksi, keputusan, pengguna pelaksana, catatan, dan waktu.
3. Membuat pemeriksaan keberadaan tabel/kolom agar migration lebih aman terhadap skema yang sudah memiliki sebagian elemen.
4. Tidak menambahkan foreign key karena ekspor aktual tidak menunjukkan pola foreign key dan tipe kolom identitas pengguna perlu dipertahankan kompatibel dengan skema saat ini.
5. Tidak mengubah tabel status maupun tabel proses lama.

### Berkas
- `machine/database/migrations/2026_12_09_195600_add_sop_tracking_to_submissions_table.php`

### Batasan dan verifikasi
Migration hanya ditambahkan ke repository dan belum dijalankan. Belum ada klaim bahwa migration berhasil pada server. Pengujian runtime Laravel dan pemeriksaan rollback tetap perlu dilakukan pada lingkungan uji sebelum deployment.

### Berikutnya
Buat lapisan model dan layanan untuk membaca definisi SOP, memulai pencatatan tahapan, dan menyimpan riwayat keputusan tanpa mengubah alur pengajuan lama. Penugasan otomatis berdasarkan jabatan tetap ditunda sampai pemetaan akun pengguna tersedia.

## Task 7 — Model dan layanan pencatatan tahapan SOP

- **Status:** Selesai sebagai lapisan layanan; belum dihubungkan ke form pengajuan atau endpoint aksi.
- **Tanggal:** 9 Desember 2026
- **Waktu selesai:** 20.13 WIB
- **Branch:** `feature/sop-okh-machine`

### Pekerjaan
1. Menambahkan model `SubmissionSopHistory` untuk membaca dan menyimpan catatan pada tabel `submission_sop_histories`.
2. Memperbarui `Submission` agar atribut `sop_code` dan `sop_current_step` dapat diisi melalui model.
3. Menambahkan `SopOkhWorkflowService` dengan operasi:
   - `start()` untuk menghubungkan pengajuan ke salah satu dari enam definisi SOP dan mencatat tahap pertama.
   - `recordStep()` untuk mencatat penyelesaian tahap, menyimpan keputusan bila tahap memiliki cabang, dan memperbarui tahap aktif.
   - `resolveNextStep()` untuk mengikuti tujuan cabang yang telah didefinisikan pada dokumen SOP.
4. Tahap terakhir mengosongkan `sop_current_step` sebagai penanda bahwa rangkaian SOP selesai; tidak membuat tahap tambahan.
5. Menambahkan pengujian untuk tujuan cabang, keputusan wajib pada tahap bercabang, dan penyelesaian tahap terakhir.

### Berkas
- `machine/app/SubmissionSopHistory.php`
- `machine/app/Services/SopOkhWorkflowService.php`
- `machine/app/Submission.php`
- `machine/tests/Unit/SopOkhDefinitionTest.php`

### Batasan dan verifikasi
Layanan belum dipanggil dari controller atau antarmuka pengajuan. Belum ada penugasan otomatis berdasarkan jabatan, perubahan status workflow lama, atau penambahan sembilan jenis pengajuan. Pengujian belum dijalankan pada runtime Laravel; commit kode dan test bukan bukti bahwa seluruh test telah lulus.

### Berikutnya
Sebelum mengaktifkan layanan dari alur pengajuan, lakukan review keamanan dan konsistensi penyimpanan terhadap migration serta tentukan endpoint internal yang tetap terpisah dari workflow lama. Jangan menambah cakupan fitur di luar enam SOP dan rancangan awal.

## Task 8 — Integrasi flow SOP pada endpoint pengajuan

- **Status:** Selesai sebagai implementasi endpoint; siap diuji pada lingkungan uji setelah migration diterapkan.
- **Tanggal:** 9 Desember 2026
- **Waktu selesai:** 20.18 WIB
- **Branch:** `feature/sop-okh-machine`

### Pekerjaan
1. Menghubungkan `SopOkhController` dengan `SopOkhWorkflowService`.
2. Menambahkan endpoint untuk melihat status SOP pada pengajuan, memulai SOP, dan mencatat penyelesaian tahap/keputusan.
3. Detail pengajuan SOP menampilkan definisi SOP, tahap aktif, status selesai, dan riwayat proses.
4. Memperkuat operasi mulai dan pencatatan tahap menggunakan transaksi serta `lockForUpdate()` agar dua request bersamaan tidak memproses tahap yang sama secara bersamaan.
5. Mempertahankan endpoint serta alur workflow lama tanpa mengubah status tahapan verifikasi/reviu/legal/approval.
6. Menambahkan panduan skenario uji end-to-end dan validasi negatif.

### Endpoint baru
- `GET /workflow/{id}/sop`
- `POST /workflow/{id}/sop/start`
- `POST /workflow/{id}/sop/step`

### Berkas
- `machine/app/Http/Controllers/SopOkhController.php`
- `machine/app/Services/SopOkhWorkflowService.php`
- `machine/routes/web.php`
- `docs/panduan-uji-flow-sop-okh.md`

### Batasan dan verifikasi
- Migration belum dijalankan dan pengujian runtime belum dilakukan.
- Autentikasi diwajibkan, tetapi validasi kesesuaian akun dengan aktor/jabatan SOP belum dapat diterapkan karena skema pengguna belum memuat pemetaan aktor.
- Kode SOP dipilih eksplisit saat memulai pengujian; pemetaan otomatis sembilan Jenis Pengajuan Kepegawaian ke SOP tidak diasumsikan.
- Tidak ada perubahan pada workflow lama maupun database aktif.

### Berikutnya
Uji migration dan endpoint pada salinan basis data uji. Setelah struktur pemetaan akun/aktor dan aturan pemilihan SOP ditetapkan, barulah pembatasan aktor dan pemilihan SOP otomatis dapat diaktifkan.

## Task 9 — UI browser operasional flow SOP OKH

- **Status:** Selesai sebagai implementasi UI; menunggu pemasangan branch pada server uji dan trial browser.
- **Tanggal:** 9 Desember 2026
- **Waktu selesai:** 20.25 WIB
- **Branch:** `feature/sop-okh-machine`

### Pekerjaan
1. Menambahkan halaman `contents.workflow.sop-okh` untuk menjalankan proses SOP dari browser.
2. Menambahkan tombol **Buka Proses SOP OKH** pada halaman Detail Pengajuan.
3. Menambahkan tampilan pemilihan SOP, identitas dokumen, tahap aktif, aktor, kelengkapan, durasi, keluaran, daftar tahap, dan riwayat.
4. Menambahkan kontrol keputusan dinamis untuk tahap yang memiliki cabang pada definisi SOP. Pilihan keputusan dibaca dari konfigurasi SOP, bukan ditulis ulang di UI.
5. Menghubungkan tombol mulai dan simpan tahap ke endpoint SOP yang sudah tersedia; UI memuat ulang status dan riwayat setelah tindakan berhasil.
6. Mempertahankan halaman dan alur pengajuan lama.

### Berkas
- `machine/resources/views/contents/workflow/sop-okh.blade.php`
- `machine/app/Http/Controllers/SopOkhController.php`
- `machine/routes/web.php`
- `machine/resources/views/contents/workflow/detail-pengajuan.blade.php`
- `docs/panduan-uji-flow-sop-okh.md`

### Batasan dan verifikasi
- UI sudah ditambahkan ke branch GitHub, tetapi belum tampil pada website aktif sebelum branch dipasang ke server uji.
- Trial browser aktual belum dilakukan dari sesi ini.
- Migration belum dijalankan; UI memerlukan migration pada database uji.
- Belum ada validasi aktor/jabatan dan pemilihan SOP otomatis.
- Jangan menguji pada database produksi atau pengajuan operasional.

### Berikutnya
Pasang branch pada server uji, jalankan migration di database uji, login melalui browser, lalu lakukan trial menggunakan satu pengajuan khusus uji dari awal sampai akhir termasuk cabang pengembalian.


## Task 10 — Perbaikan fatal ParseError pada namespace PHP

- **Status:** Perbaikan dikomit ke branch; pemeriksaan sumber selesai.
- **Tanggal:** 9 Desember 2026
- **Waktu selesai:** 22.12 WIB
- **Branch:** `feature/sop-okh-machine`

### Temuan
1. `SopOkhController.php` dan `SopOkhWorkflowService.php` memiliki separator namespace yang tertulis sebagai backslash ganda.
2. Kondisi tersebut menyebabkan PHP membaca deklarasi namespace dan import class sebagai sintaks tidak valid.

### Perbaikan
1. Memperbaiki deklarasi namespace `App\\Http\\Controllers` menjadi `App\Http\Controllers`.
2. Memperbaiki seluruh deklarasi import pada controller dan service menjadi separator namespace PHP tunggal.
3. Memeriksa ulang dua file dari branch GitHub setelah commit; tidak ditemukan backslash ganda yang tersisa pada kedua file.
4. Memeriksa daftar seluruh berkas PHP yang ditambahkan/diubah pada branch; tidak ditemukan pola backslash ganda yang sama pada berkas PHP lainnya.

### Commit
- Controller: `ec09ae0dbd38bce9328b6228051cf1e85085d76d`
- Service: `c0c5c4ef97f183daf638b46289db90229685993b`

### Batasan verifikasi
Pemeriksaan isi repository telah dilakukan. Lint runtime menggunakan PHP 7.4 dan trial browser belum dapat dijalankan dari sesi ini; karena itu belum dinyatakan lulus. Tidak ada perubahan pada database atau deployment produksi.