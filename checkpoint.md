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
- Waktu pencatatan awal: 10 Desember 2026, 21:24 WIB.

## 12 Desember 2026 — Tahap 1: Baseline dan pemeriksaan teknis

- Status: **SELESAI — pemeriksaan statis repository dan snapshot SQL.**
- Branch sumber: `main`.
- Commit dasar yang diperiksa: `181720b54a46823887f02ee52446f5b4d120a591`.
- Ruang kerja aplikasi: `machine/`; staging tidak diubah.
- Pemeriksaan meliputi struktur Laravel, composer, routes, middleware, controller, model, view, migration, serta snapshot SQL yang tersedia.
- Ditemukan Laravel 7.x dan struktur migration yang belum merepresentasikan skema khusus aplikasi.
- Ditemukan bahwa `master_unit_kerja` berisi unit pemohon, bukan empat divisi pemroses.
- Ditemukan bahwa belum ada atribut divisi pada model/akun pengguna dan belum ada unit tujuan pada submission/form.
- Ditemukan bahwa middleware `auth` belum membatasi akses berdasarkan role/divisi pada endpoint workflow, detail, proses, dokumen, dan riwayat.
- Jalur tambahan yang diperiksa: tracking publik dan detail notifikasi yang mengambil submission.
- Dicatat risiko role default akun baru (`role_id = 1`, Admin pada komentar skema) dan belum terlihatnya pemeriksaan `is_active` pada method login.
- Dicatat ketidakkonsistenan status Legal Drafting dan Approval Pimpinan untuk diverifikasi terhadap enam SOP sebelum perubahan workflow.
- Laporan lengkap: `docs/BASELINE-PEMERIKSAAN-TEKNIS-PENDIS.md`.
- Waktu penyelesaian pemeriksaan baseline: **12 Desember 2026, 07:23:03 WIB**.
- Commit laporan baseline dan checkpoint awal: `59829a0ec1258a05e78e0ce2d775944726325a44`.

## 12 Desember 2026 — Klarifikasi database dan keputusan akses

- User mengonfirmasi tracking publik **tetap menampilkan data lintas divisi**. Pembatasan divisi tidak diterapkan pada endpoint tracking publik; endpoint internal detail, proses, dokumen, dan riwayat tetap harus menerapkan otorisasi sesuai keputusan teknis.
- User mengonfirmasi form pembuatan user baru harus memiliki pilihan role.
- Sumber pilihan role adalah tabel `menu_group`, bukan daftar role hardcoded di aplikasi.
- Pada snapshot SQL yang tersedia, tabel `menu_group` berisi lima role: Superadmin, Operator Unit, Verifikator, Reviewer, dan Pimpinan. Daftar aktual tetap perlu dibaca dari database aktif ketika koneksi tersedia.
- Pilihan role disimpan ke atribut `users.role_id` sesuai ID role yang dipilih; pembuatan akun wajib mengirim role secara eksplisit dan tidak mengandalkan default database.
- Sumber database yang tersedia dalam Project adalah `pent6488_pendisconnect.sql`, dump phpMyAdmin bertanggal 09 Desember 2026. File ini adalah snapshot SQL, bukan koneksi database aktif.
- File teks instalasi yang disertakan memperlihatkan `composer install` gagal pada `artisan package:discover` dengan error autentikasi MariaDB: server meminta metode autentikasi yang tidak dikenali client. File `.env` atau kredensial koneksi database aktif tidak tersedia dalam Project, sehingga koneksi dan pemeriksaan langsung database aktif belum dapat dilakukan.
- Untuk menjaga keamanan repository, yang disalin ke GitHub hanya referensi DDL/schema tanpa baris INSERT, data akun, password hash, nilai kredensial SMTP, atau auto-increment counter. Ini bukan backup database dan tidak dapat menggantikan export database aktif.
- Referensi skema: `machine/database/schema_reference_2026-12-09.sql`.
- Commit referensi skema: `4caf454d15969f710ea607156bb9f2b9d7768dc5`.
- Keputusan tracking publik dan role dari `menu_group` dicatat sebagai input resmi untuk tahap implementasi berikutnya.
- Waktu pencatatan klarifikasi: **12 Desember 2026, 07:37:43 WIB**.
- Perubahan kode aplikasi dan database aktif: **belum dilakukan**.

### Syarat sebelum menyatakan database aktif sudah diverifikasi

1. Diperlukan export schema terbaru dari database aktif melalui phpMyAdmin atau dump DDL tanpa data sensitif.
2. Jika ingin koneksi langsung, konfigurasi harus diperbaiki pada lingkungan project pengguna; jangan menaruh file `.env`, password, atau kredensial database di GitHub.
3. Setelah schema aktif diterima, bandingkan dengan referensi DDL yang ada sebelum membuat migration.

### Ketentuan implementasi yang sudah diklarifikasi

1. Tracking publik tetap lintas divisi.
2. Role dropdown user baru dibaca dinamis dari `menu_group`.
3. Role terpilih disimpan eksplisit pada `users.role_id`.
4. Empat divisi pemroses tetap dipisahkan dari `menu_group` dan dari `master_unit_kerja` (unit pemohon).
5. Staging tidak disentuh.

## 12 Desember 2026 — Penegasan sumber database

- User menegaskan bahwa `pent6488_pendisconnect.sql` adalah export dari database aktif yang digunakan source project, termasuk data dummy; user secara eksplisit mengizinkan data export tersebut disimpan di repository.
- Koreksi catatan sebelumnya: file ini diperlakukan sebagai snapshot database aplikasi yang menjadi acuan struktur sekaligus data pada waktu export, bukan sekadar contoh skema.
- Salinan utuh export disimpan di `machine/database/exports/pent6488_pendisconnect_2026-12-09.sql`; file referensi DDL `machine/database/schema_reference_2026-12-09.sql` tetap dipertahankan sebagai bahan baca struktur yang lebih ringkas.
- Metadata export: phpMyAdmin 5.2.3, MariaDB 10.11.20, dibuat 09 Desember 2026 pukul 19:52; berisi 18 tabel.
- Batas verifikasi: ini adalah export database aktif pada saat dibuat, bukan koneksi live ke database saat ini; perubahan setelah waktu export perlu dibandingkan dengan export berikutnya.
- User mengonfirmasi data dalam dump masih dummy dan mengizinkan penyimpanannya di GitHub.
- Waktu pencatatan: **12 Desember 2026, 08:00:36 WIB**.
- Commit export database: `d308741ffaf9c4dc7dfb662897e64e1468569c31`.

## 12 Desember 2026 — Tahap 2–4: Implementasi awal divisi dan manajemen role

- Branch kerja dibuat dari `main`: `feature/division-access-sql`.
- Instruksi database dikoreksi sesuai arahan user: **Laravel migration tidak digunakan**. Perubahan struktur disiapkan sebagai skrip SQL yang dieksekusi langsung pada MariaDB.
- Skrip SQL: `machine/database/sql/2026-12-12_division_access.sql`. Skrip membuat master empat divisi dan menambahkan `users.id_divisi`, `submissions.id_divisi_tujuan), beserta indeks. Data pengajuan lama tetap NULL; tidak ada penetapan divisi otomatis.
- Model User dan Submission diperbarui agar menerima atribut divisi dan unit tujuan.
- Form manajemen user membaca daftar role langsung dari `menu_group`; role dan divisi dapat dipilih ketika membuat user. Tersedia juga endpoint dan modal admin untuk mengubah role/divisi akun yang sudah ada.
- Validasi backend memastikan role berasal dari `menu_group`; akun selain Superadmin (ID 1 sesuai snapshot) wajib memiliki divisi. Pembuatan user menyimpan `role_id` eksplisit.
- Form pengajuan menambahkan pilihan Divisi Tujuan, default mengikuti divisi akun jika tersedia. Unit Pemohon tetap terpisah.
- WorkflowController mulai menerapkan pemeriksaan kepemilikan divisi pada daftar, detail, pemrosesan, perubahan status, dan endpoint dokumen internal. Queue internal dibatasi pada divisi akun; tracking publik tidak diubah.
- Perubahan ini belum dinyatakan selesai: pemeriksaan sintaks, pengujian endpoint, review seluruh jalur akses, dan validasi form masih perlu dilakukan. Skrip SQL belum dieksekusi pada database produksi.
- Waktu pencatatan: **12 Desember 2026, 08:00:36 WIB**.

## 12 Desember 2026 — Pembaruan implementasi awal dan pemeriksaan statis

- Seluruh perubahan dikerjakan pada branch `feature/division-access-sql`, dibuat dari `main`. Tidak ada perubahan pada staging.
- Database tidak menggunakan Laravel migration. Berkas SQL langsung tersedia di `machine/database/sql/2026-12-12_division_access.sql`.
- SQL menambahkan tabel master empat divisi, kolom `users.id_divisi`, kolom `submissions.id_divisi_tujuan`, dan indeks. Tidak ada data pengajuan lama yang diisi otomatis.
- Form tambah user membaca role secara dinamis dari `menu_group`; role disimpan eksplisit ke `users.role_id`. Admin dapat mengubah role/divisi akun lama melalui modal manajemen user.
- Form pengajuan memisahkan Unit Pemohon dan Divisi Tujuan. Default Divisi Tujuan mengikuti divisi akun, dan pilihan dipulihkan kembali setelah form di-reset.
- Otorisasi divisi diterapkan di controller pada daftar antrean, daftar pengajuan internal, detail, perubahan status, empat aksi proses, preview/unduh dokumen, serta detail notifikasi internal. Tracking publik tidak diubah dan tetap lintas divisi.
- Pemeriksaan statis dilakukan terhadap isi file dan jalur controller. Belum menjalankan PHP lint, PHPUnit, browser test, maupun uji database; tidak ada akses runtime aplikasi/database pada sesi ini.
- Skrip SQL belum dieksekusi pada database. Lakukan backup database sebelum eksekusi.
- Masih perlu: audit penuh seluruh endpoint dan file dokumen, penanganan admin untuk menetapkan divisi pengajuan lama yang masih aktif (unit tujuan NULL), pengujian regresi, serta pencocokan implementasi terhadap enam SOP.
- Catatan penting: ID Superadmin diasumsikan 1 sesuai data export `menu_group`; pastikan data role tidak berubah sebelum deployment.
- Waktu pembaruan: **12 Desember 2026, 08:06:27 WIB**.

## 12 Desember 2026 — Audit tambahan akses internal

- Pemeriksaan per-method pada `WorkflowController` mengonfirmasi guard divisi telah dipasang pada halaman detail, halaman proses, perubahan status, empat aksi proses, serta endpoint preview/unduh dokumen untuk pengajuan, verifikasi, reviu, dan legal drafting.
- Antrean Verifikasi OKH, Reviu Substansi, Legal Drafting, dan Approval Pimpinan masing-masing memiliki filter `id_divisi_tujuan` untuk akun non-Superadmin.
- `dataPengajuan` internal dibatasi pada unit tujuan divisi akun untuk non-Superadmin; akses detail milik divisi lain tetap ditolak di backend.
- Detail notifikasi internal juga memeriksa divisi pengajuan. Endpoint tracking publik tetap tidak diberi filter divisi.
- Halaman dan endpoint manajemen user dibatasi ke Superadmin. Role dan divisi akun lama dapat diubah melalui modal manajemen user.
- Audit ini merupakan pembacaan statis kode. Belum ada PHP lint, test otomatis, browser test, atau uji penetrasi; belum ada koneksi database untuk mengeksekusi SQL.
- Branch kerja dibandingkan dengan `main`: 29 commit ahead, 0 behind pada saat pemeriksaan. Belum digabungkan ke `main`.
- Waktu audit: **12 Desember 2026, 08:07:21 WIB**.

## 12 Desember 2026 — Penanganan pengajuan lama tanpa divisi tujuan

- Admin/Superadmin kini memiliki aksi **Tentukan Divisi** pada daftar pengajuan untuk record lama yang `id_divisi_tujuan` masih NULL.
- Endpoint assignment hanya dapat dipanggil oleh Superadmin, memvalidasi divisi terhadap `master_divisi`, dan hanya mengubah record yang unit tujuannya masih NULL. Pengajuan yang sudah memiliki divisi tidak dapat tertimpa melalui endpoint ini.
- Fitur ini tidak mengisi unit tujuan secara otomatis dari `unit_pemohon` dan tidak mengubah tracking publik.
- SQL tetap belum dieksekusi; penetapan pengajuan lama baru dapat digunakan setelah skrip SQL diterapkan pada database.
- Waktu pencatatan: **12 Desember 2026, 08:07:49 WIB**.

- Pemeriksaan ulang setelah fitur penetapan pengajuan lama: branch `feature/division-access-sql` berada **30 commit ahead dan 0 commit behind** terhadap `main`. Tidak ada file staging dalam daftar perubahan.
- Waktu pemeriksaan ulang: **12 Desember 2026, 08:08:08 WIB**.

- Perbandingan final setelah pembaruan checkpoint: **30 commit ahead, 0 commit behind** terhadap `main`; perubahan terbatas pada `machine/`, dokumen keputusan/urutan kerja, dan `checkpoint.md`. Folder staging tidak tersentuh.
- Waktu pencatatan: **12 Desember 2026, 08:08:21 WIB**.

## 12 Desember 2026 — Dokumen checklist pengujian dan pemetaan enam SOP

- Dibuat `docs/CHECKLIST-PENGUJIAN-PENDIS.md` sebagai daftar induk pengujian. Semua skenario berstatus **Belum diuji**; tidak ada pengujian aplikasi yang dijalankan.
- Checklist mengelompokkan pengujian database/SQL, manajemen user-role-divisi, divisi tujuan, pembatasan akses internal, enam SOP, regresi workflow existing, keamanan, dan UAT.
- Aturan proyek ditambahkan: setiap task implementasi yang selesai wajib menambahkan butir skenario uji pada bagian Riwayat Penambahan Checklist. Pengujian baru dilaksanakan pada tahap akhir.
- Dibuat `docs/PEMETAAN-ENAM-SOP-WORKFLOW.md` berdasarkan enam PDF dalam `SOP OKH.zip`. Pemetaan mencatat urutan kegiatan, pelaksana, durasi, output, cabang, dan gap terhadap workflow existing empat tahap.
- Temuan utama: workflow existing Verifikasi OKH → Reviu Substansi → Legal Drafting → Approval Pimpinan tidak mewakili urutan enam SOP yang berisi 8–12 langkah. Workflow lama perlu dipertahankan untuk pengajuan existing/non-SOP; enam alur ruang lingkup memerlukan alur statis masing-masing, bukan engine generik.
- Keputusan yang belum boleh diasumsikan: target pengembalian Ortaker saat tidak memenuhi syarat; target cabang penolakan pemeriksaan MoU/PKS; pemetaan role menu_group aktual ke aktor SOP; serta apakah paraf/pengesahan dilakukan di PENDIS atau di luar sistem.
- Pengujian ditunda sesuai instruksi. Checklist hanya berisi rencana skenario, belum ada hasil lulus/gagal.
- Waktu pencatatan: **12 Desember 2026, 08:17:14 WIB**.


## 12 Desember 2026 — Keputusan implementasi SOP hemat biaya

- Arahan user: lanjut sesuai dokumen/keputusan teknis, dengan pendekatan proporsional untuk aplikasi beranggaran sekitar Rp2 juta; hindari kompleksitas yang tidak diperlukan.
- Dipastikan pemisahan konsep: `menu_group` tetap untuk role/hak akses aplikasi. Jabatan/lane SOP bukan role aplikasi baru.
- Aktor setiap langkah SOP ditetapkan kepada akun pengguna tertentu dalam divisi pemroses yang sesuai. Tidak dibuat role khusus Ketua Tim/Kasubtim/Sekretaris/Direktur, editor workflow, atau workflow engine dinamis.
- Enam alur tetap statis dan eksplisit. Desain implementasi diarahkan menggunakan atribut minimum pada pengajuan dan tabel `history` existing bila memadai; tabel baru hanya dipertimbangkan jika skema aktual membuktikan perlu.
- Persetujuan/paraf/pengesahan eksternal tidak dianggap sebagai tanda tangan elektronik PENDIS. Dokumen hasil diunggah pada checkpoint digital yang relevan. Aktivitas manual/eksternal tidak direkam sebagai aktivitas aplikasi palsu.
- Dokumen diperbarui:
  - `docs/PEMETAAN-ENAM-SOP-WORKFLOW.md`
  - `docs/KEPUTUSAN-TEKNIS-PEMBATASAN-AKSES-DIVISI.md`
  - `docs/URUTAN-PELAKSANAAN-KERJA-PENDIS.md`
  - `docs/CHECKLIST-PENGUJIAN-PENDIS.md` (tambahan ACT-001 s.d. ACT-006).
- Pekerjaan kode alur SOP belum dimulai pada task ini. Sebelum coding, pemetaan jenis layanan/pengajuan harus dipastikan dari data aktual agar enam SOP tidak terpicu oleh jenis pengajuan yang keliru. Export 09 Desember menunjukkan master layanan yang berpotensi terkait untuk Pustakawan/Penerjemah, Ortaker, dan Telaah SK; pemetaan MoU/PKS dan SKM tetap perlu dicocokkan secara hati-hati.
- Tidak ada Laravel migration; setiap perubahan struktur tetap berupa SQL langsung. Tidak ada perubahan staging.
- Pengujian tidak dijalankan sesuai instruksi. Semua skenario checklist tetap berstatus Belum diuji.
- Waktu pencatatan: **12 Desember 2026, 08:21:01 WIB**.


## 12 Desember 2026 — Tahap berikutnya: master jenis pengajuan dan audit pemetaan layanan

- Meninjau kembali export database `pent6488_pendisconnect.sql` tanggal 09 Desember 2026, khusus tabel `master_layanan`, `master_jenis_dokumen`, `master_jenis_pengajuan`, `submissions`, dan `history`.
- Export menunjukkan master jenis pengajuan lama hanya memiliki dua pilihan: "Telaah dan Penyusunan" serta "Permohonan Surat Pengantar". Disiapkan skrip SQL langsung `machine/database/sql/2026-12-12_master_jenis_pengajuan.sql` untuk menambahkan sembilan pilihan tambahan yang telah disepakati.
- Skrip menggunakan `INSERT ... SELECT ... WHERE NOT EXISTS` agar dapat dijalankan ulang tanpa membuat duplikasi nama. Tidak mengubah ID pilihan lama, tidak menghapus data, dan tidak memasangkan sembilan jenis baru ke SOP.
- Pemetaan layanan pada dokumen SOP diperbarui berdasarkan bukti export: layanan ID 5 (Sekretariat Pustakawan dan Penerjemah), ID 6 (Perubahan Ortaket PTKIN), ID 7 (Penyusunan/Telaah SK), ID 9 (Kerja Sama) merupakan kandidat relevan dengan batas masing-masing. Layanan ID 8 dan ID 10 belum dapat dipastikan kaitannya. Relasi jenis dokumen MoU/PKS pada export masih menunjuk layanan ID 1 yang berstatus dihapus; tidak diubah tanpa konfirmasi data aktif.
- Ditambahkan skenario checklist DB-008 dan DB-009 untuk hasil penambahan sembilan pilihan dan idempotensi skrip.
- File yang ditambahkan/diperbarui:
  - `machine/database/sql/2026-12-12_master_jenis_pengajuan.sql`
  - `docs/PEMETAAN-ENAM-SOP-WORKFLOW.md`
  - `docs/CHECKLIST-PENGUJIAN-PENDIS.md`
- SQL belum dieksekusi pada database. Pengujian tidak dijalankan sesuai instruksi dan seluruh skenario tetap Belum diuji.
- Tidak ada Laravel migration dan tidak ada perubahan staging.
- Waktu pencatatan: **12 Desember 2026, 09:00:31 WIB**.


- Pemeriksaan perbandingan branch setelah task: `feature/division-access-sql` tercatat 43 commit ahead dan 2 commit behind terhadap `main`. Branch mengalami divergensi; dua commit terbaru pada `main` belum diintegrasikan. Tidak dilakukan merge/rebase otomatis. Perlu meninjau dua commit tersebut sebelum integrasi agar tidak menimpa perubahan terbaru.
- Waktu pemeriksaan: **12 Desember 2026, 09:00:53 WIB**.


## 12 Desember 2026 — Review divergensi branch dan sinkronisasi checklist

- Review terhadap dua commit yang ada di `main` tetapi belum menjadi ancestor branch kerja:
  - `83d9996e600eeb4ad26ed2c30156473c9b0ed79a` — menambahkan pemetaan enam SOP.
  - `f4c0cd1e3b6064a4c52074d8eabff945b9df785a` — menambahkan checklist pengujian dan skenario DB-008/DB-009.
- Dokumen pemetaan enam SOP pada branch kerja sudah memuat pengembangan lanjutan berupa bukti pemeriksaan master layanan dari export database; versi branch dipertahankan dan tidak ditimpa versi awal dari `main`.
- Checklist pada branch ternyata belum memuat butir DB-008/DB-009 dan riwayat penambahan master jenis pengajuan. Kedua butir tersebut disalin secara manual ke branch agar cakupan uji SQL sembilan pilihan master dan idempotensi tidak hilang.
- Skrip `machine/database/sql/2026-12-12_master_jenis_pengajuan.sql` diperiksa: sembilan perintah INSERT menggunakan `WHERE NOT EXISTS`; tidak memetakan jenis pengajuan ke SOP. SQL belum dieksekusi.
- Tidak dilakukan merge, rebase, atau perubahan pada `main`. Tidak ada perubahan pada staging.
- Pemeriksaan compare saat mulai task: branch `feature/division-access-sql` 44 commit ahead dan 2 commit behind terhadap `main`. Divergensi tetap perlu ditangani terpisah setelah seluruh perubahan dua sisi direview.
- Pengujian aplikasi/database tidak dijalankan sesuai instruksi; DB-008 dan DB-009 tetap berstatus **Belum diuji**.
- Waktu pencatatan: **12 Desember 2026, 09:13:18 WIB**.


- Verifikasi setelah sinkronisasi dokumen: DB-008 dan DB-009 sudah tersedia di checklist branch. Branch sekarang tercatat **46 commit ahead dan 2 commit behind** terhadap `main`; dua commit di belakang sudah direview secara isi tetapi belum diintegrasikan sebagai ancestor. Tidak ada merge/rebase.
- Commit pembaruan checklist: `d041997c160592c6aca27698cd7bfa3e4d570e71`.
- Commit checkpoint review: `7ec57279f4e666fff98dfeec05d8b9293a787b08`.
- Waktu verifikasi: **12 Desember 2026, 09:13:43 WIB**.


## 12 Desember 2026 — Penyelarasan branch dan desain minimum status SOP

- Menyelaraskan `feature/division-access-sql` dengan `main` melalui merge commit `67aa496f8f731225fb9e8a8473001dc9a29fa787`. Arah integrasi adalah `main` masuk ke feature; tidak ada perubahan yang didorong dari feature ke `main`.
- Pull request sinkronisasi #2 tercatat merged. Compare setelah integrasi: **48 commit ahead, 0 commit behind**; merge base sama dengan HEAD `main` (`f4c0cd1e3b6064a4c52074d8eabff945b9df785a`).
- Konflik dokumentasi diselesaikan dengan mempertahankan versi feature yang sudah dikembangkan. Saat review pascamerge ditemukan bagian bukti pemetaan master layanan pada versi `main` belum ada di dokumen feature; bagian tersebut dikembalikan dan heading bagian berikutnya disesuaikan.
- Memeriksa schema reference 09 Desember 2026: `submissions` belum memiliki penanda SOP/tahap/penanggung jawab; `history` existing memiliki kolom aktivitas, status tujuan, catatan, user, dan timestamp.
- Menetapkan desain minimum tiga kolom nullable pada `submissions`: `sop_code`, `sop_step`, `sop_assigned_user_id`. Tidak menambah tabel baru, foreign key, role jabatan, atau workflow engine. `history` existing tetap digunakan untuk aktivitas digital.
- Menyiapkan `docs/DESAIN-MINIMUM-STATE-SOP.md` dan SQL langsung `machine/database/sql/2026-12-12_sop_minimum_state.sql`. SQL bergantung pada kolom `id_divisi_tujuan`, sehingga urutan SQL adalah division access lebih dahulu, lalu minimum state SOP.
- Checklist ditambah DB-010/DB-011, ACT-007, dan SOP-012. Seluruh skenario tetap **Belum diuji**.
- Tidak ada SQL yang dieksekusi, tidak ada pengujian yang dijalankan, tidak ada perubahan staging, dan tidak ada merge feature ke `main`.
- Waktu pencatatan: **12 Desember 2026, 09:16:28 WIB**.


## 12 Desember 2026 — Ketentuan final pengembalian dan pengajuan ulang enam SOP

- User mengonfirmasi bahwa setiap pengajuan yang dikembalikan harus kembali kepada pemohon. Pemohon memperbaiki sesuai catatan, kemudian mengajukan ulang.
- Setiap pengajuan ulang memulai proses dari langkah 1 SOP, bukan melanjutkan dari langkah terakhir dan bukan kembali ke langkah sebelumnya.
- Keputusan berlaku untuk seluruh enam SOP, termasuk pengembalian karena dokumen/berkas tidak lengkap, draft tidak disetujui, atau hasil verifikasi tidak memenuhi syarat.
- Riwayat pengembalian, catatan, dokumen, dan tindakan putaran sebelumnya tetap disimpan. Pengajuan ulang dicatat sebagai tindakan baru pada submission yang sama.
- Desain teknis: saat pengajuan ulang submission SOP, reset `sop_step = 1` dan tetapkan kembali penanggung jawab langkah 1 sesuai lane SOP. Reset state dan assignment harus atomik. Aturan ini hanya untuk submission dengan `sop_code`; pengajuan non-SOP tetap menggunakan workflow existing.
- Dokumen diperbarui: `docs/PEMETAAN-ENAM-SOP-WORKFLOW.md`, `docs/DESAIN-MINIMUM-STATE-SOP.md`, dan `docs/CHECKLIST-PENGUJIAN-PENDIS.md`. Checklist ditambah SOP-013 s.d. SOP-016; seluruhnya Belum diuji.
- Belum mengubah controller workflow existing karena implementasi enam alur SOP belum diaktifkan dan pemetaan layanan/jenis dokumen serta penugasan aktor langkah pertama masih perlu dipastikan. Mengubah endpoint legacy saat ini berisiko mengubah perilaku pengajuan non-SOP yang telah disepakati tetap dipertahankan.
- Tidak menjalankan pengujian, tidak mengeksekusi SQL, tidak mengubah staging, dan tidak mengubah branch `main`.
- Baris cabang penolakan pemeriksaan pada tabel SOP Pustakawan dan Penerjemah juga diselaraskan secara eksplisit: pengembalian kepada pemohon dan pengajuan ulang dari langkah 1.
- Waktu pencatatan akhir pembaruan dokumen: **12 Desember 2026, 09:24:47 WIB**.


## 12 Desember 2026 — Penyelarasan mass-assignment model Submission

- Review file `machine/app/Submission.php` pada branch kerja menemukan `id_divisi_tujuan` dan tiga kolom state SOP belum tercantum di `$fillable`, meskipun kolom-kolom tersebut telah disiapkan pada skrip SQL langsung.
- Memperbarui whitelist `$fillable` dengan `id_divisi_tujuan`, `sop_code`, `sop_step`, dan `sop_assigned_user_id`. Tidak mengubah nama kolom, alur controller, route, maupun perilaku workflow.
- Checklist ditambah DB-012 untuk memastikan mass-assignment tersimpan setelah SQL diterapkan dan REG-006 untuk memastikan submission non-SOP tetap NULL pada state SOP.
- Tidak menjalankan pengujian, tidak mengeksekusi SQL, tidak mengubah staging, dan tidak mengubah `main`.
- Waktu pencatatan: **12 Desember 2026, 09:28:21 WIB**.


## 12 Desember 2026 — Penyelarasan dokumen keputusan pengembalian SOP

- Meninjau kembali dokumen desain minimum dan urutan pelaksanaan. Ditemukan dua butir lama yang masih menyebut target pengembalian Ortaker dan MoU/PKS sebagai keputusan tertunda, padahal aturan final untuk seluruh enam SOP telah disepakati: pengembalian kepada pemohon dan pengajuan ulang dari langkah 1.
- Menghapus butir tertunda tersebut dari `docs/DESAIN-MINIMUM-STATE-SOP.md` dan memperbarui instruksi pada `docs/URUTAN-PELAKSANAAN-KERJA-PENDIS.md` agar mengikuti keputusan final tanpa mengubah keputusan lain.
- Pemetaan layanan/jenis dokumen, penentuan akun aktual untuk lane tiap langkah (termasuk langkah pertama), dan keputusan digitalisasi paraf/pengesahan tetap belum ditetapkan; tidak dibuat asumsi baru.
- Checklist ditambah DOC-001 untuk pemeriksaan konsistensi dokumen. Pengujian tetap ditunda; tidak ada test aplikasi/database yang dijalankan dan SQL tidak dieksekusi.
- Tidak ada perubahan kode aplikasi, route, database, staging, atau branch `main`.
- Waktu pembaruan: **12 Desember 2026, 09:41:26 WIB**.

## 12 Desember 2026 — Keputusan approval aplikasi dan akun existing

- User menetapkan bahwa paraf digital tidak diperlukan. Pengesahan pejabat cukup dilakukan melalui aksi approval di aplikasi pada langkah SOP yang relevan; tidak dibuat tanda tangan elektronik.
- Penugasan aktor mengikuti aturan akun dan pembagian divisi yang sudah berlaku. Implementasi menggunakan akun pengguna existing sesuai lane SOP, tanpa membuat role jabatan baru atau menyimpulkan lane secara otomatis dari `menu_group`.
- Memperbarui `docs/DESAIN-MINIMUM-STATE-SOP.md` dan `docs/PEMETAAN-ENAM-SOP-WORKFLOW.md` agar sesuai keputusan tersebut.
- Checklist ditambah SOP-017 dan ACT-008; keduanya Belum diuji. Pengujian tetap ditunda.
- Pemetaan resmi layanan/jenis dokumen ke SOP tetap belum ditetapkan; tidak ada perubahan pada pemetaan tersebut.
- Tidak ada perubahan kode aplikasi, SQL, database, staging, atau branch `main`.
- Waktu pembaruan: **12 Desember 2026, 09:45:47 WIB**.

## 12 Desember 2026 — Mekanisme approval SOP berbasis role user

- Arahan terbaru user: mekanisme approval mengikuti role user, bukan akun user tertentu. Akun dapat bertambah atau berkurang tanpa mengubah aturan tahap selama tersedia user aktif dengan role yang disyaratkan.
- Mengganti state SOP `sop_assigned_user_id` menjadi `sop_required_role_id`; role berasal dari `menu_group` yang sudah ada. Tidak menambah role jabatan baru dan tidak mengunci proses ke ID akun.
- Menyelaraskan `Submission::$fillable`, skrip SQL langsung, dokumen desain minimum, pemetaan enam SOP, dan checklist pengujian.
- Menambahkan service `SopWorkflowAuthorization` untuk memeriksa state SOP, status aktif user, kecocokan `role_id`, dan divisi tujuan sebelum aksi tahap. Service ini menjadi guard backend untuk endpoint SOP; belum dihubungkan ke endpoint workflow karena pemetaan resmi role `menu_group` ke lane SOP dan pemetaan layanan/jenis dokumen belum disetujui. Workflow legacy tidak diubah.
- Data export 09 Desember 2026 menunjukkan `menu_group` berisi Superadmin, Operator Unit, Verifikator, Reviewer, dan Pimpinan. Export belum membuktikan pemetaan formal lima role tersebut ke seluruh jabatan/lane enam SOP; tidak dibuat pemetaan asumsi.
- Checklist ditambah DB-013 dan ACT-009; semua skenario tetap Belum diuji. Tidak menjalankan test, tidak mengeksekusi SQL, tidak mengubah staging, dan tidak mengubah `main`.
- Waktu pencatatan: **12 Desember 2026, 13:53:48 WIB**.


## 12 Desember 2026 — Koreksi arah: PENDIS dikunci sebagai ticketing sederhana

- User menegaskan bahwa PENDIS hanya perlu bekerja seperti aplikasi ticketing dengan eskalasi, bukan workflow/otorisasi yang rumit.
- Keputusan final: satu pengajuan adalah satu tiket; tiket dimiliki oleh satu divisi tujuan; hanya user aktif dari divisi terkait yang dapat melihat dan menangani tiket; eskalasi bergerak lurus mengikuti urutan SOP sampai selesai.
- Role aplikasi existing tetap berlaku untuk hak akses aplikasi secara umum. Tidak ada penugasan atau pemeriksaan role khusus untuk setiap langkah SOP. Tidak ada workflow engine.
- Pengembalian tetap kepada pemohon; setelah diperbaiki dan diajukan ulang, tiket dimulai lagi dari langkah pertama. Riwayat dan dokumen sebelumnya dipertahankan.
- Approval pejabat dilakukan melalui aksi approval di aplikasi; tidak diperlukan paraf digital atau tanda tangan elektronik. Admin tetap memiliki akses lintas divisi untuk administrasi.
- Koreksi atas pekerjaan pada checkpoint sebelumnya (13:53:48 WIB): saya terlalu jauh mengembangkan otorisasi role per langkah, mengganti state menjadi `sop_required_role_id`, menambah SQL untuk kolom tersebut, dan membuat service `SopWorkflowAuthorization`. Itu tidak diperlukan untuk model ticketing yang kini ditegaskan. Service tersebut belum dihubungkan ke endpoint dan SQL belum dieksekusi, sehingga belum mengubah perilaku workflow aplikasi atau database aktif. Persiapan itu tidak boleh diteruskan sebagai dasar implementasi.
- Dokumen keputusan, desain minimum, dan checklist diperbarui untuk menempatkan model ticketing ini sebagai keputusan yang mengikat. Checklist TKT-001 s.d. TKT-007 ditambahkan dan seluruhnya Belum diuji.
- Tugas berikutnya harus fokus pada alur tiket sederhana, pembatasan berdasarkan divisi tujuan, eskalasi SOP lurus, catatan/lampiran, approval, dan penyelesaian. Jangan menambah kompleksitas di luar itu.
- Tidak menjalankan pengujian, tidak mengeksekusi SQL, tidak mengubah staging, dan tidak mengubah branch `main`.
- Waktu pencatatan: **12 Desember 2026, 14:11:38 WIB**.


## 12 Desember 2026 — Penguncian hak penanganan tiket per divisi

- Implementasi awal diselaraskan dengan keputusan ticketing sederhana: tindakan penanganan tiket hanya dapat dilakukan user aktif yang divisi akunnya sama dengan divisi tujuan tiket.
- Pemeriksaan ini diterapkan pada endpoint perubahan status, verifikasi, reviu substansi, legal drafting, dan approval. Akses admin lintas divisi yang sebelumnya tersedia pada pemeriksaan umum tidak menjadi izin untuk menangani tiket lintas divisi.
- Notifikasi pengajuan baru dan eskalasi tidak lagi ditujukan kepada role global (termasuk Superadmin); penerima dibatasi ke user aktif pada divisi tujuan tiket.
- Akses baca/admin lintas divisi yang sudah ada tidak diubah pada task ini. Penanganan operasional lintas divisi ditolak oleh guard khusus.
- Checklist ditambah TKT-008 s.d. TKT-011; seluruhnya Belum diuji.
- Tidak mengubah urutan workflow existing pada task ini. Penerapan enam urutan SOP sebagai eskalasi ticketing menjadi pekerjaan berikutnya setelah pemetaan layanan/dokumen yang sah dipastikan; tidak ada pemetaan yang ditebak.
- Tidak menjalankan test, tidak mengeksekusi SQL, tidak mengubah staging, dan tidak mengubah branch `main`.
- Waktu pencatatan: **12 Desember 2026, 14:15:07 WIB**.


## 12 Desember 2026 — Pembersihan rancangan role per langkah

- Menghapus `sop_required_role_id` dari whitelist model `Submission` dan dari skrip SQL minimum state. State yang disiapkan untuk ticketing cukup `sop_code` dan `sop_step`, setelah pemeriksaan schema aktif.
- Menghapus service `SopWorkflowAuthorization` karena tidak sesuai keputusan ticketing sederhana dan tidak pernah dihubungkan ke endpoint.
- Menambahkan penegasan pada dokumen desain, pemetaan enam SOP, dan urutan kerja bahwa penanganan tiket ditentukan oleh divisi tujuan, bukan role per langkah.
- Checklist ditambah TKT-012; belum diuji.
- SQL tidak dieksekusi. Tidak ada perubahan database aktif, staging, atau branch `main`.
- Waktu pencatatan: **12 Desember 2026, 14:15:54 WIB**.


## 12 Desember 2026 — Konsistensi respons penolakan akses tiket

- Memastikan exception otorisasi HTTP 403 pada endpoint tindakan tiket diteruskan sebagai 403, bukan tertangkap sebagai error umum 500.
- Perubahan berlaku pada endpoint perubahan status, verifikasi, reviu substansi, legal drafting, dan approval.
- Checklist ditambah TKT-013; belum diuji.
- Waktu pencatatan: **12 Desember 2026, 14:17:06 WIB**.
