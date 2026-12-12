-- PENDIS: penambahan divisi pemroses
-- Target: MariaDB 10.11.x
-- Jalankan satu kali pada database PENDIS setelah backup.
-- Tidak mengubah unit_pemohon dan tidak mengisi unit tujuan data lama secara otomatis.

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

ALTER TABLE submissions
    ADD COLUMN IF NOT EXISTS id_divisi_tujuan INT(11) NULL DEFAULT NULL AFTER unit_pemohon;

ALTER TABLE users
    ADD INDEX IF NOT EXISTS users_id_divisi_index (id_divisi);

ALTER TABLE submissions
    ADD INDEX IF NOT EXISTS submissions_id_divisi_tujuan_index (id_divisi_tujuan);
