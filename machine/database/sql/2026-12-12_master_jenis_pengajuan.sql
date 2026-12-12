-- PENDIS: penambahan sembilan jenis pengajuan
-- Jalankan langsung pada database MariaDB setelah backup.
-- Tidak menggunakan Laravel migration.
-- Jenis pengajuan ini hanya master pilihan; tidak menetapkan workflow/SOP otomatis.
-- Skrip aman dijalankan ulang: nama yang sudah ada tidak ditambahkan kembali.

INSERT INTO master_jenis_pengajuan
    (nama_pengajuan, catatan, is_deleted, created_at, updated_at)
SELECT
    'Kenaikan Jenjang Jabatan',
    NULL,
    0,
    NOW(),
    NULL
WHERE NOT EXISTS (
    SELECT 1
    FROM master_jenis_pengajuan
    WHERE nama_pengajuan = 'Kenaikan Jenjang Jabatan'
);

INSERT INTO master_jenis_pengajuan
    (nama_pengajuan, catatan, is_deleted, created_at, updated_at)
SELECT
    'Perpindahan Jabatan',
    NULL,
    0,
    NOW(),
    NULL
WHERE NOT EXISTS (
    SELECT 1
    FROM master_jenis_pengajuan
    WHERE nama_pengajuan = 'Perpindahan Jabatan'
);

INSERT INTO master_jenis_pengajuan
    (nama_pengajuan, catatan, is_deleted, created_at, updated_at)
SELECT
    'Pengaktifan Kembali Dalam Jabatan',
    NULL,
    0,
    NOW(),
    NULL
WHERE NOT EXISTS (
    SELECT 1
    FROM master_jenis_pengajuan
    WHERE nama_pengajuan = 'Pengaktifan Kembali Dalam Jabatan'
);

INSERT INTO master_jenis_pengajuan
    (nama_pengajuan, catatan, is_deleted, created_at, updated_at)
SELECT
    'Pengangkatan Pertama Dalam Jabatan',
    NULL,
    0,
    NOW(),
    NULL
WHERE NOT EXISTS (
    SELECT 1
    FROM master_jenis_pengajuan
    WHERE nama_pengajuan = 'Pengangkatan Pertama Dalam Jabatan'
);

INSERT INTO master_jenis_pengajuan
    (nama_pengajuan, catatan, is_deleted, created_at, updated_at)
SELECT
    'Mutasi dari dalam keluar Lingkungan Kemenag',
    NULL,
    0,
    NOW(),
    NULL
WHERE NOT EXISTS (
    SELECT 1
    FROM master_jenis_pengajuan
    WHERE nama_pengajuan = 'Mutasi dari dalam keluar Lingkungan Kemenag'
);

INSERT INTO master_jenis_pengajuan
    (nama_pengajuan, catatan, is_deleted, created_at, updated_at)
SELECT
    'Mutasi dari luar ke dalam Lingkungan Kemenag',
    NULL,
    0,
    NOW(),
    NULL
WHERE NOT EXISTS (
    SELECT 1
    FROM master_jenis_pengajuan
    WHERE nama_pengajuan = 'Mutasi dari luar ke dalam Lingkungan Kemenag'
);

INSERT INTO master_jenis_pengajuan
    (nama_pengajuan, catatan, is_deleted, created_at, updated_at)
SELECT
    'Mutasi di dalam Lingkungan Kemenag',
    NULL,
    0,
    NOW(),
    NULL
WHERE NOT EXISTS (
    SELECT 1
    FROM master_jenis_pengajuan
    WHERE nama_pengajuan = 'Mutasi di dalam Lingkungan Kemenag'
);

INSERT INTO master_jenis_pengajuan
    (nama_pengajuan, catatan, is_deleted, created_at, updated_at)
SELECT
    'Rekomendasi Ketersediaan Formasi',
    NULL,
    0,
    NOW(),
    NULL
WHERE NOT EXISTS (
    SELECT 1
    FROM master_jenis_pengajuan
    WHERE nama_pengajuan = 'Rekomendasi Ketersediaan Formasi'
);

INSERT INTO master_jenis_pengajuan
    (nama_pengajuan, catatan, is_deleted, created_at, updated_at)
SELECT
    'Usulan Kebutuhan Formasi',
    NULL,
    0,
    NOW(),
    NULL
WHERE NOT EXISTS (
    SELECT 1
    FROM master_jenis_pengajuan
    WHERE nama_pengajuan = 'Usulan Kebutuhan Formasi'
);
