# Desain Minimum Penyimpanan Status Enam SOP

## 1. Tujuan dan batasan

Dokumen ini menetapkan kebutuhan penyimpanan minimum untuk enam alur SOP statis pada PENDIS. Desain mengikuti schema reference dari export database 09 Desember 2026, bukan koneksi live.

Tidak dibuat workflow engine, editor alur, tabel konfigurasi langkah, atau tabel role jabatan baru. Workflow existing untuk pengajuan non-SOP tetap dipertahankan.

## 2. Temuan struktur existing

Tabel `submissions` saat ini memiliki identitas layanan, jenis dokumen, jenis pengajuan, status umum, pembuat, dan timestamp. Belum ada penanda SOP, nomor langkah aktif, atau role yang berwenang pada langkah aktif.

Tabel `history` sudah menyimpan `id_submission`, `activity`, `status_tujuan`, `catatan`, `userid`, dan timestamp. Kolom `userid` bertipe `varchar(50)`, sedangkan ID user pada tabel `users` bertipe `int(11)`. Model `History` sudah mengizinkan kelima atribut tersebut.

## 3. Kolom minimum yang diperlukan

| Kolom | Tipe usulan | Nullable | Fungsi |
|---|---|---|---|
| `sop_code` | `varchar(40)` | Ya | Kode salah satu dari enam SOP statis. |
| `sop_step` | `smallint unsigned` | Ya | Nomor langkah aktif sesuai SOP yang dipilih. |
| `sop_required_role_id` | `int(11)` | Ya | ID role aplikasi dari `menu_group` yang berhak menjalankan langkah aktif. |

Ketiga kolom diletakkan pada `submissions`. Nilai NULL berarti pengajuan tidak menggunakan workflow SOP atau merupakan data lama yang belum diklasifikasikan. Tidak ada backfill otomatis.

Kode SOP yang disiapkan untuk implementasi statis:
- `KEP_PUSTAKAWAN`
- `KEP_PENERJEMAH`
- `HUKUM_SK_DIRJEN`
- `KS_MOU_PKS`
- `ORTALA_ORTAKER`
- `ORTALA_SKM`

Kode tersebut adalah identifier teknis, bukan aturan pemetaan otomatis dari jenis layanan atau jenis pengajuan.

## 4. Alasan tidak menambah tabel dan kolom lain

1. Satu langkah aktif berjalan pada satu waktu, sehingga satu kolom role yang berwenang cukup. Role aktif berubah saat perpindahan langkah.
2. `history` existing digunakan untuk mencatat tindakan digital yang benar-benar terjadi. Tidak perlu tabel riwayat SOP baru.
3. Status umum `submissions.status` tetap untuk kompatibilitas dengan workflow lama. Nilai status tersebut tidak diganti atau dipetakan ke langkah SOP tanpa audit dampak.
4. Tidak menambahkan foreign key karena schema reference existing tidak mendefinisikan foreign key pada relasi utama, dan perubahan ini harus kompatibel dengan data lama.
5. Semua kolom nullable agar submission existing/non-SOP tidak terpengaruh.

## 5. Aturan penggunaan

- `sop_code`, `sop_step`, dan `sop_required_role_id` hanya diisi setelah jenis layanan/dokumen dipetakan secara resmi ke salah satu SOP.
- Jangan memilih SOP otomatis berdasarkan sembilan jenis pengajuan tambahan.
- Role tahap diambil dari `menu_group` yang sudah ada. Pemeriksaan dilakukan terhadap `users.role_id`, bukan ID akun tertentu.
- User yang menjalankan aksi harus aktif (`users.is_active = 1`), memiliki role yang sama dengan `sop_required_role_id`, dan berada pada divisi tujuan pengajuan. Superadmin tetap mengikuti pemeriksaan role tahap; pengecualian divisi mengikuti kebijakan akses lintas divisi yang sudah berlaku.
- Penambahan, pengurangan, atau pergantian akun tidak mengubah konfigurasi tahap selama akun aktif dengan role yang diperlukan masih tersedia.
- Jangan membuat role jabatan baru untuk Ketua Tim, Kasubtim, Sekretaris, Direktur, atau Pelaksana. Jangan pula menganggap nama jabatan SOP otomatis sama dengan role aplikasi.
- Backend wajib memeriksa status aktif, role, dan divisi pada setiap aksi; menyembunyikan tombol saja tidak cukup.
- Perubahan langkah dan role yang berwenang dilakukan dalam satu transaksi database agar tidak ada langkah yang berpindah tanpa aturan akses tahap berikutnya.
- Persetujuan/pengesahan dilakukan melalui aksi approval di aplikasi pada langkah pejabat yang relevan. Tidak diperlukan paraf digital atau tanda tangan elektronik.
- Catat hanya tindakan yang benar-benar dilakukan di PENDIS ke `history`. Aktivitas manual/eksternal tetap tidak dibuat sebagai riwayat aplikasi palsu.
- Cabang Ortaker dan MoU/PKS yang masih memerlukan konfirmasi tidak boleh diaktifkan atau ditebak.

## 6. Skrip SQL

Skrip langsung disiapkan pada:

`machine/database/sql/2026-12-12_sop_minimum_state.sql`

Skrip tidak menggunakan Laravel migration, tidak mengisi data lama, dan dirancang dapat dijalankan ulang pada MariaDB 10.11.20. SQL belum dieksekusi pada database.

## 7. Hal yang tetap menunggu keputusan

- Pemetaan resmi kombinasi layanan/jenis dokumen ke masing-masing SOP.
- Pemetaan role aplikasi `menu_group` yang sudah ada ke kewenangan tiap lane/tahap SOP. Export 09 Desember 2026 hanya menunjukkan role aplikasi, bukan pemetaan formal role tersebut ke seluruh jabatan pada enam SOP.

Aturan pengembalian untuk seluruh enam SOP sudah ditetapkan pada Bagian 8: setiap pengembalian kembali kepada pemohon dan pengajuan ulang memulai dari langkah 1. Karena itu, target kembali ke langkah sebelumnya bukan lagi keputusan yang tertunda.

Desain ini hanya menyiapkan struktur minimum; tidak menyatakan enam workflow sudah selesai diimplementasikan.


## 8. Ketentuan pengembalian dan pengajuan ulang

Ketentuan ini telah dikonfirmasi untuk seluruh enam SOP:

1. Setiap tindakan pengembalian pada langkah SOP mengembalikan pengajuan kepada pemohon, disertai catatan perbaikan.
2. Pengajuan yang dikembalikan menunggu perbaikan dari pemohon; tidak diteruskan ke aktor langkah sebelumnya.
3. Setelah pemohon memperbaiki dan mengajukan ulang, proses SOP dimulai kembali dari langkah 1.
4. State langkah aktif direset menjadi `sop_step = 1`. Role yang berwenang untuk langkah pertama ditetapkan kembali sesuai lane langkah 1 pada SOP terkait; jangan mempertahankan role dari putaran sebelumnya.
5. Riwayat pengembalian, catatan, dokumen, dan tindakan putaran sebelumnya tidak dihapus. Pengajuan ulang dicatat sebagai tindakan baru pada `history` untuk submission yang sama.
6. Ketentuan ini berlaku untuk semua jenis pengembalian pada keenam SOP, termasuk verifikasi kelengkapan, pemeriksaan draft, dan hasil yang tidak memenuhi syarat. Ini menggantikan interpretasi teknis "kembali ke tahap sebelumnya" untuk alur aplikasi PENDIS.

Reset langkah dan penugasan awal harus dilakukan dalam satu transaksi database saat pemohon mengajukan ulang. Perubahan ini hanya berlaku untuk submission yang memiliki `sop_code`; pengajuan non-SOP tetap mengikuti workflow existing.


## 9. Keputusan terbaru: model ticketing sederhana

Bagian ini **menggantikan rancangan role per langkah pada Bagian 3–7** apabila ada pertentangan.

PENDIS menggunakan model ticketing sederhana:
- Satu submission menjadi satu tiket.
- Tiket dimiliki oleh satu divisi tujuan.
- Hanya user aktif pada divisi tujuan yang dapat melihat dan menangani tiket tersebut, dengan pemeriksaan backend.
- Eskalasi berjalan lurus mengikuti urutan aktivitas SOP. Tidak ada workflow engine, konfigurasi aktor/lane per langkah, atau pembatasan tindakan berdasarkan `sop_required_role_id`.
- Role aplikasi existing tetap dipakai untuk hak akses aplikasi secara umum, bukan untuk memetakan jabatan SOP satu per satu.
- Approval pejabat dilakukan melalui aksi approval di aplikasi; tidak ada paraf digital atau tanda tangan elektronik.
- Pengembalian selalu kepada pemohon. Setelah diperbaiki dan diajukan ulang, tiket memulai lagi dari langkah pertama. Riwayat dan dokumen sebelumnya dipertahankan.
- Selesai berarti seluruh eskalasi yang diwajibkan SOP telah dilalui dan tiket ditutup.

Dengan keputusan ini, kolom `sop_required_role_id` dan service `SopWorkflowAuthorization` yang sempat disiapkan tidak menjadi kebutuhan desain final dan tidak boleh dipakai sebagai guard per langkah. Jangan mengeksekusi SQL untuk menambah kolom tersebut hanya berdasarkan rancangan lama. Struktur state yang benar-benar diperlukan akan ditentukan secara minimal saat implementasi ticketing, setelah diperiksa terhadap schema yang berlaku.

Pemetaan jenis layanan/dokumen ke enam SOP tetap harus akurat sebelum tiket diarahkan ke salah satu alur; jangan menebak pemetaan.


## 10. Penyederhanaan state ticketing

Desain final hanya memerlukan identitas alur SOP (`sop_code`) dan posisi eskalasi saat ini (`sop_step`) pada tiket, apabila keduanya memang belum tersedia pada database yang akan digunakan.

- Tidak menyimpan `sop_required_role_id`; hak menangani tiket ditentukan oleh user aktif dan divisi tujuan.
- Tidak ada service otorisasi role per langkah.
- Riwayat tindakan tetap menggunakan tabel `history` existing.
- Sebelum SQL dijalankan, periksa schema aktif. Jangan menambah kolom yang ternyata sudah tersedia.
