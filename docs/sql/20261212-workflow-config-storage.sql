-- ==========================================================
-- SIP-OKH: Tabel penyimpanan konfigurasi alur pengajuan
-- Jalankan pada database aplikasi PENDIS sebelum deploy kode.
-- ==========================================================

CREATE TABLE IF NOT EXISTS workflow_configs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    division_id INT NOT NULL,
    master_layanan_id INT NOT NULL,
    created_by INT NULL,
    updated_by INT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_workflow_config_division_service (division_id, master_layanan_id),
    KEY idx_workflow_config_service (master_layanan_id),
    KEY idx_workflow_config_division (division_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS workflow_config_steps (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    workflow_config_id BIGINT UNSIGNED NOT NULL,
    nama_tahapan VARCHAR(255) NOT NULL,
    urutan INT NOT NULL,
    menu_group_id INT NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_workflow_steps_config_order (workflow_config_id, urutan),
    KEY idx_workflow_steps_menu_group (menu_group_id),
    CONSTRAINT fk_workflow_steps_config
        FOREIGN KEY (workflow_config_id)
        REFERENCES workflow_configs (id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Menu konfigurasi dan daftar data berada di bawah header SYSTEM.
SET @system_header_id := (
    SELECT id
    FROM menu_master
    WHERE type_menu = 'header'
      AND UPPER(nama_menu) = 'SYSTEM'
    ORDER BY no_urut
    LIMIT 1
);

SET @next_menu_order := (
    SELECT COALESCE(MAX(no_urut), 0) + 1
    FROM menu_master
    WHERE type_menu = 'child'
      AND id_header = @system_header_id
);

INSERT INTO menu_master (
    no_urut,
    id_header,
    modul,
    nama_menu,
    type_menu,
    icon,
    route_name,
    class,
    controller,
    url
)
SELECT
    @next_menu_order,
    @system_header_id,
    'System',
    'Konfigurasi Alur Pengajuan',
    'child',
    'fas fa-project-diagram',
    'system.workflow-config',
    'nav-item',
    'SystemController@viewWorkflowConfig',
    '/system/workflow-config'
WHERE @system_header_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM menu_master
      WHERE route_name = 'system.workflow-config'
  );

SET @next_menu_order := (
    SELECT COALESCE(MAX(no_urut), 0) + 1
    FROM menu_master
    WHERE type_menu = 'child'
      AND id_header = @system_header_id
);

INSERT INTO menu_master (
    no_urut,
    id_header,
    modul,
    nama_menu,
    type_menu,
    icon,
    route_name,
    class,
    controller,
    url
)
SELECT
    @next_menu_order,
    @system_header_id,
    'System',
    'Data Alur Pengajuan',
    'child',
    'fas fa-list',
    'system.workflow-config.data',
    'nav-item',
    'SystemController@viewWorkflowConfigs',
    '/system/workflow-config/data'
WHERE @system_header_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM menu_master
      WHERE route_name = 'system.workflow-config.data'
  );

-- Menu hanya ditampilkan kepada kelompok Superadmin (menu_group.id = 1).
INSERT INTO menu_group_akses (group_id, menu_id)
SELECT '1', mm.id
FROM menu_master mm
WHERE mm.route_name IN (
    'system.workflow-config',
    'system.workflow-config.data'
)
  AND NOT EXISTS (
      SELECT 1
      FROM menu_group_akses mga
      WHERE mga.group_id = '1'
        AND mga.menu_id = mm.id
  );
