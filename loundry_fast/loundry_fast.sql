-- Membuat database
CREATE DATABASE laundry_fast;
USE laundry_fast;

-- Tabel user
CREATE TABLE `users` (
    `users_id` INT(11) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `username` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `foto_profil`  VARCHAR(255) DEFAULT NULL,
    `last_check_in` INT(11) DEFAULT NULL,
    `check_in_day` INT(11) DEFAULT 0
);

INSERT INTO `users` (`users_id`, `email`, `username`, `password`, `foto_profil`, `last_check_in`, `check_in_day`) VALUES
(1, 'admin@gmail.com', 'Admin', '$2a$12$FIVMa2MB.tcCegu4VufyTeoMOKHzc2kc6eCblGi3s/sPbKJQY77bq', NULL, NULL, NULL);


-- Tabel lokasi user
CREATE TABLE `lokasi` (
    `lokasi_id` INT(11) NOT NULL,
    `lokasi_user` INT(11) NOT NULL,
    `jalan` VARCHAR(255) NOT NULL,
    `desa` VARCHAR(255) NOT NULL,
    `kecamatan` VARCHAR(255) NOT NULL,
    `kabupaten` VARCHAR(255) NOT NULL,
    `kode_pos` INT(11) NOT NULL
);


-- Tabel layanan
CREATE TABLE `layanan` (
    `layanan_id` INT(11) NOT NULL,
    `kategori_layanan` INT(11) NOT NULL,
    `nama_layanan` VARCHAR(100) NOT NULL,
    `keterangan` TEXT NOT NULL,
    `harga` DECIMAL(10, 2) NOT NULL,
    `durasi_pencucian` INT NOT NULL,
    `foto_layanan` VARCHAR(255) DEFAULT NULL
);

INSERT INTO `layanan` (`layanan_id`, `kategori_layanan`, `nama_layanan`, `keterangan`, `harga`, `durasi_pencucian`, `foto_layanan`) VALUES
(1, 1, 'Cuci Kering', 'Cuci pakaian hingga kering', 20000.00, 2, NULL),
(2, 1, 'Cuci Setrika', 'Cuci dan setrika pakaian', 30000.00, 3, NULL),
(3, 1, 'Setrika Saja', 'Hanya setrika pakaian', 15000.00, 1, NULL),
(4, 1, 'Cuci Boneka', 'Pencucian boneka besar', 25000.00, 2, NULL),
(5, 1, 'Cuci Sepatu', 'Pembersihan sepatu', 40000.00, 3, NULL),
(6, 1, 'Cuci Jaket', 'Pembersihan jaket tebal', 50000.00, 4, NULL),
(7, 1, 'Cuci Karpet', 'Pencucian karpet', 70000.00, 6, NULL),
(8, 1, 'Cuci Gorden', 'Pencucian gorden rumah', 60000.00, 5, NULL),
(9, 1, 'Cuci Sprei', 'Pencucian sprei besar', 45000.00, 3, NULL),
(10, 1, 'Cuci Helm', 'Pembersihan helm', 20000.00, 1, NULL);


-- Tabel kategori
CREATE TABLE `kategori` (
    `kategori_id` INT(11) NOT NULL,
    `nama_kategori` VARCHAR(100) NOT NULL
);

INSERT INTO `kategori` (`kategori_id`, `nama_kategori`) VALUES
(1, 'Reguler'),
(2, 'Ekspres'),
(3, 'Premium');


-- Tabel order
CREATE TABLE `order` (
    `order_id` INT(11) NOT NULL,
    `user_order` INT(11) NOT NULL,
    `layanan_order` INT NOT NULL,
    `kategori_order` INT NOT NULL,
    `order_tanggal` DATE,
    `jumlah` INT(11) NOT NULL,
    `total_harga` DECIMAL(10, 2) NOT NULL
);


-- Tabel riwayat_pesanan
CREATE TABLE riwayat_pesanan (
    `riwayat_pesan_id` INT(11) NOT NULL,
    `order_detail` INT(11) NOT NULL,
    `status_pesanan` ENUM('Diproses', 'Selesai', 'Batal'),
    `tanggal_selesai` DATE
);


-- Tabel voucher
CREATE TABLE `voucher` (
    `voucher_id` INT(11) NOT NULL,
    `kode_voucher` VARCHAR(50) NOT NULL,
    `deskripsi` TEXT NOT NULL,
    `diskon` DECIMAL(5, 2) NOT NULL,
    `tanggal_kadaluarsa` DATE
);

INSERT INTO `voucher` (`voucher_id`, `kode_voucher`, `deskripsi`, `diskon`, `tanggal_kadaluarsa`) VALUES
(1, 'DISKON10', 'Diskon 10%', 10.00, '2024-12-31'),
(2, 'DISKON20', 'Diskon 20%', 20.00, '2024-12-31'),
(3, 'HEMAT50', 'Diskon 50%', 50.00, '2024-12-31');


-- Tabel coin
CREATE TABLE `coin` (
    `coin_id` INT(11) NOT NULL,
    `coin_user` INT(11) NOT NULL,
    `jumlah_coin` INT(11) NOT NULL
);


-- Indexes tabel users
ALTER TABLE `users`
    ADD PRIMARY KEY (`users_id`);

-- Indexes tabel lokasi
ALTER TABLE `lokasi`
    ADD PRIMARY KEY (`lokasi_id`);

-- Indexes tabel layanan
ALTER TABLE `layanan`
    ADD PRIMARY KEY (`layanan_id`);

-- Indexes tabel kategori
ALTER TABLE `kategori`
    ADD PRIMARY KEY (`kategori_id`);

-- Indexes tabel order
ALTER TABLE `order`
    ADD PRIMARY KEY (`order_id`);

-- Indexes tabel riwayat_pesanan
ALTER TABLE `riwayat_pesanan`
    ADD PRIMARY KEY (`riwayat_pesan_id`);

-- Indexes tabel voucher
ALTER TABLE `voucher`
    ADD PRIMARY KEY (`voucher_id`);

-- Indexes tabel coin
ALTER TABLE `coin`
    ADD PRIMARY KEY (`coin_id`);


-- Auto Increment tabel users
ALTER TABLE `users`
  MODIFY `users_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

-- Auto Increment tabel lokasi
ALTER TABLE `lokasi`
  MODIFY `lokasi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

-- Auto Increment tabel layanan
ALTER TABLE `layanan`
  MODIFY `layanan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

-- Auto Increment tabel kategori
ALTER TABLE `kategori`
  MODIFY `kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

-- Auto Increment tabel order
ALTER TABLE `order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

-- Auto Increment tabel riwayat_pesanan
ALTER TABLE `riwayat_pesanan`
  MODIFY `riwayat_pesan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

-- Auto Increment tabel voucher
ALTER TABLE `voucher`
  MODIFY `voucher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

-- Auto Increment tabel cooin
ALTER TABLE `coin`
  MODIFY `coin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;


-- Relasi tabel lokasi dengan users
ALTER TABLE `lokasi`
    ADD CONSTRAINT `fk_lokasi_user`
    FOREIGN KEY (`lokasi_user`) REFERENCES `users`(`users_id`) ON DELETE CASCADE;

-- Relasi tabel order dengan users, layanan, dan kategori
ALTER TABLE `order`
    ADD CONSTRAINT `fk_order_user`
    FOREIGN KEY (`user_order`) REFERENCES `users`(`users_id`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_order_layanan`
    FOREIGN KEY (`layanan_order`) REFERENCES `layanan`(`layanan_id`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_order_kategori`
    FOREIGN KEY (`kategori_order`) REFERENCES `kategori`(`kategori_id`) ON DELETE CASCADE;

    -- Relasi tabel layanan dengan kategori
ALTER TABLE `layanan`
    ADD CONSTRAINT `fk_kategori_layanan`
    FOREIGN KEY (`kategori_layanan`) REFERENCES `kategori`(`kategori_id`) ON DELETE CASCADE;

-- Relasi tabel riwayat_pesanan dengan order
ALTER TABLE `riwayat_pesanan`
    ADD CONSTRAINT `fk_riwayat_order`
    FOREIGN KEY (`order_detail`) REFERENCES `order`(`order_id`) ON DELETE CASCADE;

-- Relasi tabel coin dengan users
ALTER TABLE `coin`
    ADD CONSTRAINT `fk_coin_user`
    FOREIGN KEY (`coin_user`) REFERENCES `users`(`users_id`) ON DELETE CASCADE;



