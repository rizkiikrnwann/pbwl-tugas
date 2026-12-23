-- Database: dbmilkkyy
-- Buat database terlebih dahulu: CREATE DATABASE dbmilkkyy;

CREATE TABLE tb_produk (
      produk_id INT(11) NOT NULL AUTO_INCREMENT,
      produk_kode VARCHAR(25) NOT NULL,
      produk_nama VARCHAR(100) NOT NULL,
      produk_ukuran VARCHAR(25) DEFAULT NULL,
      produk_harga INT(11) NOT NULL DEFAULT 0,
      produk_stok INT(11) NOT NULL DEFAULT 0,
      PRIMARY KEY(produk_id),
      UNIQUE KEY(produk_kode)
);

CREATE TABLE tb_pelanggan (
      pelanggan_id INT(11) NOT NULL AUTO_INCREMENT,
      pelanggan_nama VARCHAR(100) NOT NULL,
      pelanggan_telepon VARCHAR(25) DEFAULT NULL,
      pelanggan_alamat TEXT DEFAULT NULL,
      PRIMARY KEY(pelanggan_id)
);

CREATE TABLE tb_supplier (
      supplier_id INT(11) NOT NULL AUTO_INCREMENT,
      supplier_nama VARCHAR(100) NOT NULL,
      supplier_kontak VARCHAR(25) DEFAULT NULL,
      supplier_alamat TEXT DEFAULT NULL,
      PRIMARY KEY(supplier_id)
);

CREATE TABLE tb_users (
	user_id INT(11) NOT NULL AUTO_INCREMENT,
	user_email VARCHAR(50) NOT NULL,
	user_password VARCHAR(100) NOT NULL,
	user_namalengkap VARCHAR(100) DEFAULT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at DATETIME DEFAULT NULL,
	PRIMARY KEY(user_id),
	UNIQUE KEY(user_email)
);

-- Login: admin@milkkyy.com / admin
INSERT INTO `tb_users` (`user_id`, `user_email`, `user_password`, `user_namalengkap`, `created_at`, `updated_at`) VALUES
(1, 'admin@milkkyy.com', '*4ACFE3202A5FF5CF467898FC58AAB1D615029441', 'Administrator', NOW(), NULL);

-- Data contoh
INSERT INTO `tb_produk` (`produk_kode`, `produk_nama`, `produk_ukuran`, `produk_harga`, `produk_stok`) VALUES
('MLK-001', 'Susu Kambing Original', '250 ml', 15000, 40),
('MLK-002', 'Susu Kambing Original', '500 ml', 28000, 30),
('MLK-003', 'Susu Kambing Coklat', '250 ml', 17000, 25),
('MLK-004', 'Susu Kambing Vanila', '250 ml', 17000, 20),
('MLK-005', 'Susu Kambing Kurma', '250 ml', 18000, 15),
('MLK-006', 'Yogurt Susu Kambing', '200 ml', 14000, 0);

INSERT INTO `tb_pelanggan` (`pelanggan_nama`, `pelanggan_telepon`, `pelanggan_alamat`) VALUES
('Siti Aisyah', '081234567890', 'Jl. Gatot Subroto No. 12, Medan'),
('Budi Santoso', '082198765432', 'Jl. Sisingamangaraja No. 45, Medan');

INSERT INTO `tb_supplier` (`supplier_nama`, `supplier_kontak`, `supplier_alamat`) VALUES
('Peternakan Kambing Sejahtera', '081377788899', 'Desa Sei Mencirim, Deli Serdang'),
('Kambing PE Berkah Farm', '085277766655', 'Kec. Berastagi, Karo');
