-- SIP-OKH: migrasi dari status statis ke workflow_config_steps.
-- Target: MariaDB 10.11.x.
-- Backup database sebelum menjalankan migrasi.
-- Jalankan setelah urutan berikut:
-- 1. machine/database/sql/2026-12-12_user_role_access_from_main.sql
-- 2. machine/database/sql/2026-12-12_replace_master_unit_kerja_with_master_divisi.sql
-- 3. docs/sql/20261212-workflow-config-storage.sql
-- 4. docs/sql/20261212-workflow-title-upgrade.sql
-- 5. file ini.
-- Data lama yang tidak memiliki konfigurasi dipindahkan ke state completed.

ALTER TABLE submissions
    ADD COLUMN IF NOT EXISTS nama_pemohon VARCHAR(255) NULL AFTER judul,
    ADD COLUMN IF NOT EXISTS email_pemohon VARCHAR(255) NULL AFTER nama_pemohon,
    ADD COLUMN IF NOT EXISTS workflow_config_id BIGINT UNSIGNED NULL AFTER divisi_pemohon_id,
    ADD COLUMN IF NOT EXISTS current_workflow_step_id BIGINT UNSIGNED NULL AFTER workflow_config_id,
    ADD COLUMN IF NOT EXISTS submission_state VARCHAR(30) NOT NULL DEFAULT 'in_progress' AFTER current_workflow_step_id;

-- Pindahkan identitas pemohon dari kolom lama sebelum kolom lama dihapus.
UPDATE submissions
SET
    nama_pemohon = COALESCE(nama_pemohon, nama_mitra, ''),
    email_pemohon = COALESCE(email_pemohon, email_mitra, '');

-- Hubungkan pengajuan lama ke konfigurasi yang sesuai dan tahap pertama.
UPDATE submissions AS s
INNER JOIN workflow_configs AS wc
    ON wc.division_id = s.divisi_pemohon_id
   AND wc.master_layanan_id = s.id_master_layanan
INNER JOIN (
    SELECT workflow_config_id, MIN(urutan) AS urutan_pertama
    FROM workflow_config_steps
    GROUP BY workflow_config_id
) AS first_step
    ON first_step.workflow_config_id = wc.id
INNER JOIN workflow_config_steps AS step
    ON step.workflow_config_id = first_step.workflow_config_id
   AND step.urutan = first_step.urutan_pertama
SET
    s.workflow_config_id = wc.id,
    s.current_workflow_step_id = step.id,
    s.submission_state = 'in_progress'
WHERE s.workflow_config_id IS NULL;

-- Pengajuan lama yang tidak mempunyai konfigurasi tidak boleh masuk antrean petugas.
UPDATE submissions
SET submission_state = 'completed'
WHERE workflow_config_id IS NULL;

ALTER TABLE submissions
    MODIFY COLUMN nama_pemohon VARCHAR(255) NOT NULL,
    MODIFY COLUMN email_pemohon VARCHAR(255) NOT NULL;

ALTER TABLE submissions
    ADD INDEX IF NOT EXISTS submissions_workflow_config_id_index (workflow_config_id),
    ADD INDEX IF NOT EXISTS submissions_current_workflow_step_id_index (current_workflow_step_id),
    ADD INDEX IF NOT EXISTS submissions_submission_state_index (submission_state);

-- Hapus kolom lama yang tidak lagi digunakan aplikasi.
ALTER TABLE submissions
    DROP COLUMN IF EXISTS nama_mitra,
    DROP COLUMN IF EXISTS email_mitra,
    DROP COLUMN IF EXISTS unit_pemohon,
    DROP COLUMN IF EXISTS status;

-- Status sekarang berasal dari workflow_config_steps.
DROP TABLE IF EXISTS master_status;

-- Data konfigurasi yang sudah dipakai tidak boleh dihapus selama menjadi referensi pengajuan.
ALTER TABLE submissions
    ADD CONSTRAINT fk_submissions_workflow_config
        FOREIGN KEY (workflow_config_id)
        REFERENCES workflow_configs (id)
        ON DELETE RESTRICT,
    ADD CONSTRAINT fk_submissions_current_workflow_step
        FOREIGN KEY (current_workflow_step_id)
        REFERENCES workflow_config_steps (id)
        ON DELETE RESTRICT;

-- Satu menu antrean generik menggantikan menu tahapan statis.
UPDATE menu_master
SET
    nama_menu = 'Tugas Workflow',
    modul = 'Workflow',
    route_name = 'workflow.steps',
    controller = 'WorkflowController@viewSteps',
    url = 'workflow/steps',
    icon = 'fas fa-tasks'
WHERE route_name = 'workflow.verifikasi-okh';

DELETE mga
FROM menu_group_akses AS mga
INNER JOIN menu_master AS mm
    ON CAST(mga.menu_id AS CHAR) = CAST(mm.id AS CHAR)
WHERE mm.route_name IN (
    'workflow.reviu-substansi',
    'workflow.review-substansi',
    'workflow.legal-drafting',
    'workflow.approval-pimpinan'
);

DELETE FROM menu_master
WHERE route_name IN (
    'workflow.reviu-substansi',
    'workflow.review-substansi',
    'workflow.legal-drafting',
    'workflow.approval-pimpinan'
);

-- Pastikan menu antrean dapat diakses oleh seluruh kelompok petugas.
INSERT INTO menu_group_akses (group_id, menu_id)
SELECT CAST(mg.id AS CHAR), CAST(mm.id AS CHAR)
FROM menu_group AS mg
CROSS JOIN menu_master AS mm
WHERE mm.route_name = 'workflow.steps'
  AND NOT EXISTS (
      SELECT 1
      FROM menu_group_akses AS existing_access
      WHERE existing_access.group_id = CAST(mg.id AS CHAR)
        AND existing_access.menu_id = CAST(mm.id AS CHAR)
  );

-- Tabel penyimpanan tahap statis tidak lagi digunakan.
DROP TABLE IF EXISTS submissions_verifikasi;
DROP TABLE IF EXISTS submission_review;
DROP TABLE IF EXISTS submission_legal;
DROP TABLE IF EXISTS submission_approval;
