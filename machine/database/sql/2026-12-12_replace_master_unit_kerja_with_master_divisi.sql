-- PENDIS: migrasi sumber divisi pemohon ke master_divisi.
-- Jalankan setelah backup, dalam maintenance mode, sebelum deploy kode baru.
-- Pastikan master_divisi sudah dibuat dan diisi oleh skrip role/divisi.
-- MariaDB 10.11.x.
--
-- Data lama dipertahankan sebagai teks historis pada submissions.unit_pemohon.
-- Pengajuan baru menggunakan submissions.divisi_pemohon_id.

ALTER TABLE submissions
    ADD COLUMN IF NOT EXISTS divisi_pemohon_id INT(11) NULL DEFAULT NULL
    AFTER unit_pemohon;

-- Ubah ID unit lama menjadi nama unit sebelum tabel master dihapus.
-- Tidak memetakan unit lama ke salah satu divisi karena keduanya berbeda konsep.
UPDATE submissions AS s
INNER JOIN master_unit_kerja AS m
    ON s.unit_pemohon = CAST(m.id AS CHAR)
SET s.unit_pemohon = m.nama_unit_kerja
WHERE s.unit_pemohon REGEXP '^[0-9]+$';

ALTER TABLE submissions
    MODIFY COLUMN unit_pemohon VARCHAR(255) NULL DEFAULT NULL;

ALTER TABLE submissions
    ADD INDEX IF NOT EXISTS submissions_divisi_pemohon_id_index (divisi_pemohon_id);

-- Hapus menu master Unit Kerja dari navigasi dinamis.
DELETE FROM menu_group_akses
WHERE menu_id IN (
    SELECT id
    FROM menu_master
    WHERE route_name = 'master-unit'
       OR url = 'master/unit-kerja'
);

DELETE FROM menu_master
WHERE route_name = 'master-unit'
   OR url = 'master/unit-kerja';

-- Tabel lama tidak lagi digunakan oleh fitur aplikasi.
DROP TABLE IF EXISTS master_unit_kerja;
