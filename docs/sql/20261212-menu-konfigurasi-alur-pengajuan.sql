-- ==========================================================
-- SIP-OKH: Penambahan menu Konfigurasi Alur Pengajuan
-- Jalankan pada database aplikasi PENDIS.
-- Tidak membuat tabel workflow; hanya mendaftarkan menu UI.
-- ==========================================================

SET @workflow_menu_id := (
    SELECT id
    FROM menu_master
    WHERE route_name = 'system.workflow-config'
    LIMIT 1
);

SET @system_header_id := (
    SELECT id
    FROM menu_master
    WHERE type_menu = 'header'
      AND nama_menu = 'System'
    ORDER BY no_urut
    LIMIT 1
);

SET @next_menu_order := (
    SELECT COALESCE(MAX(no_urut), 0) + 1
    FROM menu_master
    WHERE type_menu = 'child'
      AND id_header = @system_header_id
);

INSERT INTO menu_master
(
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
    'system',
    'Konfigurasi Alur Pengajuan',
    'child',
    'fa-project-diagram',
    'system.workflow-config',
    'nav-item',
    'SystemController@viewWorkflowConfig',
    '/system/workflow-config'
WHERE @workflow_menu_id IS NULL
  AND @system_header_id IS NOT NULL;

-- Berikan akses menu kepada seluruh menu_group.
-- Jika kebijakan akses diinginkan terbatas, hapus baris group selain Superadmin.
INSERT INTO menu_group_akses (group_id, menu_id)
SELECT mg.id, mm.id
FROM menu_group mg
CROSS JOIN menu_master mm
WHERE mm.route_name = 'system.workflow-config'
  AND NOT EXISTS (
      SELECT 1
      FROM menu_group_akses mga
      WHERE mga.group_id = mg.id
        AND mga.menu_id = mm.id
  );

