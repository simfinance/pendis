# Checklist Pengujian PENDIS

Dokumen induk untuk seluruh pengujian perubahan PENDIS. Pengujian ditunda sampai tahap implementasi selesai sesuai instruksi user. Setiap task implementasi yang selesai wajib menambahkan skenario pengujian ke bagian **Riwayat Penambahan Checklist** sebelum pekerjaan berikutnya dinyatakan selesai.

## Aturan penggunaan

- Checklist ini adalah daftar skenario, bukan bukti bahwa pengujian telah dijalankan.
- Status awal setiap skenario adalah **Belum diuji**.
- Jangan mengubah status menjadi lulus/gagal tanpa hasil pengujian aktual.
- Pengujian dilakukan pada tahap akhir setelah seluruh implementasi dan review selesai.
- Catat lingkungan, akun/role, data uji, hasil aktual, bukti, dan tanggal saat pengujian dilaksanakan.
- Pengujian database dilakukan setelah backup dan setelah SQL disetujui untuk dieksekusi.
- Jangan menggunakan data pribadi atau kredensial produksi sebagai data uji.

## A. Database dan skrip SQL

- [ ] DB-001 — Backup database sebelum menjalankan skrip SQL. **Belum diuji**
- [ ] DB-002 — Jalankan skrip SQL pada database uji dan pastikan tabel `master_divisi` berisi empat divisi yang disepakati. **Belum diuji**
- [ ] DB-003 — Pastikan kolom `users.id_divisi` tersedia dan nullable untuk akun lama. **Belum diuji**
- [ ] DB-004 — Pastikan kolom `submissions.id_divisi_tujuan` tersedia dan nullable untuk pengajuan lama. **Belum diuji**
- [ ] DB-005 — Pastikan indeks yang didefinisikan SQL terbentuk dan tidak ada kolom/tabel existing yang terhapus atau tertimpa. **Belum diuji**
- [ ] DB-006 — Jalankan ulang skrip untuk memeriksa perilaku idempotensi pada MariaDB versi target. **Belum diuji**
- [ ] DB-007 — Pastikan data lama tidak otomatis dipetakan dari `unit_pemohon` ke divisi tujuan. **Belum diuji**
- [ ] DB-008 — Jalankan skrip `2026-12-12_master_jenis_pengajuan.sql` dan pastikan sembilan pilihan tambahan muncul aktif tanpa menghapus dua pilihan lama. **Belum diuji**
- [ ] DB-009 — Jalankan ulang skrip jenis pengajuan dan pastikan tidak membuat duplikasi nama. **Belum diuji**
- [ ] DB-010 — Jalankan skrip `2026-12-12_sop_minimum_state.sql` setelah skrip divisi; pastikan tiga kolom SOP (`sop_code`, `sop_step`, `sop_required_role_id`) dan indeks terbentuk tanpa mengubah data lama. **Belum diuji**
- [ ] DB-011 — Jalankan ulang skrip state SOP dan pastikan tidak gagal/menambah kolom atau indeks duplikat pada MariaDB versi target. **Belum diuji**

## B. Manajemen user, role, dan divisi

- [ ] USER-001 — Form tambah user memuat pilihan role yang bersumber dari `menu_group`, bukan daftar hardcoded. **Belum diuji**
- [ ] USER-002 — Role yang dipilih tersimpan pada `users.role_id` sesuai ID dari `menu_group`. **Belum diuji**
- [ ] USER-003 — Pembuatan user petugas tanpa divisi ditolak dengan pesan validasi yang sesuai. **Belum diuji**
- [ ] USER-004 — Pembuatan user dengan divisi valid berhasil. **Belum diuji**
- [ ] USER-005 — Superadmin dapat dibuat tanpa divisi sesuai kebijakan yang telah disepakati. **Belum diuji**
- [ ] USER-006 — Admin dapat mengubah role dan divisi user lama. **Belum diuji**
- [ ] USER-007 — User non-Superadmin tidak dapat membuka halaman atau endpoint manajemen user. **Belum diuji**
- [ ] USER-008 — Role ID dan nama role yang digunakan sebagai Superadmin diverifikasi terhadap data `menu_group` aktual sebelum pengujian otorisasi. **Belum diuji**

## C. Divisi tujuan pengajuan

- [ ] DIV-001 — Form pengajuan menampilkan Unit Pemohon dan Divisi Tujuan sebagai dua data berbeda. **Belum diuji**
- [ ] DIV-002 — Divisi Tujuan default mengikuti divisi akun yang sedang login. **Belum diuji**
- [ ] DIV-003 — Pemohon dapat memilih salah satu dari empat divisi tujuan. **Belum diuji**
- [ ] DIV-004 — Reset form mengembalikan Divisi Tujuan ke default akun. **Belum diuji**
- [ ] DIV-005 — Backend menolak ID divisi tujuan yang tidak valid. **Belum diuji**
- [ ] DIV-006 — Nilai `unit_pemohon` tidak berubah menjadi divisi pemroses. **Belum diuji**
- [ ] DIV-007 — Superadmin dapat menetapkan divisi tujuan pada pengajuan lama yang masih NULL. **Belum diuji**
- [ ] DIV-008 — Penetapan divisi pada pengajuan yang sudah memiliki divisi ditolak dan tidak menimpa nilai lama. **Belum diuji**

## D. Pembatasan akses internal dan tracking publik

- [ ] ACL-001 — Petugas divisi hanya melihat antrean pengajuan untuk divisinya. **Belum diuji**
- [ ] ACL-002 — Petugas divisi tidak dapat membuka detail pengajuan milik divisi lain melalui URL langsung. **Belum diuji**
- [ ] ACL-003 — Petugas divisi tidak dapat memproses atau mengubah status pengajuan milik divisi lain melalui request langsung. **Belum diuji**
- [ ] ACL-004 — Petugas divisi tidak dapat melihat atau mengunduh dokumen internal milik divisi lain. **Belum diuji**
- [ ] ACL-005 — Petugas tanpa divisi tidak memperoleh akses pemrosesan lintas divisi. **Belum diuji**
- [ ] ACL-006 — Superadmin tetap dapat melihat dan mengelola pengajuan lintas divisi. **Belum diuji**
- [ ] ACL-007 — Detail notifikasi internal tidak membuka pengajuan lintas divisi kepada petugas. **Belum diuji**
- [ ] ACL-008 — Tracking publik tetap dapat mencari/menampilkan pengajuan lintas divisi sesuai perilaku publik existing. **Belum diuji**
- [ ] ACL-009 — Pembatasan akses tidak membocorkan dokumen atau riwayat internal melalui endpoint alternatif. **Belum diuji**

## E. Kesesuaian enam SOP dan workflow

- [ ] SOP-001 — SOP Mutasi Jabatan Fungsional Pustakawan: alur 12 langkah; setiap pengembalian kembali ke pemohon dan pengajuan ulang memulai lagi dari langkah 1. **Belum diuji**
- [ ] SOP-002 — SOP Mutasi Jabatan Fungsional Penerjemah: alur 12 langkah; setiap pengembalian kembali ke pemohon dan pengajuan ulang memulai lagi dari langkah 1. **Belum diuji**
- [ ] SOP-003 — SOP Telaah Surat Keputusan Direktur Jenderal Pendidikan Islam: alur 11 langkah dan urutan paraf/pengesahan sesuai SOP. **Belum diuji**
- [ ] SOP-004 — SOP Telaah Nota Kesepahaman (MoU) dan Perjanjian Kerja Sama: alur 9 langkah; pengembalian pada pemeriksaan kembali ke pemohon dan pengajuan ulang memulai lagi dari langkah 1. **Belum diuji**
- [ ] SOP-005 — SOP Pengusulan Perubahan Ortaker PTKIN: alur 8 langkah; hasil verifikasi yang tidak memenuhi syarat dikembalikan ke pemohon dan pengajuan ulang memulai lagi dari langkah 1. **Belum diuji**
- [ ] SOP-006 — SOP Pelaksanaan Survei Kepuasan Masyarakat (SKM): alur 11 langkah; jika draft dikembalikan, pemohon memperbaiki dan pengajuan ulang memulai lagi dari langkah 1; pengolahan data eksternal tidak direkayasa sebagai proses internal. **Belum diuji**
- [ ] SOP-007 — Peran pelaksana, Ketua Tim, Kasubtim, Sekretaris, Direktur, dan Direktur Jenderal mengikuti lane SOP yang relevan. **Belum diuji**
- [ ] SOP-008 — Waktu proses, kelengkapan, output, dan dokumen tiap langkah sesuai SOP yang dipilih. **Belum diuji**
- [ ] SOP-009 — Titik persetujuan, paraf, pengesahan, dan tanda tangan tidak diasumsikan digital jika SOP/keputusan bisnis belum menetapkannya. **Belum diuji**
- [ ] SOP-017 — Langkah persetujuan/pengesahan pejabat dilakukan melalui approval di aplikasi; tidak ada kebutuhan paraf digital atau tanda tangan elektronik. **Belum diuji**
- [ ] SOP-010 — Langkah manual atau eksternal tidak dicatat sebagai status PENDIS palsu; dokumen hasilnya dapat dilampirkan pada titik digital berikutnya jika diperlukan. **Belum diuji**
- [ ] SOP-011 — Jenis pengajuan tambahan tidak otomatis menghasilkan SOP/workflow baru tanpa dasar SOP yang masuk ruang lingkup. **Belum diuji**
- [ ] SOP-012 — Pengajuan non-SOP dan data lama dengan `sop_code` NULL tetap menggunakan workflow existing tanpa perubahan. **Belum diuji**

## F. Regresi workflow existing

- [ ] REG-001 — Pengajuan existing di luar enam SOP tetap menggunakan workflow lama tanpa perubahan perilaku. **Belum diuji**
- [ ] REG-002 — Verifikasi OKH, Reviu Substansi, Legal Drafting, dan Approval Pimpinan existing tetap berfungsi sesuai hak aksesnya. **Belum diuji**
- [ ] REG-003 — Upload, preview, dan download dokumen berjalan untuk alur existing. **Belum diuji**
- [ ] REG-004 — Notifikasi dan riwayat existing tetap terbentuk dengan benar. **Belum diuji**
- [ ] REG-005 — Tracking publik existing tidak berubah akibat pembatasan akses internal. **Belum diuji**

## G. Pengujian keamanan dan penerimaan

- [ ] SEC-001 — Uji akses langsung ke setiap route internal dengan akun dari divisi berbeda. **Belum diuji**
- [ ] SEC-002 — Uji manipulasi parameter ID divisi, ID pengajuan, dan ID dokumen. **Belum diuji**
- [ ] SEC-003 — Uji otorisasi pada request POST/AJAX, bukan hanya tampilan menu atau tombol. **Belum diuji**
- [ ] UAT-001 — Perwakilan empat divisi menyetujui alur dan hak akses yang diterapkan. **Belum diuji**
- [ ] UAT-002 — Pemilik proses menyetujui kesesuaian enam workflow terhadap dokumen SOP. **Belum diuji**
- [ ] UAT-003 — Admin menyetujui mekanisme penetapan divisi untuk pengajuan lama. **Belum diuji**

## H. Penugasan aktor SOP

- [ ] ACT-001 — Role aplikasi tetap dibaca dari `menu_group` dan tidak dipakai untuk menyimpulkan jabatan/lane SOP. **Belum diuji**
- [ ] ACT-002 — Role yang berwenang pada langkah SOP berasal dari `menu_group` dan disimpan pada `sop_required_role_id`, bukan sebagai ID akun. **Belum diuji**
- [ ] ACT-003 — User aktif dengan role yang sesuai dan divisi yang benar dapat menjalankan langkah; user dari divisi lain atau tanpa divisi ditolak (kecuali pengecualian Superadmin yang berlaku). **Belum diuji**
- [ ] ACT-004 — User dengan role berbeda dari `sop_required_role_id` tidak dapat menjalankan aksi langkah aktif meskipun berada pada divisi yang sama. **Belum diuji**
- [ ] ACT-005 — Perpindahan langkah mencatat pelaku dan aktivitas digital melalui tabel `history` existing tanpa membuat riwayat palsu untuk aktivitas offline/eksternal. **Belum diuji**
- [ ] ACT-006 — Persetujuan/paraf/pengesahan eksternal hanya dicatat melalui dokumen hasil yang diunggah; aplikasi tidak mengklaim menyediakan tanda tangan elektronik. **Belum diuji**
- [ ] ACT-008 — Penambahan, pengurangan, penonaktifan, atau penggantian akun tidak mengubah hak tahap selama tersedia user aktif dengan role yang disyaratkan. **Belum diuji**
- [ ] ACT-007 — Role yang berwenang pada langkah aktif berubah secara atomik saat langkah SOP berpindah; user dengan role tahap sebelumnya tidak dapat mengambil alih tindakan. **Belum diuji**

## Riwayat Penambahan Checklist

### 12 Desember 2026 — Implementasi awal pembatasan divisi

Task yang selesai dan skenario yang ditambahkan (belum dijalankan):
- Manajemen role/divisi user: USER-001 s.d. USER-008.
- Divisi tujuan pengajuan dan pengajuan lama: DIV-001 s.d. DIV-008.
- Pembatasan akses internal dan tracking publik: ACL-001 s.d. ACL-009.
- Perubahan SQL langsung: DB-001 s.d. DB-007.

### 12 Desember 2026 — Audit enam SOP

Task yang selesai: inventarisasi enam SOP sumber dan pemetaan perbedaan alur terhadap workflow empat tahap existing.
- Tambahkan cakupan pengujian SOP-001 s.d. SOP-011.
- Belum ada pengujian yang dijalankan.


### 12 Desember 2026 — Keputusan pemisahan role aplikasi dan aktor SOP

Task yang selesai: menetapkan desain penugasan aktor SOP yang sederhana, tanpa role jabatan baru atau workflow engine.
- Tambahkan cakupan pengujian ACT-001 s.d. ACT-006.
- Seluruh skenario berstatus Belum diuji; pengujian tetap ditunda sampai tahap akhir.


### 12 Desember 2026 — Penambahan master jenis pengajuan

Task yang selesai: menyiapkan skrip SQL langsung untuk sembilan jenis pengajuan tambahan sebagai pilihan master, tanpa pemetaan workflow otomatis.
- Tambahkan cakupan pengujian DB-008 dan DB-009.
- SQL belum dieksekusi; semua skenario berstatus Belum diuji.


### 12 Desember 2026 — Desain penyimpanan minimum enam SOP

Task yang selesai: pemeriksaan struktur `submissions` dan `history` pada schema reference 09 Desember 2026, penetapan tiga kolom nullable untuk SOP statis, dan penyiapan SQL langsung.
- Tambahkan skenario DB-010 dan DB-011 untuk struktur, kompatibilitas data lama, dan idempotensi SQL.
- Tambahkan ACT-007 untuk konsistensi penanggung jawab saat perpindahan langkah.
- Tambahkan SOP-012 untuk regresi pengajuan non-SOP/legacy.
- SQL belum dieksekusi; semua skenario tetap Belum diuji.


### 12 Desember 2026 — Aturan pengembalian dan pengajuan ulang enam SOP

Task yang selesai: mencatat keputusan bahwa seluruh pengembalian pada enam SOP kembali kepada pemohon; setelah diperbaiki dan diajukan ulang, proses dimulai kembali dari langkah 1.
- [ ] SOP-013 — Pada setiap langkah pengembalian keenam SOP, pengajuan kembali ke pemohon dengan catatan perbaikan dan tidak dapat diproses petugas sebelum diajukan ulang. **Belum diuji**
- [ ] SOP-014 — Setelah pemohon mengajukan ulang, `sop_step` kembali ke 1 dan role yang berwenang ditetapkan kembali sesuai lane langkah pertama SOP. **Belum diuji**
- [ ] SOP-015 — Pengajuan ulang tidak menghapus riwayat/catatan/dokumen putaran sebelumnya dan dicatat pada submission yang sama. **Belum diuji**
- [ ] SOP-016 — Pengajuan non-SOP (`sop_code` NULL) tetap mengikuti workflow existing saat dikembalikan/diajukan ulang. **Belum diuji**
- [ ] DOC-001 — Dokumen desain minimum dan urutan kerja konsisten dengan keputusan final bahwa seluruh pengembalian enam SOP kembali ke pemohon dan pengajuan ulang dimulai dari langkah 1; tidak ada lagi instruksi tertunda yang bertentangan. **Belum diuji**
- Semua skenario baru berstatus Belum diuji; tidak ada pengujian dijalankan pada task ini.


### 12 Desember 2026 — Penyelarasan mass-assignment state submission

Task yang selesai: memperbarui whitelist `Submission::$fillable` agar kolom divisi tujuan dan state SOP yang telah disiapkan dapat disimpan melalui mass-assignment Eloquent.
- [ ] DB-012 — Setelah SQL divisi dan minimum state SOP diterapkan, simpan submission dengan `id_divisi_tujuan`, `sop_code`, `sop_step`, dan `sop_required_role_id`; pastikan seluruh nilai tersimpan sesuai input. **Belum diuji**
- [ ] REG-006 — Buat/perbarui submission non-SOP tanpa tiga atribut SOP; pastikan ketiganya tetap NULL dan alur existing tidak berubah. **Belum diuji**
- [ ] DB-012 dan REG-006 belum dijalankan; tidak ada SQL atau pengujian yang dilakukan pada task ini.


### 12 Desember 2026 — Penyelarasan dokumen keputusan pengembalian SOP

Task yang selesai: menghapus dua butir keputusan pengembalian yang sudah digantikan oleh keputusan final user dan menyelaraskan urutan kerja dengan aturan pengembalian universal.
- Tambahkan DOC-001 untuk pemeriksaan konsistensi dokumen; status tetap Belum diuji.
- Tidak ada pengujian aplikasi atau database yang dijalankan.

### 12 Desember 2026 — Keputusan approval aplikasi dan akun existing

Task yang selesai: mencatat bahwa paraf digital/tanda tangan elektronik tidak diperlukan; pengesahan dilakukan melalui approval di aplikasi. Pada saat keputusan awal, aktor masih dicatat menggunakan akun existing; ketentuan itu kemudian diperbarui oleh keputusan role-based pada catatan berikutnya.
- Tambahkan SOP-017 untuk approval pejabat di aplikasi dan ACT-008 untuk penugasan akun existing; status keduanya Belum diuji.
- Pengujian tetap ditunda sampai tahap akhir.

### 12 Desember 2026 — Perubahan mekanisme aktor SOP menjadi berbasis role

Task yang selesai: mengganti referensi penanggung jawab akun menjadi role aplikasi aktif dari `menu_group`, menyiapkan pemeriksaan backend terhadap status aktif, role, dan divisi, tanpa membuat role jabatan baru.
- [ ] DB-013 — Kolom `sop_required_role_id` tersedia dan indeks state SOP menggunakan role, bukan ID akun. **Belum diuji**
- [ ] ACT-009 — User aktif dengan role yang disyaratkan dapat memproses langkah tanpa terikat pada satu akun; user nonaktif atau role tidak cocok ditolak. **Belum diuji**
- Semua skenario baru berstatus Belum diuji; pengujian tetap ditunda sampai tahap akhir.


### 12 Desember 2026 — Keputusan model ticketing sederhana

Keputusan final: PENDIS adalah aplikasi ticketing dengan eskalasi lurus sesuai SOP. Satu tiket dimiliki satu divisi tujuan; hanya user aktif divisi tersebut yang dapat menangani tiket. Tidak ada penugasan role per langkah.

- [ ] TKT-001 — Tiket hanya muncul pada antrean divisi tujuan dan tidak dapat dibuka user divisi lain melalui URL langsung. **Belum diuji**
- [ ] TKT-002 — User aktif dalam divisi tujuan dapat membuka, mencatat tindakan, mengunggah dokumen, dan meneruskan tiket sesuai hak akses aplikasi. **Belum diuji**
- [ ] TKT-003 — Eskalasi tiket mengikuti urutan aktivitas SOP yang dipilih, tanpa workflow engine atau konfigurasi role per langkah. **Belum diuji**
- [ ] TKT-004 — Approval pejabat dilakukan melalui aksi approval di aplikasi tanpa paraf digital atau tanda tangan elektronik. **Belum diuji**
- [ ] TKT-005 — Pengembalian tiket mengirimkannya kepada pemohon; pengajuan ulang memulai urutan dari langkah pertama dan mempertahankan riwayat/dokumen sebelumnya. **Belum diuji**
- [ ] TKT-006 — Setelah seluruh eskalasi SOP selesai, tiket berstatus selesai dan tidak lagi berada dalam antrean penanganan aktif. **Belum diuji**
- [ ] TKT-007 — User divisi lain ditolak pada seluruh endpoint tindakan, dokumen, dan riwayat; admin lintas divisi tetap sesuai kewenangan administrasinya. **Belum diuji**

Catatan penyelarasan: DB-010/DB-011 dan ACT-001 s.d. ACT-009 berasal dari rancangan role/state per langkah sebelumnya. Butir tersebut tidak menjadi kriteria implementasi ticketing final jika bertentangan dengan TKT-001 s.d. TKT-007. Jangan menganggap skenario lama sebagai persetujuan untuk menerapkan role per langkah.


### 12 Desember 2026 — Otorisasi penanganan tiket berdasarkan divisi

Task yang selesai: memisahkan akses lintas divisi untuk kebutuhan administrasi dari hak menangani tiket. Aksi pemrosesan mensyaratkan user aktif dan divisi akun sama dengan divisi tujuan; notifikasi tahap dikirim kepada user aktif pada divisi tujuan.

- [ ] TKT-008 — User aktif dari divisi tujuan dapat melakukan tindakan pada tiket. **Belum diuji**
- [ ] TKT-009 — User nonaktif, user tanpa divisi, dan user dari divisi lain ditolak saat melakukan tindakan tiket, termasuk akun Superadmin yang tidak berada pada divisi tujuan. **Belum diuji**
- [ ] TKT-010 — Admin lintas divisi tetap dapat melakukan administrasi/peninjauan sesuai aksesnya, tetapi tidak dapat melakukan tindakan penanganan tiket milik divisi lain. **Belum diuji**
- [ ] TKT-011 — Notifikasi tiket baru dan eskalasi hanya dikirim kepada user aktif pada divisi tujuan, bukan seluruh user berdasarkan role global. **Belum diuji**

Semua skenario tetap Belum diuji. Tidak menjalankan pengujian pada task ini.


- [ ] TKT-012 — Struktur ticketing tidak mensyaratkan `sop_required_role_id` atau otorisasi role per langkah; status SOP hanya menyimpan kode alur dan posisi eskalasi bila diperlukan. **Belum diuji**


- [ ] TKT-013 — Request tindakan dari user yang tidak berhak menghasilkan HTTP 403 (bukan 500) dan tidak mengubah status, riwayat, atau dokumen tiket. **Belum diuji**
