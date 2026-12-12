-- PENDIS: pengaturan hak akses menu User dan sinkronisasi role pengguna.
-- Jalankan satu kali setelah backup database.
--
-- Struktur relasi:
-- users.role_id -> menu_group.id
-- menu_akses.userid -> users.user
-- menu_akses.menu_group_id -> menu_group.id
-- menu_group_akses.group_id -> menu_group.id
-- menu_group_akses.menu_id -> menu_master.id
--
-- menu_akses adalah relasi pengguna ke role.
-- menu_group_akses adalah relasi role ke menu; jangan dihapus per pengguna,
-- karena penghapusannya dapat mengubah hak menu seluruh anggota role tersebut.

START TRANSACTION;

-- Sinkronkan role akun yang sudah ada ke tabel menu_akses.
UPDATE menu_akses AS ma
INNER JOIN users AS u
    ON u.user = ma.userid
SET
    ma.menu_group_id = u.role_id,
    ma.updated_at = NOW();

-- Tambahkan relasi menu_akses bagi akun yang belum memilikinya.
INSERT INTO menu_akses (
    userid,
    menu_group_id,
    allowed_ip,
    created_at,
    updated_at
)
SELECT
    u.user,
    u.role_id,
    JSON_ARRAY('*'),
    NOW(),
    NOW()
FROM users AS u
LEFT JOIN menu_akses AS ma
    ON ma.userid = u.user
WHERE ma.id IS NULL;

-- Cari menu User berdasarkan route, bukan mengunci ID menu di script.
SET @users_menu_id = (
    SELECT id
    FROM menu_master
    WHERE route_name = 'system.users'
    LIMIT 1
);

-- Hapus hak akses menu User dari role selain Superadmin.
DELETE FROM menu_group_akses
WHERE menu_id = CAST(@users_menu_id AS CHAR)
  AND COALESCE(group_id, '') <> '1'
  AND @users_menu_id IS NOT NULL;

-- Pastikan menu User dapat diakses oleh role Superadmin.
INSERT INTO menu_group_akses (
    group_id,
    menu_id,
    created_at,
    updated_at
)
SELECT
    '1',
    CAST(@users_menu_id AS CHAR),
    NOW(),
    NOW()
WHERE @users_menu_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM menu_group_akses
      WHERE group_id = '1'
        AND menu_id = CAST(@users_menu_id AS CHAR)
  );

COMMIT;
