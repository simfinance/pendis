-- ==========================================================
-- SIP-OKH: Penambahan judul untuk identifikasi konfigurasi alur
-- Jalankan satu kali pada database yang sudah memiliki
-- tabel workflow_configs.
-- ==========================================================

ALTER TABLE workflow_configs
    ADD COLUMN judul_alur VARCHAR(255) NULL AFTER id;

UPDATE workflow_configs AS wc
INNER JOIN master_divisi AS md
    ON md.id = wc.division_id
INNER JOIN master_layanan AS ml
    ON ml.id = wc.master_layanan_id
SET wc.judul_alur = CONCAT(ml.nama_layanan, ' - ', md.nama_divisi)
WHERE wc.judul_alur IS NULL
   OR TRIM(wc.judul_alur) = '';

ALTER TABLE workflow_configs
    MODIFY COLUMN judul_alur VARCHAR(255) NOT NULL;
