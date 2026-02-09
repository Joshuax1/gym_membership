-- Database: gym_membership

CREATE DATABASE IF NOT EXISTS gym_membership;
USE gym_membership;

-- Table: users (Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin (Password: admin123)
-- Note: In production, use password_hash(). For this setup script, we'll insert a raw hash or handle it in PHP.
-- Here we'll insert a placeholder and update it via PHP or assumes MD5 for simplicity in this specific academic context? 
-- Better: Use standard PHP password_hash for security.
-- Hash for 'admin123' using PASSWORD_DEFAULT (bcrypt) - generated for convenience
INSERT INTO users (username, password, nama_lengkap) VALUES 
('admin', '$2y$10$K3dqwyd7bSL27jnbuqkCdeJJETjRIwgFKeJKHsDmJH6rN5AsRH2.2', 'Administrator');

-- Table: packages (Paket Membership)
CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_paket VARCHAR(100) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    durasi_hari INT NOT NULL, -- e.g., 30 for 1 month
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO packages (nama_paket, harga, durasi_hari, deskripsi) VALUES
('Basic', 150000, 30, 'Akses gym harian selama 1 bulan'),
('Gold', 400000, 90, 'Akses gym + kelas selama 3 bulan'),
('Platinum', 1200000, 365, 'Akses 1 tahun + Personal Trainer sesi perdana');

-- Table: members (Anggota)
CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255) NOT NULL,
    kode_member VARCHAR(20) UNIQUE NOT NULL, -- e.g., GM001
    nama VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_telp VARCHAR(15),
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    tgl_daftar DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: payments (Pembayaran)
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(20) UNIQUE NOT NULL,
    member_id INT NOT NULL,
    package_id INT NOT NULL,
    tgl_bayar DATE NOT NULL,
    jumlah_bayar DECIMAL(10, 2) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id)
);
