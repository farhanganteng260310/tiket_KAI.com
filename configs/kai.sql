USE kai;

-- =========================
-- TABEL USERS
-- =========================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id_penumpang INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user'
);

-- =========================
-- TABEL STASIUN
-- =========================
DROP TABLE IF EXISTS stasiun;
CREATE TABLE stasiun (
    id_stasiun INT AUTO_INCREMENT PRIMARY KEY,
    nama_stasiun VARCHAR(100) NOT NULL,
    kota VARCHAR(100) NOT NULL
);

-- =========================
-- TABEL KERETA
-- =========================
DROP TABLE IF EXISTS kereta;
CREATE TABLE kereta (
    id_kereta INT AUTO_INCREMENT PRIMARY KEY,
    nama_kereta VARCHAR(100) NOT NULL,
    kelas ENUM('Ekonomi','Bisnis','Eksekutif') NOT NULL,
    harga_tiket INT NOT NULL,
    id_stasiun_asal INT NOT NULL,
    id_stasiun_tujuan INT NOT NULL,

    CONSTRAINT fk_asal FOREIGN KEY (id_stasiun_asal)
        REFERENCES stasiun(id_stasiun)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CONSTRAINT fk_tujuan FOREIGN KEY (id_stasiun_tujuan)
        REFERENCES stasiun(id_stasiun)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- =========================
-- TABEL PEMESANAN
-- =========================
DROP TABLE IF EXISTS pemesanan;
CREATE TABLE pemesanan (
    id_pemesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_penumpang INT NOT NULL,
    id_kereta INT NOT NULL,
    tanggal DATE NOT NULL,
    harga INT NOT NULL,

    CONSTRAINT fk_penumpang FOREIGN KEY (id_penumpang)
        REFERENCES users(id_penumpang)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CONSTRAINT fk_kereta FOREIGN KEY (id_kereta)
        REFERENCES kereta(id_kereta)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- =========================
-- DATA CONTOH
-- =========================
INSERT INTO stasiun (nama_stasiun, kota) VALUES
('Gambir', 'Jakarta'),
('Tugu', 'Yogyakarta'),
('Surabaya Gubeng', 'Surabaya');

INSERT INTO kereta (nama_kereta, kelas, harga_tiket, id_stasiun_asal, id_stasiun_tujuan) VALUES
('Argo Bromo', 'Eksekutif', 350000, 1, 3),
('Taksaka', 'Bisnis', 275000, 1, 2);

INSERT INTO users (nama, no_hp, role) VALUES
('Admin KAI', '081234567890', 'admin'),
('Budi Santoso', '082345678901', 'user');

INSERT INTO pemesanan (id_penumpang, id_kereta, tanggal, harga) VALUES
(2, 1, '2025-11-30', 350000);
