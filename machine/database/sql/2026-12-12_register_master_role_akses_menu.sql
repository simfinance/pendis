-- Registrasi menu Master Role Akses pada navigasi dinamis PENDIS.
-- Tidak mengubah struktur tabel atau data role yang sudah ada.
-- Halaman hanya dapat dikelola oleh Superadmin (menu_group.id = 1).

START TRANSACTION;

SET @role_menu_order = (
    SELECT COALESCE(MAX(no_urut), 0) + 1
    FROM menu_master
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
    @role_menu_order,
    NULL,
    'System',
    'Master Role Akses',
    'header',
    'fas fa-user-shield',
    'master-role-akses',
    'nav-item',
    'MasterRoleAksesController@viewMaster',
    'master/role-akses',
    NOW()
WHERE NOT EXISTS (
    SELECT 1
    FROM menu_master
    WHERE route_name = 'master-role-akses'
);

SET @role_menu_id = (
    SELECT id
    FROM menu_master
    WHERE route_name = 'master-role-akses'
    LIMIT 1
);

UPDATE menu_master
SET
    id_header = NULL,
    modul = 'System',
    nama_menu = 'Master Role Akses',
    type_menu = 'header',
    icon = 'fas fa-user-shield',
    class = 'nav-item',
    controller = 'MasterRoleAksesController@viewMaster',
    url = 'master/role-akses'
WHERE id = @role_menu_id;

-- Menu konfigurasi role hanya ditampilkan kepada Superadmin.
DELETE FROM menu_group_akses
WHERE menu_id = CAST(@role_menu_id AS CHAR)
  AND COALESCE(group_id, '') <> '1'
  AND @role_menu_id IS NOT NULL;

INSERT INTO menu_group_akses (
    group_id,
    menu_id,
    created_at,
    updated_at
)
SELECT
    '1',
    CAST(@role_menu_id AS CHAR),
    NOW(),
    NOW()
WHERE @role_menu_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM menu_group_akses
      WHERE group_id = '1'
        AND menu_id = CAST(@role_menu_id AS CHAR)
  );

COMMIT;
