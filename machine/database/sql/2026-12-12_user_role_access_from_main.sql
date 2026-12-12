-- PENDIS: pengaturan role, divisi, dan akses menu Users.
-- Branch target: dibuat langsung dari main.
-- Jalankan satu kali setelah backup database.
-- Target database: MariaDB 10.11.x.
--
-- Struktur yang digunakan:
-- users.role_id -> menu_group.id (sudah tersedia pada main)
-- users.id_divisi -> master_divisi.id (ditambahkan oleh script ini)
-- menu_akses.userid -> users.user
-- menu_akses.menu_group_id -> menu_group.id
-- menu_group_akses.group_id -> menu_group.id
-- menu_group_akses.menu_id -> menu_master.id
--
-- menu_akses adalah relasi akun ke role.
-- menu_group_akses adalah hak menu milik role, bukan relasi per akun.

CREATE TABLE IF NOT EXISTS master_divisi (
    id INT(11) NOT NULL,
    nama_divisi VARCHAR(100) NOT NULL,
    created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY master_divisi_nama_unique (nama_divisi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO master_divisi (id, nama_divisi)
VALUES
    (1, 'Kepegawaian'),
    (2, 'Hukum'),
    (3, 'Kerja Sama'),
    (4, 'Ortala')
ON DUPLICATE KEY UPDATE
    nama_divisi = VALUES(nama_divisi);

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS id_divisi INT(11) NULL DEFAULT NULL AFTER role_id;

ALTER TABLE users
    ADD INDEX IF NOT EXISTS users_id_divisi_index (id_divisi);

START TRANSACTION;

-- Sinkronkan role akun yang sudah memiliki relasi menu_akses.
UPDATE menu_akses AS ma
INNER JOIN users AS u
    ON u.user = ma.userid
SET
    ma.menu_group_id = u.role_id,
    ma.updated_at = NOW();

-- Buat relasi menu_akses bagi akun yang belum memilikinya.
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

-- Cari menu Users berdasarkan route_name agar tidak mengunci ID menu.
SET @users_menu_id = (
    SELECT id
    FROM menu_master
    WHERE route_name = 'system.users'
    LIMIT 1
);

-- Menu Users hanya boleh diberikan kepada role Superadmin (ID 1).
DELETE FROM menu_group_akses
WHERE menu_id = CAST(@users_menu_id AS CHAR)
  AND COALESCE(group_id, '') <> '1'
  AND @users_menu_id IS NOT NULL;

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
