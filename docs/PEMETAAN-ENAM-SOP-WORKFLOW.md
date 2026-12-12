# Pemetaan Enam SOP terhadap Workflow PENDIS

## 1. Tujuan dan batasan

Dokumen ini mencocokkan enam SOP yang ditetapkan klien dengan workflow existing pada aplikasi. Sumber alur, pelaksana, kelengkapan, waktu, output, dan cabang proses berasal dari PDF di `SOP OKH.zip`. Pemetaan ini tidak menambah SOP di luar ruang lingkup.

Empat unit dan enam SOP:
1. Kepegawaian: SOP Mutasi Jabatan Fungsional Pustakawan; SOP Mutasi Jabatan Fungsional Penerjemah.
2. Hukum: SOP Telaah Surat Keputusan Direktur Jenderal Pendidikan Islam.
3. Kerja Sama: SOP Telaah Nota Kesepahaman (MoU) dan Perjanjian Kerja Sama Bidang Pendidikan Islam.
4. Ortala: SOP Pengusulan Perubahan Ortaker PTKIN; SOP Pelaksanaan Survei Kepuasan Masyarakat.

Sembilan jenis pengajuan tambahan tetap merupakan pilihan master pengajuan. Dokumen SOP yang ditetapkan tidak memberi dasar untuk otomatis membentuk sembilan workflow baru.

## 2. Pemetaan terhadap workflow existing

Workflow existing pada `WorkflowController` memiliki empat antrean/tahap tetap:
1. Verifikasi OKH.
2. Reviu Substansi.
3. Legal Drafting.
4. Approval Pimpinan.

Empat tahap tersebut tidak sama dengan enam SOP di bawah. SOP sumber berisi 8–12 langkah, beberapa aktor berbeda, keluaran antara, cabang kembali, pengesahan, dan aktivitas manual/eksternal. Karena itu empat tahap existing tidak boleh dianggap sebagai representasi lengkap enam SOP hanya dengan mengganti label atau jenis dokumen.

Keputusan implementasi yang disarankan: pertahankan workflow lama untuk pengajuan existing/non-SOP; implementasikan enam alur secara statis dan eksplisit sesuai SOP, tanpa workflow engine/editor dinamis. Jangan mengubah semua pengajuan lama ke alur SOP.

## 3. Rincian sumber per SOP

### 3.1 Kepegawaian — SOP Mutasi Jabatan Fungsional Pustakawan

- Nomor: 4758/KP/6/2026.
- Tanggal pembuatan: 04 Juni 2026.
- Jumlah langkah: 12.

| Langkah | Kegiatan inti | Pelaksana/lane | Waktu | Output atau cabang |
|---|---|---|---|---|
| 1 | Mengusulkan mutasi jabatan | Pengusul | 5 menit | Berkas usulan |
| 2 | Menerima usulan dari Kanwil (untuk madrasah)/PTKIN/Unit Eselon 1/BDK | Sekretaris Direktorat Jenderal | 5 menit | Arahan/disposisi |
| 3 | Menugaskan Ketua Tim | Sekretaris Direktorat Jenderal | 5 menit | Berkas usulan dan arahan |
| 4 | Menugaskan Kasubtim | Ketua Tim | 5 menit | Berkas usulan dan arahan |
| 5 | Menugaskan Pelaksana/Fungsional | Kasubtim | 5 menit | Berkas usulan dan arahan |
| 6 | Memverifikasi dan memvalidasi berkas usulan | Pelaksana/Fungsional | 30 menit | Tidak lengkap: dikembalikan kepada Pengusul; lengkap: lanjut |
| 7 | Menyusun draft surat rekomendasi mutasi | Pelaksana/Fungsional | 10 menit | Draft surat rekomendasi |
| 8 | Memeriksa draft surat rekomendasi | Kasubtim | 5 menit | Tidak disetujui: dikembalikan kepada pemohon; setelah diajukan ulang, proses dimulai dari langkah 1 |
| 9 | Menyetujui draft surat rekomendasi | Ketua Tim | 5 menit | Draft yang diparaf |
| 10 | Menyetujui draft surat rekomendasi | Sekretaris Direktorat Jenderal | 30 menit | Draft yang diparaf |
| 11 | Mengesahkan draft surat rekomendasi | Direktur Jenderal | 2 hari | Surat rekomendasi |
| 12 | Mendokumentasikan dan mengirim rekomendasi ke satker pengusul | Pelaksana/Fungsional | 5 menit | Dokumen manual/digital |

Catatan: diagram lane dan tabel SOP menjadi acuan final untuk actor per langkah. Ketentuan operasional PENDIS yang telah dikonfirmasi pemilik proses menetapkan bahwa setiap pengembalian pada langkah mana pun diarahkan kepada pemohon. Setelah diperbaiki dan diajukan ulang, alur dimulai kembali dari langkah 1; bukan kembali ke langkah sebelumnya.

### 3.2 Kepegawaian — SOP Mutasi Jabatan Fungsional Penerjemah

- Nomor: 4759/KP/6/2026.
- Tanggal pembuatan: 04 Juni 2026.
- Jumlah langkah: 12.

| Langkah | Kegiatan inti | Waktu | Output atau cabang |
|---|---|---|---|
| 1 | Mengusulkan mutasi jabatan | 5 menit | Berkas usulan |
| 2 | Menerima usulan dari Kanwil/PTKIN/Unit Eselon I lain | 5 menit | Arahan/disposisi |
| 3 | Menugaskan Ketua Tim | 5 menit | Berkas usulan dan arahan |
| 4 | Menugaskan Kasubtim | 5 menit | Berkas usulan dan arahan |
| 5 | Menugaskan Pelaksana/Fungsional | 5 menit | Berkas usulan dan arahan |
| 6 | Memverifikasi dan memvalidasi berkas usulan | 30 menit | Tidak lengkap: dikembalikan kepada Pengusul; lengkap: lanjut |
| 7 | Menyusun draft surat rekomendasi mutasi | 10 menit | Draft surat rekomendasi |
| 8 | Memeriksa draft surat rekomendasi | 5 menit | Tidak disetujui: dikembalikan kepada pemohon; setelah diajukan ulang, proses dimulai dari langkah 1 |
| 9 | Menyetujui draft surat rekomendasi | 5 menit | Draft diparaf |
| 10 | Menyetujui draft surat rekomendasi | 30 menit | Draft diparaf |
| 11 | Mengesahkan draft surat rekomendasi | 2 hari | Surat rekomendasi |
| 12 | Mendokumentasikan dan mengirim rekomendasi ke satker pengusul | 5 menit | Dokumen manual/digital |

Catatan: SOP Penerjemah memiliki urutan 12 langkah yang sangat mirip dengan Pustakawan, tetapi langkah penerimaan menyebut sumber usulan Kanwil/PTKIN/Unit Eselon I lain. Jangan menyatukan dua SOP menjadi satu definisi yang menghilangkan perbedaan tersebut. Penetapan actor per lane mengikuti diagram PDF Penerjemah. Jika pengajuan dikembalikan, pemohon memperbaiki lalu mengajukan ulang; proses dimulai lagi dari langkah 1.

### 3.3 Hukum — SOP Telaah Surat Keputusan Direktur Jenderal Pendidikan Islam

- Nomor: 5008/HK/6/2026.
- Tanggal pembuatan: 09 Juni 2026.
- Jumlah langkah: 11.

| Langkah | Kegiatan inti | Waktu | Output |
|---|---|---|---|
| 1 | Menerima draf SK dari Direktorat | 5 menit | Draft SK dan arahan/disposisi |
| 2 | Menugaskan Ketua Tim untuk telaah dan analisis | 5 menit | Draft SK dan arahan |
| 3 | Menugaskan Kasubtim Hukum | 5 menit | Draft SK dan arahan |
| 4 | Menugaskan Pelaksana/Fungsional | 5 menit | Draft SK dan arahan |
| 5 | Melakukan telaah terhadap SK | 5 hari | Draft SK dan dokumen peraturan terkait |
| 6 | Menyempurnakan draft final SK | 8 jam | Draft final SK |
| 7 | Menyetujui draft SK | 10 menit | Draft final diparaf Direktur |
| 8 | Menyetujui draft SK | 15 menit | Draft final diparaf Sekretaris |
| 9 | Mengesahkan draft SK | 8 jam | SK ditandatangani |
| 10 | Memberikan nomor SK | 5 menit | SK yang dinomori |
| 11 | Mengirim dan mendokumentasikan SK ke Direktur | 5 menit | Dokumen manual/digital |

Urutan paraf Direktur, paraf Sekretaris, pengesahan Direktur Jenderal, pemberian nomor, dan pengiriman tidak boleh disederhanakan menjadi satu status persetujuan.

### 3.4 Kerja Sama — SOP Telaah Nota Kesepahaman (MoU) dan Perjanjian Kerja Sama Bidang Pendidikan Islam

- Nomor: 6120/HK/07/2026.
- Tanggal pembuatan: 03 Juli 2026.
- Jumlah langkah: 9.

| Langkah | Kegiatan inti | Pelaksana sesuai lane | Waktu | Output atau cabang |
|---|---|---|---|---|
| 1 | Menerima rancangan MoU/Perjanjian Kerja Sama dari Direktorat | Sekretaris Direktorat Jenderal | 5 menit | Draft MoU, arahan/disposisi |
| 2 | Menugaskan Ketua Tim OKH | Sekretaris Direktorat Jenderal | 5 menit | Draft dan arahan |
| 3 | Menugaskan Kasubtim Kerja Sama | Ketua Tim | 5 menit | Draft dan arahan |
| 4 | Menugaskan Pelaksana/Fungsional | Kasubtim | 5 menit | Draft dan arahan |
| 5 | Telaah substansi dan legal drafting | Pelaksana/Fungsional | 8 jam | Draft hasil telaah; melibatkan unit kerja terkait dan Biro HKLN |
| 6 | Memeriksa rancangan final | Kasubtim | 10 menit | Disetujui: lanjut; tidak disetujui: kembali ke tahap sebelumnya |
| 7 | Menyetujui rancangan final | Ketua Tim | 10 menit | Draft diparaf Ketua Tim |
| 8 | Menyetujui rancangan final | Sekretaris Direktorat Jenderal | 30 menit | Draft diparaf Sekretaris |
| 9 | Mengirim dan mendokumentasikan MoU/PKS kepada unit terkait | Pelaksana/Fungsional | 5 menit | Dokumen manual/digital |

SOP menyebut pelibatan unit kerja terkait dan Biro HKLN pada langkah 5. PENDIS tidak boleh mengklaim pihak-pihak tersebut telah menyetujui kecuali terdapat tindakan/konfirmasi yang memang dilakukan. Ketentuan operasional PENDIS yang telah dikonfirmasi menetapkan bahwa jika langkah 6 mengembalikan rancangan, pengajuan dikembalikan kepada pemohon; setelah diperbaiki dan diajukan ulang, proses dimulai lagi dari langkah 1.

### 3.5 Ortala — SOP Pengusulan Perubahan Ortaker PTKIN

- Nomor: 4368/OT/5/2026.
- Tanggal pembuatan: 20 Mei 2026.
- Jumlah langkah: 8.

| Langkah | Kegiatan inti | Waktu | Output atau cabang |
|---|---|---|---|
| 1 | PTKI mengirimkan usulan | 5 menit | Berkas usulan |
| 2 | Sekretaris memerintahkan Ketua Tim OKH | 5 menit | Data usulan |
| 3 | Ketua Tim memerintahkan Kasubtim Ortala | 5 menit | Data usulan |
| 4 | Kasubtim memerintahkan pelaksana untuk verifikasi | 5 menit | Data usulan |
| 5 | Pelaksana memverifikasi usulan | 30 menit | Memenuhi syarat: lanjut; tidak memenuhi syarat: dikembalikan |
| 6 | Ketua Tim menyetujui hasil asesmen | 10 menit | Draft hasil asesmen diparaf Ketua Tim |
| 7 | Sekretaris mengesahkan hasil asesmen | 30 menit | Hasil asesmen |
| 8 | Mengirim/mendokumentasikan hasil asesmen kepada Biro Ortala | 5 menit | Hasil asesmen |

Jika langkah 5 menyatakan usulan tidak memenuhi syarat, PENDIS mengembalikan pengajuan kepada pemohon. Setelah diperbaiki dan diajukan ulang, proses dimulai kembali dari langkah 1.

### 3.6 Ortala — SOP Pelaksanaan Survei Kepuasan Masyarakat (SKM)

- Nomor: 5261/OT/6/2026.
- Tanggal pembuatan: 17 Juni 2026.
- Jumlah langkah: 11.

| Langkah | Kegiatan inti | Pelaksana sesuai lane | Waktu | Output atau cabang |
|---|---|---|---|---|
| 1 | Memerintahkan Ketua Tim OKH melakukan SKM | Sekretaris Direktorat Jenderal | 5 menit | Arahan/disposisi |
| 2 | Memerintahkan Kasubtim Ortala melakukan SKM | Ketua Tim | 5 menit | Arahan/disposisi |
| 3 | Memerintahkan Pelaksana/Fungsional mengolah jawaban pada platform SKM yang dipublikasikan | Kasubtim | 5 menit | Arahan/disposisi |
| 4 | Mengolah jawaban responden pada platform SKM yang dipublikasikan | Pelaksana/Fungsional | 2 jam | Data jawaban terolah |
| 5 | Menyusun draft laporan hasil SKM | Pelaksana/Fungsional | 2 jam | Draft laporan |
| 6 | Memeriksa draft laporan | Kasubtim | 30 menit | Tidak disetujui: dikembalikan kepada pemohon; setelah diajukan ulang, proses dimulai dari langkah 1 |
| 7 | Menyetujui draft laporan | Ketua Tim | 5 menit | Draft diparaf |
| 8 | Menyetujui draft laporan | Sekretaris Direktorat Jenderal | 5 menit | Draft diparaf |
| 9 | Mengesahkan laporan hasil SKM | Direktur Jenderal | 1 jam | Laporan ditandatangani |
| 10 | Menyusun bahan publikasi dan mengirim ke Tim Humas | Pelaksana/Fungsional | 1 jam | Bahan publikasi |
| 11 | Mendokumentasikan laporan hasil SKM | Pelaksana/Fungsional | 5 menit | Dokumentasi manual/digital |

Platform SKM yang telah dipublikasikan adalah platform eksternal dan bukan bagian yang dibangun ulang di PENDIS. PENDIS hanya mencatat/menyimpan keluaran yang relevan pada checkpoint digital, misalnya data/draft/laporan hasil yang diunggah oleh petugas. Aktivitas pengolahan di platform eksternal tidak boleh direkayasa menjadi status proses internal PENDIS.

## 4. Pemeriksaan master layanan pada export database 09 Desember 2026

Export database memuat master berikut yang dapat menjadi petunjuk penelusuran layanan, tetapi tidak cukup untuk menetapkan semua pemetaan SOP secara otomatis:

| ID layanan | Nama layanan pada export | Catatan pemeriksaan |
|---|---|---|
| 5 | Layanan Sekretariat Pustakawan dan Penerjemah | Kandidat layanan untuk dua SOP Kepegawaian; jenis dokumen aktif yang terlihat pada export adalah Proposal dan Rancangan Surat Keputusan. Export tidak memisahkan Pustakawan dan Penerjemah pada master layanan. |
| 6 | Layanan Perubahan Ortaket PTKIN | Kandidat paling jelas untuk SOP Ortaker PTKIN. |
| 7 | Layanan Penyusunan/Telaah Surat Keputusan | Kandidat untuk SOP Telaah SK Dirjen; tetap perlu pencocokan dengan konfigurasi form dan pemilik proses. |
| 9 | Layanan Kerja Sama | Kandidat untuk SOP MoU/PKS, tetapi jenis dokumen aktif MoU/PKS pada export masih terhubung ke layanan ID 1 yang berstatus dihapus. Perlu pemeriksaan data aplikasi aktif sebelum mengubah relasi. |
| 8 | Layanan Kerja Sama Pelayanan Hukum Ortala | Nama layanan tidak cukup menjelaskan apakah terkait SOP SKM atau proses lain. Tidak dipetakan otomatis. |
| 10 | Layanan Hukum pada Katalog Layanan | Nama layanan tidak cukup untuk menetapkan SOP tertentu. Tidak dipetakan otomatis. |

Pada export, master jenis pengajuan hanya berisi dua pilihan lama: "Telaah dan Penyusunan" dan "Permohonan Surat Pengantar". Sembilan jenis pengajuan tambahan merupakan pilihan master yang berdiri sendiri. Tidak ada bukti pada export bahwa sembilan jenis tersebut harus dipasangkan satu per satu ke enam SOP.

**Batas implementasi:** jangan mengubah relasi `master_jenis_dokumen`, `master_layanan`, atau data submission lama hanya berdasarkan dugaan nama layanan. SOP yang tepat harus dipilih berdasarkan kombinasi jenis layanan/dokumen yang telah disetujui pemilik proses, bukan dari sembilan jenis pengajuan tambahan.

## 5. Implikasi terhadap implementasi

1. Enam SOP memerlukan enam alur statis yang jelas. Jangan menggunakan satu alur generik empat tahap sebagai pengganti urutan SOP.
2. Workflow lama empat tahap dipertahankan untuk pengajuan existing/non-SOP agar tidak merusak proses yang sudah berjalan.
3. Setiap alur SOP perlu menyimpan penanda SOP dan tahap aktif, serta riwayat perpindahan langkah yang relevan. Rincian skema SQL disusun setelah desain statis disetujui dan dibandingkan dengan schema DB aktual.
4. Aksi pada setiap lane SOP diotorisasi berdasarkan role user existing dari `menu_group`, bukan ID akun tertentu. User harus aktif dan berada pada divisi pemroses yang sesuai. Penambahan atau pengurangan akun tidak mengubah kewenangan tahap selama masih ada user aktif dengan role yang disyaratkan. Nama jabatan pada lane SOP tidak otomatis dipetakan ke nama role aplikasi; pemetaan role yang sah harus ditetapkan tanpa membuat role jabatan baru.
5. Setiap langkah digital yang benar-benar dilakukan di PENDIS dapat direkam sebagai aktivitas. Aktivitas manual/eksternal tidak boleh dibuat sebagai event palsu.
6. Dokumen sumber, output antara, draft final, dan dokumen hasil akhir dipetakan ke checkpoint unggah/unduh yang sesuai. Paraf digital dan tanda tangan elektronik tidak diperlukan; pengesahan pejabat cukup dilakukan melalui aksi approval di aplikasi pada langkah SOP yang relevan.
7. Ketentuan pengembalian yang berlaku untuk keenam SOP: setiap pengembalian dikirim kepada pemohon disertai catatan perbaikan. Setelah pemohon memperbaiki dan mengajukan ulang, proses SOP direset ke langkah 1. Tidak ada pengembalian ke langkah sebelumnya atau melanjutkan dari langkah yang terakhir diproses. Riwayat putaran sebelumnya tetap disimpan.
8. Durasi pada SOP adalah mutu baku yang dicantumkan dokumen; jangan otomatis mengubahnya menjadi SLA sistem atau notifikasi tenggat sebelum ada keputusan bisnis.

## 6. Keputusan teknis implementasi minimum

1. `menu_group` tetap menjadi sumber role/hak akses aplikasi. Tidak dibuat role atau akun jabatan baru untuk Ketua Tim, Kasubtim, Sekretaris, Direktur, atau Pelaksana.
2. Kewenangan menjalankan langkah SOP ditetapkan per tahap menggunakan satu role aplikasi existing dari `menu_group`, bukan satu akun pengguna. Setiap user aktif dengan role tersebut dapat menjalankan aksi selama memenuhi pembatasan divisi. Perubahan jumlah akun tidak mengubah role yang disyaratkan.
3. Tidak menambah tabel role khusus untuk Ketua Tim, Kasubtim, Sekretaris, Direktur, atau Pelaksana. Tidak menambah editor workflow, tabel konfigurasi langkah dinamis, maupun mesin aturan.
4. Implementasi aplikasi dibatasi pada enam alur statis. Data langkah dan perpindahan langkah ditulis eksplisit di kode; status aktif dan role yang berwenang saat ini disimpan secara sederhana pada pengajuan. Riwayat memakai fasilitas `history` existing.
5. Sebelum menambah kolom SQL, periksa kembali struktur tabel `submissions` dan `history` pada export database. Perubahan database tetap satu skrip SQL langsung; tidak menggunakan Laravel migration.
6. Persetujuan/pengesahan pejabat dilakukan melalui aksi approval di aplikasi pada langkah SOP yang relevan. Tidak diperlukan paraf digital maupun tanda tangan elektronik. Dokumen hasil/keluaran tetap disimpan pada checkpoint digital yang relevan.
7. Langkah manual atau eksternal (termasuk pengolahan pada platform SKM) tidak ditampilkan sebagai aktivitas PENDIS yang seolah-olah dilakukan di aplikasi. Petugas hanya mencatat checkpoint digital ketika mengunggah atau menyerahkan hasil yang memang tersedia.

Desain ini dipilih untuk menjaga biaya dan pemeliharaan tetap rendah. Tidak ada pengembangan yang tidak diperlukan untuk menjalankan enam SOP.

## 7. Keputusan yang perlu dikonfirmasi sebelum implementasi cabang

- Tidak ada lagi ambiguitas target pengembalian: seluruh pengembalian diarahkan kepada pemohon dan pengajuan ulang memulai proses dari langkah 1.
- Keputusan paraf/pengesahan telah ditetapkan: tidak diperlukan paraf digital atau tanda tangan elektronik; pengesahan cukup melalui approval di aplikasi.
- Kewenangan aksi menggunakan role aplikasi existing dari `menu_group`, bukan ID akun tertentu. Implementasi tidak membuat role jabatan baru. Pemetaan role existing ke lane SOP tetap harus disetujui dan tidak boleh ditebak.

## 8. Sumber

Enam PDF sumber berada di `SOP OKH.zip`:
- `SOP Kepegawaian 2026 PDF/07. SOP Mutasi Jabatan Fungsional Pustakawan.pdf`
- `SOP Kepegawaian 2026 PDF/10. SOP Mutasi Jabatan Fungsional Penerjemah.pdf`
- `SOP Hukum 2026 PDF/01. SOP Telaah Surat Keputusan Direktur Jenderal Pendidikan Islam.pdf`
- `SOP Kerjasama 2026 PDF/01. SOP Telaah Nota Kesepahaman MoU dan Perjanjian Kerja Sama dari Direktorat Bidang Pendidikan Islam.pdf`
- `SOP Ortala 2026 PDF/09. SOP Pengusulan Perubahan Ortaker PTKIN.pdf`
- `SOP Ortala 2026 PDF/17. SOP Pelaksanaan Survei Kepuasan Masyarakat (SKM).pdf`

Pemetaan ini merupakan pembacaan dokumen sumber. Belum ada pengujian aplikasi yang dijalankan.


## 9. Penerapan sebagai ticketing sederhana

Keputusan terbaru menggantikan uraian implementasi role/lane per langkah pada bagian sebelumnya:

- Satu pengajuan adalah satu tiket yang dimiliki satu divisi tujuan.
- Hanya user aktif pada divisi tujuan yang boleh menangani tiket.
- Eskalasi bergerak lurus mengikuti urutan aktivitas SOP; langkah SOP menjadi urutan tiket, bukan konfigurasi role/jabatan per langkah.
- Approval dilakukan melalui aksi aplikasi pada titik yang ditetapkan SOP.
- Pengembalian selalu kepada pemohon; setelah diajukan ulang, tiket kembali ke langkah pertama dan riwayat sebelumnya tetap tersimpan.
- Tidak menggunakan `sop_required_role_id` atau service otorisasi role per langkah.
- Detail kegiatan, output, dan perbedaan enam SOP pada Bagian 3 tetap menjadi acuan urutan eskalasi. Pemetaan jenis layanan/dokumen yang belum terbukti tetap tidak boleh ditebak.
