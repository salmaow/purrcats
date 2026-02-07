-- =============================================
-- PURRCATS E-COMMERCE DATABASE
-- Website Adopsi Kucing dengan Mahar
-- =============================================

CREATE DATABASE IF NOT EXISTS purrcats_db;
USE purrcats_db;

-- =============================================
-- TABEL ADMIN
-- =============================================
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- TABEL USERS (CALON ADOPTER)
-- =============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- =============================================
-- TABEL CATS (KUCING RESCUE)
-- =============================================
CREATE TABLE cats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    umur VARCHAR(50) NOT NULL,
    jenis_kelamin ENUM('Jantan', 'Betina') NOT NULL,
    foto VARCHAR(255) NOT NULL,
    kondisi TEXT NOT NULL,
    mahar INT NOT NULL,
    status ENUM('available', 'reserved', 'adopted') DEFAULT 'available',
    tanggal_rescue DATE NOT NULL,
    tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_nama (nama)
);

-- =============================================
-- TABEL ADOPTIONS (TRANSAKSI ADOPSI)
-- =============================================
CREATE TABLE adoptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    cat_id INT NOT NULL,
    nama_adopter VARCHAR(100) NOT NULL,
    email_adopter VARCHAR(100) NOT NULL,
    no_telepon_adopter VARCHAR(20) NOT NULL,
    alamat_lengkap TEXT NOT NULL,
    jumlah_peliharaan_saat_adopsi INT NOT NULL,
    pengalaman_saat_adopsi TEXT NOT NULL,
    mahar_dibayar INT NOT NULL,
    tanggal_adopsi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status_pembayaran ENUM('pending', 'paid', 'cancelled') DEFAULT 'pending',
    bukti_pembayaran VARCHAR(255),
    catatan_admin TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (cat_id) REFERENCES cats(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status_pembayaran)
);

-- =============================================
-- TABEL KONTAK KOMUNITAS
-- =============================================
CREATE TABLE kontak_komunitas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    whatsapp VARCHAR(20) NOT NULL,
    instagram VARCHAR(100) NOT NULL,
    alamat TEXT,
    email VARCHAR(100),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- INSERT DATA DEFAULT
-- =============================================

-- Admin default (password: admiaw123)
INSERT INTO admin (username, password, nama_lengkap, email) 
VALUES ('admiaw', '$2y$10$fviiyufwz37Bw9FwwpWO4OTD4zuIsyZUVKBNGtRHoKHEOGIFzrHtK', 'Administrator Purrcats', 'admin@purrcats.com');

-- User contoh (password: sal12sal)
INSERT INTO users (username, email, password, nama_lengkap) 
VALUES 
('salsa', 'salsa12gmail.com', '$2y$10$hp39dmF4sxcDJfq9f87Aju34dZAhl0G9dn8wjG6f6cjlMHwWfTvY2', 'Salsa');

-- Kucing rescue contoh
INSERT INTO cats (nama, umur, jenis_kelamin, foto, kondisi, mahar, status, tanggal_rescue) 
VALUES 
('Oren', '3 bulan', 'Jantan', 'uploads/cats/oren.jpg', 'Ditemukan di pinggir jalan dengan kondisi lemas dan kelaparan. Setelah dirawat selama 2 minggu, Oren kini aktif dan sehat. Sudah vaksin lengkap dan siap adopsi.', 150000, 'available', '2024-01-15'),
('Putih', '6 bulan', 'Betina', 'uploads/cats/putih.jpg', 'Rescue dari kejadian tertabrak motor, kaki depan kanan patah. Sudah operasi dan pulih total. Putih sangat manja dan suka dipeluk.', 300000, 'available', '2024-02-10'),
('Belang', '1 tahun', 'Betina', 'uploads/cats/belang.jpg', 'Kucing yang sempat terlantar di kompleks, kondisi bulu kusam dan scabies parah. Setelah pengobatan intensif 1 bulan, bulu Belang kini lebat dan mengkilap.', 200000, 'available', '2024-03-05'),
('Kuro', '4 bulan', 'Betina', 'uploads/cats/kuro.jpg', 'Anak kucing yang dibuang dalam kardus. Kondisi awal sangat lemah dan mata bernanah. Sekarang mata sudah sembuh, aktif bermain, dan sangat lucu!', 150000, 'available', '2024-01-20'),
('Cemong', '8 bulan', 'Jantan', 'uploads/cats/cemong.jpg', 'Ditemukan di tempat sampah dengan luka bakar di punggung. Sudah dirawat dan lukanya sembuh dengan baik. Cemong sangat penyayang dan pintar.', 250000, 'available', '2024-02-28'),
('Milo', '5 bulan', 'Jantan', 'uploads/cats/milo.jpg', 'Ditemukan terjebak di selokan dengan kaki terluka ringan. Setelah dibersihkan dan diberi antibiotik, Milo kini sehat dan sangat aktif.', 180000, 'available', '2024-03-12'),
('Sisi', '3 bulan', 'Betina', 'uploads/cats/sisi.jpg', 'Kucing rumahan yang ditinggalkan saat pemiliknya pindah. Kondisi sehat, hanya sedikit kurus. Sisi sangat jinak dan mudah beradaptasi.', 220000, 'available', '2024-01-28'),
('Abu', '2 tahun', 'Betina', 'uploads/cats/abu.jpg', 'Ditemukan di pasar dengan infeksi telinga ringan. Sudah diobati dan kini pendengarannya normal kembali. Sangat tenang dan suka dielus.', 200000, 'available', '2024-04-03'),
('Nala', '7 bulan', 'Betina', 'uploads/cats/nala.jpg', 'Anak kucing yang sempat mengalami dehidrasi parah. Setelah dirawat 2 minggu, Nala menjadi sehat dan energik. Cocok untuk keluarga yang punya anak.', 170000, 'available', '2024-03-18'),
('Snowy', '1 tahun', 'Betina', 'uploads/cats/snowy.jpg', 'Ditemukan saat hujan lebat dalam kondisi menggigil. Tidak ada luka fisik, hanya butuh perawatan hangat dan nutrisi. Snowy sangat kalem.', 250000, 'available', '2024-02-25'),
('Leo', '3 bulan', 'Jantan', 'uploads/cats/leo.jpg', 'Anak kucing yang dibuang dekat ruko. Mengalami flu ringan dan mata berair, namun sudah sembuh sepenuhnya setelah pengobatan.', 150000, 'available', '2024-04-10'),
('Mimi', '1 tahun 2 bulan', 'Betina', 'uploads/cats/mimi.jpg', 'Kucing betina yang pernah mengalami malnutrisi. Setelah diberi makanan teratur, berat badan Mimi stabil dan kini sangat lincah.', 230000, 'available', '2024-02-14'),
('Toby', '9 bulan', 'Jantan', 'uploads/cats/toby.jpg', 'Rescue saat terjebak di atap gudang. Tidak ada cedera, hanya stres. Kini Toby sudah percaya manusia dan suka bermain bola mainan.', 200000, 'available', '2024-03-22'),
('Luna', '4 bulan', 'Betina', 'uploads/cats/luna.jpg', 'Ditemukan di kebun dengan infeksi kulit ringan. Setelah mandi obat rutin, kondisinya membaik. Luna sangat ceria dan suka memanjat.', 160000, 'available', '2024-01-30'),
('Oscar', '3 bulan', 'Jantan', 'uploads/cats/oscar.jpg', 'Kucing besar yang pernah terkena jamur kulit. Sudah sembuh total setelah perawatan. Oscar penyayang dan cocok untuk rumah yang tenang.', 280000, 'available', '2024-02-18'),
('Sagu', '5 bulan', 'Betina', 'uploads/cats/sagu.jpg', 'Ditemukan di pinggir jalan dalam kardus saat masih kecil dan terbuang. Kini sehat, aktif, dan lembut sifatnya.', 200000, 'available', '2024-03-12'),
('Gumi', '5 bulan', 'Jantan', 'uploads/cats/gumi.jpg', 'Ditemukan di pinggir jalan dalam kardus saat masih kecil dan terbuang. Kini sehat, aktif, dan sangat ramah.', 200000, 'available', '2024-03-12'),
('Migu', '5 bulan', 'Betina', 'uploads/cats/migu.jpg', 'Ditemukan di pinggir jalan dalam kardus saat masih kecil dan terbuang. Kini sehat, aktif, dan manja.', 200000, 'available', '2024-03-12'),
('Gemil', '2 tahun', 'Betina', 'uploads/cats/gemil.jpg', 'Ditemukan sedang mencari sisa makanan di tempat sampah dalam kondisi hamil besar. Setelah diselamatkan, Gemil melahirkan 6 ekor anak, namun seluruh anaknya meninggal selang 1 hari. Gemil sempat drop secara fisik dan mental, namun kini sudah pulih, sehat, dan tenang.', 180000, 'available', '2024-03-12'),
('Bimo', '6 bulan', 'Jantan', 'uploads/cats/bimo.jpg', 'Ditemukan sendirian di area parkiran kantor dalam kondisi ketakutan dan kurus. Tidak ada luka fisik, hanya kurang nutrisi. Setelah rutin diberi makan dan vitamin, Bimo kini sehat, aktif, dan mulai percaya pada manusia.', 190000, 'available', '2024-04-05'),
('Kala', '1 tahun', 'Betina', 'uploads/cats/kala.jpg', 'Rescue dari rumah kosong yang sudah lama ditinggalkan. Kala hidup tanpa perawatan dengan kondisi bulu kusut dan kutu ringan. Setelah dimandikan dan diberi obat kutu, Kala menjadi bersih, tenang, dan sangat penyayang.', 210000, 'available', '2024-04-08');

-- Kontak komunitas
INSERT INTO kontak_komunitas (whatsapp, instagram, email, alamat) 
VALUES ('6281234567890', '@purrcats.id', 'halo@purrcats.id', 'Jakarta Selatan, Indonesia');

-- =============================================
-- INDEXES UNTUK PERFORMA
-- =============================================
CREATE INDEX idx_cats_mahar ON cats(mahar);
CREATE INDEX idx_adoptions_tanggal ON adoptions(tanggal_adopsi);
