-- PENDIS: gunakan master_divisi sebagai satu-satunya sumber data divisi.
-- MariaDB 10.11.x.
--
-- Data aplikasi masih dummy/belum digunakan, sehingga data unit lama
-- tidak perlu dimigrasikan ke master_divisi.
--
-- Jalankan setelah 2026-12-12_user_role_access_from_main.sql.
-- Kolom unit_pemohon akan dihapus pada migrasi workflow_steps_runtime.

ALTER TABLE submissions
    ADD COLUMN IF NOT EXISTS divisi_pemohon_id INT(11) NULL DEFAULT NULL
    AFTER unit_pemohon;

ALTER TABLE submissions
    ADD INDEX IF NOT EXISTS submissions_divisi_pemohon_id_index (divisi_pemohon_id);

-- Hapus menu Master Unit Kerja dari navigasi dinamis.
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

-- Hapus master lama karena seluruh fitur sudah menggunakan master_divisi.
DROP TABLE IF EXISTS master_unit_kerja;
