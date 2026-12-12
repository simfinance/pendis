-- PENDIS: kolom minimum untuk status enam SOP statis
-- Sumber struktur: schema_reference_2026-12-09.sql (export 09 Desember 2026)
-- Jalankan langsung pada MariaDB setelah backup dan review schema database aktif.
-- Tidak menggunakan Laravel migration.
-- Tidak mengisi data submission lama dan tidak memetakan SOP secara otomatis.
-- Seluruh kolom nullable agar pengajuan non-SOP/legacy tetap kompatibel.

ALTER TABLE submissions
    ADD COLUMN IF NOT EXISTS sop_code VARCHAR(40) NULL AFTER id_divisi_tujuan,
    ADD COLUMN IF NOT EXISTS sop_step SMALLINT UNSIGNED NULL AFTER sop_code,
    ADD COLUMN IF NOT EXISTS sop_assigned_user_id INT(11) NULL AFTER sop_step,
    ADD INDEX IF NOT EXISTS idx_submissions_sop_assignment (
        sop_assigned_user_id,
        sop_code,
        sop_step
    );
