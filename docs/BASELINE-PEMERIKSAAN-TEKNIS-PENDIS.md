# Baseline Pemeriksaan Teknis PENDIS

Tanggal pemeriksaan: 12 Desember 2026
Waktu selesai: 07:22:41 WIB
Branch yang diperiksa: `main`
Commit dasar saat pemeriksaan: `181720b54a46823887f02ee52446f5b4d120a591`
Ruang pemeriksaan: repository `simfinance/pendis`, khusus aplikasi `machine/`; staging tidak diperiksa untuk perubahan dan tidak disentuh.

## 1. Ringkasan hasil

Tahap 1 — Baseline dan pemeriksaan teknis — telah diselesaikan melalui pemeriksaan statis terhadap struktur repository, route, controller, model, middleware, view, migration, serta snapshot SQL yang tersedia.

Aplikasi existing adalah Laravel 7.x (composer mengizinkan PHP `^7.2.5`, Laravel `^7.0`). Workflow existing berada dalam `WorkflowController` dan memakai empat kelompok proses yang terlihat pada menu/view: Pengajuan, Verifikasi OKH, Reviu Substansi, Legal Drafting, dan Approval Pimpinan. Dengan demikian, label tahap dan status internal perlu dibedakan dari jumlah tahap yang ditampilkan di menu.

**Belum ada perubahan kode atau database.** Tidak ada pengujian runtime karena pemeriksaan dilakukan melalui sumber repository dan snapshot SQL; koneksi ke database aktif tidak tersedia dalam pemeriksaan ini.

## 2. Struktur aplikasi dan sumber route

- Aplikasi berada pada `machine/`.
- `machine/composer.json` menetapkan Laravel `^7.0`, PHP `^7.2.5`, dan PHPUnit `^8.5` pada dependensi pengembangan.
- Route web didefinisikan di `machine/routes/web.php`.
- Sebagian route halaman dibangun dinamis dari record `menu_master` yang memiliki `controller`, menggunakan `url`, `controller`, dan `route_name`.
- Route API tidak menjadi jalur utama workflow yang diperiksa.
- `machine/app/Http/Kernel.php` mendefinisikan middleware standar Laravel, termasuk `auth`, tetapi tidak ada middleware pembatasan akses berdasarkan divisi.
- `WorkflowController`, `UserController`, `UnitController`, dan controller terkait menggunakan middleware `auth` pada constructor. Middleware tersebut hanya mengharuskan login; bukan pemeriksaan role atau divisi.

## 3. Komponen terkait pengguna dan unit

### Akun pengguna

- Model: `machine/app/User.php`.
- Kolom mass-assignable pada model: `user`, `nama`, `email`, `password`.
- Model tidak mendefinisikan atribut divisi atau relasi divisi.
- `UserController` menyediakan daftar, tambah, suspend/reset password, dan hapus akun.
- Form pengguna pada `resources/views/contents/system/users.blade.php` saat ini hanya meminta username, nama, email, dan password.
- Endpoint pengguna dilindungi `auth`, tetapi tidak ditemukan pemeriksaan admin/role pada method `data`, `submit`, `changePassword`, dan `destroy` yang diperiksa.

### Unit kerja

- Model `UnitKerja` menggunakan tabel `master_unit_kerja`.
- Form pengajuan menggunakan `applicant_unit_id` untuk menyimpan ke `submissions.unit_pemohon`.
- Snapshot SQL memuat delapan unit pemohon: Sekretariat, Direktorat KSKK Madrasah, Direktorat GTK Madrasah, Direktorat PTKI, Direktorat PAI, Direktorat Pesantren, Kanwil Kemenag, dan PTKIN.
- Daftar tersebut bukan daftar empat divisi pemroses Kepegawaian, Hukum, Kerja Sama, dan Ortala.
- Karena itu, `master_unit_kerja` tidak dapat langsung dianggap sebagai master divisi pemroses tanpa keputusan struktur data yang eksplisit.

## 4. Skema database yang dapat diverifikasi

Sumber skema yang diperiksa adalah file SQL `pent6488_pendisconnect.sql` yang tersedia dalam percakapan, dengan metadata dump 9 Desember 2026. Ini adalah snapshot, bukan koneksi langsung atau bukti skema database aktif saat ini.

Tabel yang relevan dalam snapshot:

- `users`: `id`, `is_active`, `role_id`, `user`, `nama`, `email`, `password`, token, timestamps.
- `submissions`: `id_master_layanan`, `code`, `jenis_dokumen`, `tipe_pengajuan`, `judul`, `nama_mitra`, `email_mitra`, `unit_pemohon`, `ruang_lingkup`, `dokumen_awal`, `status`, `created_by`, timestamps.
- `master_unit_kerja`: identitas dan nama unit pemohon.
- `master_jenis_pengajuan`: `id`, `nama_pengajuan`, `catatan`, `is_deleted`.
- `history`: `id_submission`, `activity`, `status_tujuan`, `catatan`, `userid`.
- Tahap proses: `submissions_verifikasi`, `submission_review`, `submission_legal`, dan `submission_approval`.
- Menu/akses: `menu_master`, `menu_akses`, `menu_group`, dan `menu_group_akses`.
- Notifikasi: `notifications`.

Tidak ditemukan deklarasi foreign key pada dump SQL yang diperiksa. Kolom relasi tampak dikelola melalui kode aplikasi.

### Ketidaksinkronan migration dan skema aplikasi

Folder `machine/database/migrations` hanya berisi tiga migration bawaan Laravel. Migration `create_users_table` membuat struktur users standar Laravel (`name`, `email`, `email_verified_at`), sedangkan model dan snapshot SQL aplikasi menggunakan struktur khusus (`user`, `nama`, `role_id`, `is_active`).

Implikasi: migration existing bukan representasi lengkap skema aplikasi aktif. Jangan menjalankan migration atau merancang perubahan skema berdasarkan asumsi bahwa seluruh tabel aplikasi dikelola oleh migration bawaan tersebut. Struktur aktual harus diverifikasi dengan akses database aktif sebelum perubahan skema diterapkan.

## 5. Role dan otorisasi yang ditemukan

Snapshot SQL memberi komentar pemetaan `users.role_id`:

| role_id | Keterangan pada snapshot |
|---:|---|
| 1 | Admin |
| 2 | Operator Unit |
| 3 | Verifikator OKH |
| 4 | Reviewer Unit Teknis |
| 5 | Legal Drafting |
| 6 | Pimpinan |

Temuan penting:

1. Tidak ditemukan tabel master role dalam snapshot; pemetaan role berada sebagai komentar pada kolom `users.role_id`.
2. Data users dalam snapshot yang diperiksa seluruhnya memiliki `role_id = 1`; snapshot ini tidak menyediakan contoh akun petugas per role untuk menguji akses.
3. `UserController@submit` tidak mengirim `role_id`. Kolom `role_id` pada snapshot memiliki default 1 yang berarti Admin. Jika snapshot ini sesuai dengan database aktif, akun baru dari endpoint tersebut berpotensi dibuat sebagai Admin. Ini harus diverifikasi dan ditangani sebelum fitur penetapan divisi diterapkan.
4. `LoginController@login` melakukan autentikasi berdasarkan username dan password; pemeriksaan `is_active` tidak terlihat pada method login tersebut.
5. Menu/akses menggunakan `menu_akses`, `menu_group`, dan `menu_group_akses`, tetapi mekanisme menu bukan pengganti otorisasi backend untuk data pengajuan.

## 6. Endpoint pengajuan, workflow, dokumen, dan riwayat

Route workflow yang ditemukan pada `machine/routes/web.php` mencakup:

- Daftar pengajuan dan submit pengajuan.
- Update status.
- Detail pengajuan.
- Daftar dan proses Verifikasi OKH.
- Daftar dan proses Reviu Substansi.
- Daftar dan proses Legal Drafting.
- Daftar dan proses Approval Pimpinan.
- Lihat dan unduh dokumen awal serta lampiran masing-masing tahap.

Temuan controller:

- `dataPengajuan` membatasi pengguna non-admin ke `created_by` miliknya sendiri; filter unit pemohon adalah filter tampilan/query, bukan pembatasan divisi.
- Daftar Verifikasi OKH, Reviu Substansi, Legal Drafting, dan Approval Pimpinan dibangun terutama berdasarkan status. Pada query yang diperiksa tidak ada pembatasan berdasarkan role atau divisi pengguna.
- `detailPengajuan` mengambil submission berdasarkan ID dan memuat seluruh history tanpa pemeriksaan role/divisi.
- Handler submit proses mengambil submission berdasarkan ID dan memeriksa status proses, tetapi tidak memeriksa kewenangan divisi pengguna.
- Endpoint lihat/unduh dokumen awal dan lampiran proses mengambil record berdasarkan ID dan memeriksa keberadaan file; tidak ditemukan pemeriksaan divisi pada method yang diperiksa.
- Dengan demikian, middleware `auth` yang ada belum memenuhi kebutuhan pembatasan lintas divisi. Pembatasan perlu mencakup query daftar sekaligus pemeriksaan ulang pada detail, aksi, dokumen, dan riwayat.

### Jalur akses tambahan yang harus masuk inventaris otorisasi

- `TrackingController@search` berada pada route publik `/tracking` tanpa middleware `auth`. Pencarian mengembalikan hingga sepuluh submission dan riwayatnya. Kebijakan apakah tracking publik tetap menampilkan data lintas divisi harus diputuskan sebelum penerapan pembatasan, bukan diubah diam-diam.
- `NotificationController@detail` memastikan notifikasi milik user yang login, tetapi mengambil submission berdasarkan `submission_id` tanpa pemeriksaan divisi. Jalur dari notifikasi harus tetap tunduk pada otorisasi detail pengajuan.
- Controller dokumen master memiliki endpoint contoh dokumen; ini adalah dokumen master, bukan lampiran pengajuan, sehingga perlu dibedakan dari akses dokumen submission.

## 7. Ketidakkonsistenan workflow existing yang perlu diverifikasi

Temuan berikut dicatat sebagai kondisi kode saat ini, bukan perubahan yang sudah diputuskan:

1. `dataLegalDrafting` dan `dataApprovalPimpinan` sama-sama mengambil submission dengan status 3.
2. `submitLegalDrafting` dan `submitApprovalPimpinan` sama-sama mensyaratkan status 3.
3. `submitLegalDrafting` yang disetujui mengubah status menjadi 4, sedangkan handler Approval Pimpinan juga mensyaratkan status 3. Secara kode, alur status ini tidak tersambung secara konsisten.
4. Snapshot `master_status` memberi label status 3 sebagai Reviu, 4 sebagai Disetujui, dan 5 sebagai Repository. Kode approval mengubah status menjadi 4, tetapi belum ditemukan transisi workflow yang jelas menuju status 5.
5. `HomeController` menghitung persetujuan dan selesai sama-sama dari status 4, serta tidak menampilkan Legal Drafting sebagai kelompok hitung terpisah.
6. Pada snapshot `menu_master`, terdapat menu Pengajuan, Verifikasi OKH, Reviu, dan Approval Pimpinan, tetapi tidak tampak entri menu Legal Drafting meskipun route/controller-nya tersedia. Snapshot menu perlu dicocokkan dengan database aktif.
7. Komentar pada kode notifikasi menyebut role tujuan untuk tahap Reviu sebagai role 5, sedangkan komentar skema menyebut role 5 sebagai Legal Drafting dan role 6 sebagai Pimpinan.

Ketidakkonsistenan ini harus dibandingkan dengan enam SOP sumber pada tahap pencocokan SOP. Jangan mengubah urutan/status hanya berdasarkan dugaan dari nama method.

## 8. View dan form terkait

- Manajemen pengguna saat ini belum memiliki input divisi.
- Form pengajuan saat ini mengirim layanan, jenis dokumen, jenis pengajuan, judul, mitra, email mitra, unit pemohon, ruang lingkup, dokumen, dan status.
- Tidak ditemukan field unit tujuan pada form pengajuan.
- Daftar pengajuan menyediakan filter status dan jenis dokumen; filter unit pemohon dikirim melalui JavaScript.
- View detail menampilkan riwayat proses.

## 9. Daftar file yang menjadi titik pemeriksaan implementasi

| Area | File |
|---|---|
| Route | `machine/routes/web.php` |
| Middleware | `machine/app/Http/Kernel.php`, `machine/app/Http/Middleware/Authenticate.php` |
| Pengguna | `machine/app/User.php`, `machine/app/Http/Controllers/UserController.php`, `machine/app/Http/Controllers/Auth/LoginController.php`, `machine/resources/views/contents/system/users.blade.php` |
| Pengajuan/workflow | `machine/app/Submission.php`, `machine/app/Http/Controllers/WorkflowController.php` |
| Unit pemohon | `machine/app/UnitKerja.php`, `machine/app/Http/Controllers/UnitController.php` |
| Dashboard | `machine/app/Http/Controllers/HomeController.php` |
| Riwayat | `machine/app/History.php`, `machine/resources/views/contents/workflow/history.blade.php` |
| Dokumen | `machine/app/Http/Controllers/WorkflowController.php`, `machine/app/Http/Controllers/DokumenController.php` |
| Notifikasi | `machine/app/Http/Controllers/NotificationController.php`, `machine/app/Services/NotificationService.php` |
| Tracking publik | `machine/app/Http/Controllers/TrackingController.php`, route `/tracking` |
| Master menu | `machine/app/MasterMenu.php`, `machine/app/Providers/RouteServiceProvider.php` |
| Migration | `machine/database/migrations/` |

## 10. Gerbang Tahap 1 dan hal yang belum dapat dipastikan

**Selesai pada pemeriksaan statis:**

- Struktur aplikasi dan jalur route/controller utama telah diidentifikasi.
- File model, middleware, view, dan migration yang terkait telah diinventarisasi.
- Pemetaan role yang tertulis dalam snapshot SQL telah dicatat.
- Jalur daftar, detail, aksi, dokumen, riwayat, notifikasi, dan tracking publik telah diinventarisasi.
- Risiko ketidaksinkronan status Legal Drafting/Approval telah dicatat.
- Titik file yang akan diperiksa pada implementasi berikutnya telah didaftarkan.

**Belum dapat dipastikan tanpa akses database aktif:**

- Apakah struktur dan data snapshot SQL 9 Desember 2026 sama dengan database produksi saat ini.
- Apakah role_id, menu_master, dan konfigurasi akses aktual masih sama dengan snapshot.
- Apakah migration pernah dijalankan atau tabel aplikasi dibuat manual/di luar migration.
- Apakah ada endpoint tambahan yang didaftarkan oleh data menu aktif dan tidak terdapat pada snapshot.

**Belum dilakukan pada Tahap 1:**

- Perubahan kode, migration, atau data.
- Perubahan workflow/status.
- Penetapan divisi pengguna atau unit tujuan.
- Pengujian integrasi ke database produksi.
- Pengujian akses memakai akun dari masing-masing role.
- Perubahan atau pemeriksaan terhadap staging.

## 11. Rekomendasi gerbang sebelum Tahap 2

Sebelum mendefinisikan penyimpanan empat divisi, perlu memperoleh konfirmasi skema database aktif dan kebijakan tracking publik. Temuan role default 1 juga perlu ditangani sebagai risiko akses sebelum pembuatan akun petugas divisi. Setelah itu barulah rancangan master divisi dan atribut pengguna dapat dibuat tanpa mengasumsikan struktur yang belum terbukti.
