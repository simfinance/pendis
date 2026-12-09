# Panduan Uji Flow SOP OKH

## Cakupan

Panduan ini menguji alur backend untuk enam SOP yang telah didefinisikan pada `machine/config/sop_okh.php`. Alur pengajuan lama tetap digunakan untuk membuat data pengajuan. Setelah pengajuan tersedia, proses SOP dijalankan melalui endpoint khusus SOP.

## Prasyarat

1. Jalankan aplikasi pada lingkungan uji, bukan basis data produksi.
2. Pastikan migration `2026_12_09_195600_add_sop_tracking_to_submissions_table.php` telah dijalankan pada basis data uji.
3. Login menggunakan akun yang memiliki akses ke aplikasi.
4. Siapkan satu data pengajuan uji yang sudah memiliki ID.
5. Gunakan session/cookie login dan token CSRF yang berlaku untuk request POST.

Migration belum dijalankan oleh perubahan repository ini.

## Endpoint

Semua endpoint berada di bawah prefix `/workflow` dan memerlukan autentikasi.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/workflow/sop` | Daftar enam definisi SOP |
| GET | `/workflow/sop/{code}` | Detail definisi dan seluruh tahap SOP |
| GET | `/workflow/{id}/sop` | Status tahap aktif dan riwayat SOP pada pengajuan |
| POST | `/workflow/{id}/sop/start` | Memulai salah satu SOP pada pengajuan |
| POST | `/workflow/{id}/sop/step` | Menyelesaikan tahap aktif atau mengirim keputusan cabang |

## Kode SOP yang tersedia

- `mutasi-pustakawan`
- `mutasi-penerjemah`
- `telaah-sk-dirjen`
- `telaah-mou-pks`
- `pengusulan-ortaker-ptkin`
- `pelaksanaan-skm`

## Skenario uji end-to-end

### 1. Siapkan pengajuan

Buat satu pengajuan melalui form dan endpoint pengajuan lama. Catat ID pengajuan yang terbentuk. Jangan mengubah alur pengajuan lama untuk pengujian ini.

### 2. Periksa daftar SOP

Panggil:

```http
GET /workflow/sop
```

Pastikan enam SOP tampil beserta unit, nomor dokumen, tanggal, dan jumlah tahap.

### 3. Mulai SOP pada pengajuan

Panggil:

```http
POST /workflow/{id}/sop/start
Content-Type: application/json

{
    "sop_code": "mutasi-pustakawan",
    "notes": "Uji alur SOP"
}
```

Hasil yang diharapkan: HTTP 201, `sop_current_step` bernilai 1, dan satu riwayat dengan aksi `dimulai`.

Satu pengajuan hanya dapat dihubungkan ke satu SOP. Permintaan memulai SOP kedua pada pengajuan yang sama harus ditolak.

### 4. Baca tahap aktif

Panggil:

```http
GET /workflow/{id}/sop
```

Gunakan `current_step` sebagai acuan tahap aktif. Data tahap memuat aktivitas, aktor, kelengkapan, durasi, keluaran, dan keputusan jika tersedia.

### 5. Proses tahap

Untuk tahap tanpa cabang keputusan:

```http
POST /workflow/{id}/sop/step
Content-Type: application/json

{
    "notes": "Tahap telah dilaksanakan"
}
```

Untuk tahap yang memiliki cabang keputusan, kirim `decision` sesuai key yang tersedia pada definisi SOP, yaitu `yes` atau `no`:

```http
POST /workflow/{id}/sop/step
Content-Type: application/json

{
    "decision": "yes",
    "notes": "Dokumen dinyatakan lengkap"
}
```

Setelah setiap request berhasil, panggil kembali endpoint detail untuk memeriksa tahap aktif dan riwayat. Untuk cabang `no`, pastikan tahap aktif kembali ke nomor tahap yang ditentukan dokumen. Jangan menganggap semua penolakan kembali ke tahap yang sama; ikuti `next_step` pada definisi SOP.

### 6. Pastikan selesai

Lanjutkan sampai tahap terakhir. Setelah tahap terakhir dicatat, `current_step` menjadi `null` dan `is_completed` bernilai `true`. Tidak ada tahap tambahan setelah tahap terakhir dokumen.

## Validasi negatif

1. Memulai SOP dengan kode yang tidak dikenal harus ditolak.
2. Memulai SOP kedua pada pengajuan yang sudah memiliki SOP harus ditolak.
3. Menyelesaikan tahap selain tahap aktif harus ditolak.
4. Mengirim tahap bercabang tanpa `decision` harus ditolak.
5. Mengirim `decision` pada tahap tanpa cabang harus ditolak.
6. Mengirim `decision` selain key yang didefinisikan harus ditolak.
7. Mengirim proses setelah SOP selesai harus ditolak.
8. Memeriksa riwayat: setiap aksi yang berhasil harus tercatat dengan ID pengajuan, kode SOP, nomor tahap, pengguna, catatan, dan waktu.

## Batasan integrasi yang masih terbuka

- Pengguna yang login dicatat sebagai pelaksana aksi, tetapi validasi bahwa akun tersebut benar-benar memiliki jabatan/aktor pada tahap SOP belum dapat diterapkan karena skema pengguna saat ini belum menyediakan pemetaan akun ke aktor SOP.
- Pemilihan `sop_code` pada tahap mulai masih eksplisit untuk pengujian. Pemetaan otomatis dari sembilan Jenis Pengajuan Kepegawaian ke SOP tidak dibuat karena sembilan Jenis Pengajuan tersebut bukan daftar SOP dan pemetaan satu-ke-satu belum ditetapkan.
- Endpoint ini tidak mengubah status workflow lama, tabel verifikasi/reviu/legal/approval, maupun data pengajuan lama.
- Pengujian runtime dan pengujian integrasi database tetap harus dilakukan pada lingkungan uji setelah migration diterapkan.

## Trial melalui UI browser

Setelah branch ini dipasang pada lingkungan uji dan migration berhasil dijalankan:

1. Login ke aplikasi.
2. Buka menu Pengajuan dan pilih satu pengajuan uji.
3. Pada halaman Detail Pengajuan, klik **Buka Proses SOP OKH**.
4. Jika SOP belum dimulai, pilih salah satu dari enam SOP pada daftar, isi catatan awal bila diperlukan, lalu klik **Mulai SOP**.
5. UI menampilkan identitas SOP, nomor dokumen, unit, tahap aktif, aktor, kelengkapan, durasi, output, dan urutan seluruh tahap.
6. Untuk tahap biasa, isi catatan bila diperlukan lalu klik **Simpan Tahap**.
7. Untuk tahap bercabang, pilih salah satu keputusan yang ditampilkan UI sebelum menyimpan tahap.
8. Periksa tabel Riwayat Pelaksanaan setelah setiap tindakan. Tahap aktif dan riwayat akan dimuat ulang otomatis.
9. Lanjutkan sampai selesai dan pastikan UI menampilkan status **Selesai**.

UI ini menggunakan endpoint JSON SOP yang sama dengan pengujian API. Tombol proses tidak menggantikan dokumen SOP; operator tetap harus memastikan pekerjaan nyata pada tahap tersebut telah dilakukan sebelum mencatat penyelesaiannya.

### Catatan uji browser
- UI hanya dapat dibuka setelah branch `feature/sop-okh-machine` dipasang pada server uji; perubahan pada branch GitHub belum otomatis tampil pada website aktif.
- Gunakan data pengajuan khusus uji dan jangan melakukan trial pada pengajuan operasional/produksi.
- Migration harus diterapkan pada database uji sebelum halaman memuat status SOP.
- Pemilihan SOP dilakukan manual karena aturan pemetaan jenis pengajuan ke enam SOP belum disahkan.
- Pembatasan aksi menurut aktor/jabatan belum aktif karena data pemetaan pengguna ke aktor SOP belum tersedia.
