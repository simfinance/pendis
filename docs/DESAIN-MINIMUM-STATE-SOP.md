# Desain Minimum Penyimpanan Status Enam SOP

## 1. Tujuan dan batasan

Dokumen ini menetapkan kebutuhan penyimpanan minimum untuk enam alur SOP statis pada PENDIS. Desain mengikuti schema reference dari export database 09 Desember 2026, bukan koneksi live.

Tidak dibuat workflow engine, editor alur, tabel konfigurasi langkah, atau tabel role jabatan baru. Workflow existing untuk pengajuan non-SOP tetap dipertahankan.

## 2. Temuan struktur existing

Tabel `submissions` saat ini memiliki identitas layanan, jenis dokumen, jenis pengajuan, status umum, pembuat, dan timestamp. Belum ada penanda SOP, nomor langkah aktif, atau penanggung jawab langkah aktif.

Tabel `history` sudah menyimpan `id_submission`, `activity`, `status_tujuan`, `catatan`, `userid`, dan timestamp. Kolom `userid` bertipe `varchar(50)`, sedangkan ID user pada tabel `users` bertipe `int(11)`. Model `History` sudah mengizinkan kelima atribut tersebut.

## 3. Kolom minimum yang diperlukan

| Kolom | Tipe usulan | Nullable | Fungsi |
|---|---|---|---|
| `sop_code` | `varchar(40)` | Ya | Kode salah satu dari enam SOP statis. |
| `sop_step` | `smallint unsigned` | Ya | Nomor langkah aktif sesuai SOP yang dipilih. |
| `sop_assigned_user_id` | `int(11)` | Ya | ID akun yang saat ini bertanggung jawab atas langkah aktif. |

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

1. Satu langkah aktif berjalan pada satu waktu, sehingga satu kolom penanggung jawab aktif cukup. Penugasan langkah berikutnya dilakukan saat perpindahan langkah.
2. `history` existing digunakan untuk mencatat tindakan digital yang benar-benar terjadi. Tidak perlu tabel riwayat SOP baru.
3. Status umum `submissions.status` tetap untuk kompatibilitas dengan workflow lama. Nilai status tersebut tidak diganti atau dipetakan ke langkah SOP tanpa audit dampak.
4. Tidak menambahkan foreign key karena schema reference existing tidak mendefinisikan foreign key pada relasi utama, dan perubahan ini harus kompatibel dengan data lama.
5. Semua kolom nullable agar submission existing/non-SOP tidak terpengaruh.

## 5. Aturan penggunaan

- `sop_code`, `sop_step`, dan `sop_assigned_user_id` harus diisi hanya setelah jenis layanan/dokumen dipetakan secara resmi ke salah satu SOP.
- Jangan memilih SOP otomatis berdasarkan sembilan jenis pengajuan tambahan.
- Penanggung jawab harus merupakan akun aktif dalam divisi pemroses yang sesuai.
- Backend harus memeriksa divisi dan kecocokan penanggung jawab pada setiap aksi; menyembunyikan tombol saja tidak cukup.
- Perubahan langkah dan penanggung jawab dilakukan dalam satu transaksi database agar tidak ada langkah yang berpindah tanpa penugasan berikutnya.
- Catat hanya tindakan yang dilakukan di PENDIS ke `history`. Aktivitas manual/eksternal tetap tidak dibuat sebagai riwayat aplikasi palsu.
- Cabang Ortaker dan MoU/PKS yang masih memerlukan konfirmasi tidak boleh diaktifkan atau ditebak.

## 6. Skrip SQL

Skrip langsung disiapkan pada:

`machine/database/sql/2026-12-12_sop_minimum_state.sql`

Skrip tidak menggunakan Laravel migration, tidak mengisi data lama, dan dirancang dapat dijalankan ulang pada MariaDB 10.11.20. SQL belum dieksekusi pada database.

## 7. Hal yang tetap menunggu keputusan

- Pemetaan resmi kombinasi layanan/jenis dokumen ke masing-masing SOP.
- Target pengembalian pada cabang Ortaker langkah 5.
- Target langkah kembali untuk penolakan pemeriksaan MoU/PKS langkah 6.
- Keputusan apakah paraf/pengesahan tertentu tetap eksternal atau ada yang dilakukan di PENDIS.
- Penetapan akun aktual untuk aktor tiap lane, termasuk pejabat pimpinan.

Desain ini hanya menyiapkan struktur minimum; tidak menyatakan enam workflow sudah selesai diimplementasikan.
