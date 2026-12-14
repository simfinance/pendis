-- ============================================================================
-- SIP-OKH: Pengaturan upload dokumen per tahapan workflow
-- Jalankan SATU KALI pada database yang sudah memiliki:
--   * workflow_config_steps
--   * submissions
--   * users
--
-- Nilai:
--   allow_document_upload = 1: upload tersedia pada tahapan.
--   allow_document_upload = 0: upload tidak tersedia.
--   require_document_upload = 1: file wajib diunggah sebelum keputusan diproses.
--   require_document_upload = 0: file bersifat opsional.
--
-- Data tahapan lama otomatis menggunakan nilai default 0 (tidak tersedia).
-- ============================================================================

ALTER TABLE `workflow_config_steps`
    ADD COLUMN `allow_document_upload` TINYINT(1) NOT NULL DEFAULT 0
        AFTER `menu_group_id`,
    ADD COLUMN `require_document_upload` TINYINT(1) NOT NULL DEFAULT 0
        AFTER `allow_document_upload`;

CREATE TABLE IF NOT EXISTS `workflow_step_documents`
(
    `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `submission_id` BIGINT(20) UNSIGNED NOT NULL,
    `workflow_config_step_id` BIGINT(20) UNSIGNED NOT NULL,
    `uploaded_by` INT(11) NOT NULL,
    `original_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(500) NOT NULL,
    `mime_type` VARCHAR(100) DEFAULT NULL,
    `file_size` BIGINT(20) UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_workflow_step_documents_submission` (`submission_id`),
    KEY `idx_workflow_step_documents_step` (`workflow_config_step_id`),
    KEY `idx_workflow_step_documents_uploader` (`uploaded_by`),
    CONSTRAINT `fk_workflow_step_documents_submission`
        FOREIGN KEY (`submission_id`)
        REFERENCES `submissions` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `fk_workflow_step_documents_step`
        FOREIGN KEY (`workflow_config_step_id`)
        REFERENCES `workflow_config_steps` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- Pemeriksaan struktur setelah import.
SHOW COLUMNS FROM `workflow_config_steps`
    LIKE '%document_upload%';

SHOW TABLES LIKE 'workflow_step_documents';
