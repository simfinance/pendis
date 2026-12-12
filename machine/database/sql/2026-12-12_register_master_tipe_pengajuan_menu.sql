-- Registrasi menu Master Tipe Pengajuan pada navigasi dinamis PENDIS.
-- Menu hanya dapat dikelola oleh Superadmin (menu_group.id = 1).
-- Tidak mengubah struktur tabel atau data master_jenis_pengajuan.

START TRANSACTION;

SET @submission_type_menu_order = (
    SELECT COALESCE(MAX(no_urut), 0) + 1
    FROM menu_master
    WHERE id_header = '8'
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
    url,
    created_at
)
SELECT
    @submission_type_menu_order,
    '8',
    'Tipe Pengajuan',
    'Tipe Pengajuan',
    'child',
    'fas fa-file-signature',
    'master-tipe-pengajuan',
    'nav-item',
    'MasterTipePengajuanController@viewMaster',
    'master/tipe-pengajuan',
    NOW()
WHERE NOT EXISTS (
    SELECT 1
    FROM menu_master
    WHERE route_name = 'master-tipe-pengajuan'
);

SET @submission_type_menu_id = (
    SELECT id
    FROM menu_master
    WHERE route_name = 'master-tipe-pengajuan'
    LIMIT 1
);

UPDATE menu_master
SET
    no_urut = @submission_type_menu_order,
    id_header = '8',
    modul = 'Tipe Pengajuan',
    nama_menu = 'Tipe Pengajuan',
    type_menu = 'child',
    icon = 'fas fa-file-signature',
    class = 'nav-item',
    controller = 'MasterTipePengajuanController@viewMaster',
    url = 'master/tipe-pengajuan'
WHERE id = @submission_type_menu_id;

DELETE FROM menu_group_akses
WHERE menu_id = CAST(@submission_type_menu_id AS CHAR)
  AND COALESCE(group_id, '') <> '1'
  AND @submission_type_menu_id IS NOT NULL;

INSERT INTO menu_group_akses (
    group_id,
    menu_id,
    created_at,
    updated_at
)
SELECT
    '1',
    CAST(@submission_type_menu_id AS CHAR),
    NOW(),
    NOW()
WHERE @submission_type_menu_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM menu_group_akses
      WHERE group_id = '1'
        AND menu_id = CAST(@submission_type_menu_id AS CHAR)
  );

COMMIT;