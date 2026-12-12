-- Tambahkan menu Master Divisi pada navigasi dinamis PENDIS.
-- Tidak mengubah struktur tabel atau isi master_divisi.
-- Menu ini dibatasi untuk role Superadmin (menu_group.id = 1).

START TRANSACTION;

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
    9,
    NULL,
    'Divisi',
    'Master Divisi',
    'header',
    'fas fa-sitemap',
    'master-divisi',
    'nav-item',
    'MasterDivisiController@viewMaster',
    'master/divisi',
    NOW()
WHERE NOT EXISTS (
    SELECT 1
    FROM menu_master
    WHERE route_name = 'master-divisi'
       OR url = 'master/divisi'
);

SET @master_divisi_menu_id = (
    SELECT id
    FROM menu_master
    WHERE route_name = 'master-divisi'
    LIMIT 1
);

UPDATE menu_master
SET
    no_urut = 9,
    id_header = NULL,
    modul = 'Divisi',
    nama_menu = 'Master Divisi',
    type_menu = 'header',
    icon = 'fas fa-sitemap',
    class = 'nav-item',
    controller = 'MasterDivisiController@viewMaster',
    url = 'master/divisi'
WHERE id = @master_divisi_menu_id;

DELETE FROM menu_group_akses
WHERE menu_id = CAST(@master_divisi_menu_id AS CHAR)
  AND COALESCE(group_id, '') <> '1';

INSERT INTO menu_group_akses (
    group_id,
    menu_id,
    created_at,
    updated_at
)
SELECT
    '1',
    CAST(@master_divisi_menu_id AS CHAR),
    NOW(),
    NOW()
WHERE @master_divisi_menu_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM menu_group_akses
      WHERE group_id = '1'
        AND menu_id = CAST(@master_divisi_menu_id AS CHAR)
  );

COMMIT;
