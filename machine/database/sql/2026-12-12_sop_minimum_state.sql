-- PENDIS: state minimum untuk tiket dengan eskalasi SOP
-- Sumber struktur: schema_reference_2026-12-09.sql (export 09 Desember 2026)
-- Jalankan langsung pada MariaDB setelah backup dan review schema database aktif.
-- Tidak menggunakan Laravel migration.
-- Tidak mengisi data submission lama dan tidak memetakan SOP secara otomatis.
-- Kolom nullable agar pengajuan non-SOP/legacy tetap kompatibel.
-- Otorisasi penanganan tiket mengikuti divisi tujuan, bukan role per langkah.

ALTER TABLE submissions
    ADD COLUMN IF NOT EXISTS sop_code VARCHAR(40) NULL AFTER id_divisi_tujuan,
    ADD COLUMN IF NOT EXISTS sop_step SMALLINT UNSIGNED NULL AFTER sop_code,
    ADD INDEX IF NOT EXISTS idx_submissions_sop_step (
        sop_code,
        sop_step
    );
