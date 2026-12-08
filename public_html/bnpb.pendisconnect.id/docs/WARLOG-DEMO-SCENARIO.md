# SKENARIO DEMO — RESILIENSI WARLOG SYSTEM
### Audiens: Direktur Logistik dan Peralatan BNPB (tingkat Jenderal / L1)
### Durasi: 25–30 menit demo + 10 menit tanya jawab · Semua data berlabel **DEMO**

---

## 0. Tiga Pesan Kunci (ulangi di pembuka dan penutup)

1. **Satu Gambaran Nasional** — satu platform, tampilan berbeda per peran. Pimpinan melihat keputusan, daerah melihat wilayahnya, auditor melihat jejaknya.
2. **Rantai Akuntabilitas Penuh** — setiap butir bantuan punya jawaban atas: *siapa meminta, siapa menyetujui, siapa mengirim, siapa menerima, apa buktinya.*
3. **Pemisahan Kewenangan (Separation of Duties)** — sistem menolak, bukan hanya mencatat. Yang membuat perintah tidak bisa menyetujui perintahnya sendiri.

> Kalimat pembuka yang disarankan:
> *"Bapak, yang akan saya tunjukkan bukan aplikasi gudang. Ini sistem kendali logistik nasional — dari deteksi kebutuhan sampai bukti serah terima bergeotag, dengan jejak audit yang tidak bisa dihapus."*

---

## FASE TERPENTING (prioritas jika waktu dipotong)

| Prioritas | Fase | Halaman | Mengapa penting bagi Direktur Logistik & Peralatan |
|---|---|---|---|
| **WAJIB 1** | Dashboard Nasional + NLRI | `/dashboard` | Kesiapsiagaan nasional dalam satu layar + indeks resiliensi terjelaskan |
| **WAJIB 2** | Manajemen Distribusi + Pemisahan Kewenangan | `/manajemen-distribusi` | Inti kendali distribusi & tata kelola persetujuan — ini "wow moment" utama |
| **WAJIB 3** | Bukti Serah Terima Bergeotag di Peta Nasional | `/peta` | Jawaban atas pertanyaan klasik "bantuan benar-benar sampai atau tidak?" |
| **WAJIB 4** | Satu Platform Tampilan Berbeda (RBAC + isolasi wilayah) | login c7 | Bukti keamanan data & kesiapan multi-tier BNPB–BPBD |
| Tinggi 5 | Rantai Respons: Kebutuhan → Alokasi → Distribusi | `/kebutuhan` `/alokasi` | Alur kerja end-to-end + saran AI sebagai pendukung keputusan |
| Tinggi 6 | Notifikasi CRITICAL real-time | bell + `/notifikasi` | Kecepatan reaksi terhadap krisis stok/kesiapan |
| Sedang 7 | Tata kelola data: InaLOGPAL & Ketidaksesuaian Komoditas | `/ketidaksesuaian` | Interoperabilitas antar sistem tanpa merusak master data |
| Sedang 8 | Jejak Audit berantai-hash | `/audit` | Kesiapan pemeriksaan BPK / Inspektorat |

---

## PRA-DEMO — CHECKLIST 10 MENIT SEBELUM MASUK RUANGAN

```bash
sudo supervisorctl status            # backend, frontend, mongodb harus RUNNING
bash /app/scripts_reset_bl09.sh      # 12 perintah distribusi demo
bash /app/scripts_reset_bl08.sh      # 3 ketidaksesuaian komoditas (1/1/1)
```

Angka baseline yang HARUS muncul (hafalkan, ini jadi patokan bila ada pertanyaan):

- Dashboard: bencana aktif **2**, kekurangan kritis **3**, ketersediaan inventaris **73%**, kesiapan peralatan **62%**, kesiapan gudang **75%**, distribusi aktif **2**, risiko kritis **2**, **NLRI 75/100**
- Manajemen Distribusi: **12** perintah — 2 per status, prioritas Kritis 2 / Tinggi 3 / Normal 4 / Rendah 3, **4 lewat SLA**, **Kritis/Terlambat 5**
- Notifikasi: **CRITICAL 6 belum terbaca · WARNING 14 · INFO 0** (total 20 belum terbaca; satu alert CRITICAL berstatus SELESAI pada seed ini)
- Ketidaksesuaian Komoditas: **3 OPEN** (1 CRITICAL / 1 WARNING / 1 INFO)
- Peta: layer **Bukti Geotag** aktif dengan **5** titik bukti

Siapkan juga:
- 2 tab browser: satu untuk akun pimpinan/komando, satu untuk akun daerah (agar tidak logout–login di depan Jenderal)
- Zoom browser 90–100%, layar 1920px; mode presentasi (matikan notifikasi OS)
- Kartu kredensial tercetak: `/app/memory/test_credentials.md`

---

## BABAK 1 — HALAMAN MASUK & IDENTITAS INSTITUSI (1 menit)

**Akun:** belum login · **Halaman:** `/login`

Tunjukkan: lambang resmi BNPB, ornamen emas institusional, artwork jaringan logistik Nusantara (5.303 titik daratan + 25 koridor logistik antar 22 hub nasional).

Narasi: *"Identitas visualnya resmi BNPB — ini sistem negara, bukan produk generik. Peta di latar bukan hiasan acak; itu jaringan koridor logistik nasional."*

Opsional 10 detik: klik **Lupa password?** → tunjukkan prosedur resmi (reset melalui Administrator, tercatat di audit) — jujur bahwa belum ada reset mandiri via email.

---

## BABAK 2 — SATU GAMBARAN NASIONAL (4 menit) ⭐ WAJIB

**Akun:** `arieftrisula@gmail.com` / `Warlog#Admin2026` · **Halaman:** `/dashboard`

Alur:
1. Tunjuk **8 KPI** baris atas — semua dihitung dari saldo stok & pengiriman nyata di basis data, bukan angka statis.
2. Tunjuk **indikator cakupan** di TopBar: *Nasional / Seluruh Indonesia*.
3. Tunjuk **NLRI 75/100** dan grafik **10 dimensi** resiliensi.
4. **Drilldown bencana (baru — pakai ini di depan Jenderal):** di tabel **Bencana Aktif & Wilayah Terdampak**, klik baris **Gempa Lombok Timur (CRITICAL)** → panel **Kondisi Logistik Wilayah Terdampak** terbuka: skor **KRITIS 36** dengan rincian perhitungannya terbuka (stok 42% bobot 40, kesiapan gudang 63% bobot 30, ketepatan distribusi 50% bobot 30, dikurangi 15 poin karena peringatan CRITICAL), **Langkah Prioritas** (komoditas terparah Air Mineral 22% — kurang 936 unit), lalu blok gudang, stok, perintah distribusi (satu baris merah "lewat 6 jam"), peringatan terbuka, kebutuhan, pengiriman, alokasi, peralatan, dan jumlah bukti serah terima. Kalimat kunci: *"Dari satu klik pada nama bencana, Bapak langsung tahu kondisi logistik wilayah itu — dan angka kesiapannya bisa dibantah karena seluruh perhitungannya ditampilkan."* Tutup panel, lalu klik baris **Kekurangan Stok Kritis** → panel yang sama terbuka per wilayah
5. Tunjuk struktur **KNOW → DECIDE → DO**: apa yang sistem ketahui, apa yang harus diputuskan, apa yang sedang dikerjakan.
6. Ubah **Mode Operasi** di TopBar: NORMAL → SIAGA → TANGGAP DARURAT. Perlihatkan banner mode dan perubahan prioritas menu.

Kalimat kunci: *"Struktur layar mengikuti siklus komando: tahu dulu, putuskan, baru bertindak. Dan NLRI ini terjelaskan — setiap dimensi bisa ditelusuri sumber angkanya, bukan kotak hitam."*

---

## BABAK 3 — RANTAI RESPONS END-TO-END (5 menit)

**Akun:** tetap superadmin (atau `c3@warlog.go.id` untuk kesan peran logistik)

| Langkah | Halaman | Yang ditunjukkan |
|---|---|---|
| 1 | `/kebutuhan` | Permintaan daerah → **Verifikasi** (status berubah + tercatat) |
| 2 | `/alokasi` | Tombol **Saran AI** → rekomendasi gudang sumber + alasan. Tegaskan: AI **hanya pendukung keputusan**, manusia yang memutuskan |
| 3 | `/alokasi` | **Setujui** → stok otomatis **direservasi** (tidak bisa dipakai dua kali) |
| 4 | `/gudang` | Tunjukkan riwayat transaksi stok yang **append-only** |
| 5 | `/distribusi` | Pengiriman → Kirim → Tiba → **Bukti Digital** (SHA-256) |

Momen bernilai: coba keluarkan stok melebihi saldo → sistem **menolak** (tidak ada stok negatif, tidak ada *overselling*).

Kalimat kunci: *"Enam tahap ini tidak bisa dilompati. Setiap transisi menulis siapa, kapan, dan atas dasar apa."*

---

## BABAK 4 — MANAJEMEN DISTRIBUSI & PEMISAHAN KEWENANGAN (6 menit) ⭐⭐ PUNCAK DEMO

**Halaman:** `/manajemen-distribusi`

### 4a. Panel monitoring (akun `c2@warlog.go.id`)
- 6 kartu ringkasan: Total **12**, Draf 2, Disetujui 2, Dalam Perjalanan 2, Tiba di Tujuan 2, **Kritis/Terlambat 5 (2 kritis · 4 lewat SLA)**
- Baris **terlambat** tersorot merah dengan keterangan *"lewat SLA N jam"* — SLA diturunkan dari prioritas, bukan diisi manual
- Pencarian + filter: wilayah / status / SKU / prioritas / rentang tanggal → tunjukkan label *"Menampilkan X dari Y"*
- **Ekspor untuk rapat pimpinan:** klik **Ekspor PDF** → satu lembar A4 lanskap berkop BNPB, lengkap dengan siapa yang mengekspor, waktu, cakupan wilayah, filter yang aktif, dan baris terlambat bertinta merah. **Ekspor CSV** untuk diolah di Excel. Filter yang sedang aktif ikut terbawa — berkasnya selalu sama dengan yang di layar
- Buka **Detail** satu perintah: *stepper* 6 tahap dengan **siapa** dan **kapan** tiap tahap, riwayat lengkap, kebutuhan izin tahap berikutnya

### 4b. Demonstrasi penolakan kewenangan (INI YANG DIINGAT JENDERAL)
Skenario 3 akun, satu perintah yang sama:

1. Login **`c3@warlog.go.id`** (Manajemen Logistik) → **Buat Perintah Distribusi** → tersimpan sebagai **Draf**.
2. Masih sebagai c3 → coba **Setujui** draf buatannya sendiri → **DITOLAK (403)**, status tidak berubah sedikit pun.
   > *"Bapak, ini bukan peringatan di layar yang bisa diabaikan. Servernya menolak. Pembuat perintah tidak punya kewenangan menyetujui perintahnya sendiri."*
3. Login **`c1@warlog.go.id`** (Pimpinan Strategis) → **Setujui** → berhasil. Lalu c1 coba **Kirim dari Gudang** → **ditolak**: pimpinan menyetujui, bukan mengeksekusi.
4. Login **`c2@warlog.go.id`** → Dikirim → Dalam Perjalanan. Coba tandai **Tiba di Tujuan** → ditolak.
5. Login **`c6@warlog.go.id`** (lapangan) → **Tiba di Tujuan** berhasil. Coba **Terverifikasi** → ditolak.
6. Login **`c1`** → **Terverifikasi** → perintah selesai. Coba ulangi transisi → ditolak (siklus maju-saja, tidak ada ralat mundur).

Penutup babak: *"Satu perintah distribusi melewati empat pejabat berbeda dengan empat kewenangan berbeda. Tidak ada satu orang pun yang bisa menjalankan seluruh rantai sendiri."*

---

## BABAK 5 — BUKTI SERAH TERIMA BERGEOTAG DI PETA NASIONAL (4 menit) ⭐ WAJIB

**Akun:** superadmin atau `c2` · **Halaman:** `/peta`

1. Tunjukkan peta Leaflet + **choropleth kesiapan** 34 provinsi + 5 *layer*: Gudang, Kejadian, Rute Distribusi, Kesiapan Wilayah, **Bukti Geotag**.
2. Klik penanda **wisma ungu (Bukti Geotag)** → panel detail: pengiriman, wilayah, muatan, **penerima**, **koordinat**, akurasi GPS, **waktu pengambilan**, **SHA-256** berkas, pengunggah, tombol **Unduh**.
3. Tunjukkan **filter waktu pengambilan**: preset *7 hari / 30 hari / Semua* → label *"Menampilkan X dari Y titik bukti"*.
4. **Demonstrasi privasi:** login `c8@warlog.go.id` (Analis GIS, tanpa `evidence.geo.view`) → peta yang sama menampilkan catatan kuning *"N titik bukti geotag disembunyikan"*, **tanpa satu koordinat pun**.

Kalimat kunci: *"Foto serah terima terikat pada titik koordinat, waktu, dan sidik digital SHA-256. Kalau berkasnya diganti satu piksel, sidiknya berubah. Dan koordinat penerima bantuan hanya terbuka bagi yang berhak melihatnya."*

---

## BABAK 6 — SATU PLATFORM, TAMPILAN BERBEDA (3 menit) ⭐ WAJIB

Login berurutan, di halaman yang sama:

| Akun | Yang terlihat | Pesan |
|---|---|---|
| `c7@warlog.go.id` (BPBD Jawa Barat) | Banner *Provinsi Jawa Barat*, **hanya 2** perintah distribusi (keduanya Jawa Barat), dropdown wilayah hanya Jawa Barat | Isolasi geografis dipaksakan di **server**, bukan disembunyikan di layar |
| `c9@warlog.go.id` (TI/Keamanan) | **Tidak ada** bel notifikasi, **tidak ada** menu Manajemen Distribusi | Peran teknis tidak otomatis melihat data operasi |
| `c10@warlog.go.id` (Audit) | Bisa melihat semua, **tidak ada** tombol aksi, jejak audit terbuka | Pengawas mengamati, tidak mengeksekusi |

Tegaskan: *"Bapak bisa menambah 1.000 pengguna BPBD besok — tidak seorang pun akan melihat data provinsi lain, karena pembatasannya disuntikkan ke setiap kueri basis data."*

---

## BABAK 7 — PERINGATAN DINI & NOTIFIKASI REAL-TIME (2 menit)

**Akun:** `c2@warlog.go.id`

1. Klik **bel** di TopBar: indikator *real-time* (SSE), *chip* tingkat keparahan **CRIT 6 / WARN 14 / INFO 0**, **Tandai semua terbaca**, tautan **Riwayat**.
2. Buka `/intelijen`: katalog **aturan peringatan** (kekurangan stok, kesiapan gudang, risiko terbuka) dengan **ambang batas yang dapat diatur**. Klik **Atur** → ubah ambang → sistem langsung mengevaluasi ulang, peringatan baru muncul, perubahan ambang **tercatat berversi** di audit.
3. Buka `/notifikasi`: riwayat lengkap dengan pencarian, filter tanggal/status/kondisi, dan paginasi.

Kalimat kunci: *"Ambang batas krisis bukan hardcode programmer — itu kebijakan pimpinan, bisa diubah, berversi, dan setiap perubahannya diaudit."*

---

## BABAK 8 — TATA KELOLA DATA & INTEROPERABILITAS (3 menit)

1. `/integrasi` — endpoint **InaLOGPAL** *read-only*. **Sebut terus terang: koneksi ini MOCK/simulasi** karena belum ada kredensial API resmi. Klik **Sinkronkan** → data eksternal masuk sebagai cerminan bertanda provenans, **master data WARLOG tidak pernah ditimpa**.
2. `/pemetaan-sku` — pemetaan SKU dapat disunting, berversi, dengan validasi langsung (kategori / satuan / kemiripan nama).
3. `/ketidaksesuaian` — antrean kerja (tersedia juga **Ekspor CSV/PDF** untuk bahan rapat): **3 temuan OPEN** (CRITICAL `INA-HYG-KIT` master tidak ada, WARNING satuan berbeda, INFO nama menyimpang). Demonstrasikan siklus: **Mulai Telaah** (c9) → coba telaah oleh orang kedua → ditolak dan **menyebut nama penelaah saat ini** → **Selesaikan** (c8) dengan **justifikasi WAJIB** (catatan kosong = ditolak).

Kalimat kunci: *"Perbedaan data antar sistem tidak dihapus diam-diam. Ia menjadi tiket kerja dengan penelaah, penyelesai, alasan tertulis, dan bila datanya berubah lagi temuan itu otomatis terbuka kembali."*

---

## BABAK 9 — JEJAK AUDIT & PENUTUP (2 menit)

**Akun:** `c10@warlog.go.id` · **Halaman:** `/audit`

- Tunjukkan log **append-only berantai-hash** dengan nomor urut monoton: `distribution.approve`, `mismatch.resolve`, `evidence.upload`, `alert.config.update`, `notification.read_all`.
- Filter berdasarkan aksi/entitas → tunjukkan entri persetujuan distribusi dari Babak 4 lengkap dengan `from_status`, `to_status`, dan izin yang dipakai.
- Tegaskan: transisi yang **ditolak tidak menulis** entri audit palsu; entri tidak bisa disunting atau dihapus.

Penutup:
> *"Bapak, tiga hal yang baru kita lihat: satu gambaran nasional, rantai akuntabilitas dari permintaan sampai bukti bergeotag, dan pemisahan kewenangan yang ditegakkan sistem. Semua ini sudah berjalan di atas arsitektur yang siap dimigrasikan ke PostGIS dan Kubernetes untuk skala nasional 2026–2030."*

---

## MANAJEMEN RISIKO DEMO

| Risiko | Mitigasi |
|---|---|
| Jenderal bertanya "ini data nyata?" | Jawab langsung: **data DEMO berlabel**, logika bisnisnya nyata. Tiap halaman memang memasang lencana DEMO — jadikan itu bukti kejujuran sistem |
| Ditanya soal InaLOGPAL | Terus terang **MOCK** — butuh kredensial API resmi. Tunjukkan bahwa kontrak data & rekonsiliasinya sudah siap pasang |
| Ditanya soal AI | *Decision support only*: rekomendasi → validasi manusia → keputusan berwenang → aksi → monitoring. Model prediktif penuh masih tahap berikutnya |
| Ditanya reset password mandiri | Belum ada; butuh penyedia email dinas yang disetujui. Saat ini reset oleh Administrator dan **teraudit** |
| Jaringan lambat / sesi kedaluwarsa | Siapkan 2 tab yang sudah login; hindari logout–login berulang di depan audiens |
| Data demo kacau karena percobaan | Jalankan `scripts_reset_bl09.sh` + `scripts_reset_bl08.sh`, lalu muat ulang halaman |
| Ditanya soal lampiran besar / IoT / GPS real-time | Belum dibangun, ada di peta jalan. Jangan menjanjikan yang belum ada |

---

## VERSI 10 MENIT (jika waktu Jenderal dipotong)

1. `/dashboard` — 8 KPI + NLRI 75 + ubah mode operasi — **2 menit**
2. `/manajemen-distribusi` — panel monitoring + penolakan persetujuan c3 → c1 menyetujui — **4 menit**
3. `/peta` — bukti bergeotag + SHA-256 + redaksi koordinat untuk c8 — **2 menit**
4. `c7` login — hanya Jawa Barat — **1 menit**
5. `/audit` — jejak berantai-hash atas persetujuan tadi — **1 menit**

---

## PERMINTAAN KEPUTUSAN (ajukan di akhir)

1. Persetujuan untuk **kredensial API InaLOGPAL resmi** → mengubah integrasi dari simulasi menjadi produksi.
2. Persetujuan **penyedia email dinas** → reset password mandiri + ringkasan notifikasi harian.
3. Prioritas fase berikutnya: **ekspor laporan (CSV/PDF)** untuk rapat pimpinan, **pengelompokan titik bukti di peta**, atau **optimasi rute berbasis AI**.
