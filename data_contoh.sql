-- Jalankan di phpMyAdmin (tab SQL) pada database db_pos_kantin
-- Jalankan SETELAH database_pos_kantin.sql (kategori Makanan & Minuman sudah ada di sana).
USE db_pos_kantin;

INSERT INTO supplier (nama_supplier, no_telp, alamat) VALUES
('CV Sumber Pangan', '081234567890', 'Jl. Merdeka No. 10'),
('UD Minuman Segar', '082233445566', 'Jl. Melati No. 5');

INSERT INTO produk (id_kategori, kode_produk, nama_produk, harga_beli, harga_jual, stok, stok_minimum, satuan) VALUES
((SELECT id_kategori FROM kategori WHERE nama_kategori = 'Makanan' LIMIT 1), 'MKN001', 'Nasi Goreng',  8000, 12000, 20, 5,  'porsi'),
((SELECT id_kategori FROM kategori WHERE nama_kategori = 'Makanan' LIMIT 1), 'MKN002', 'Mie Instan',   2500,  4000, 30, 10, 'bungkus'),
((SELECT id_kategori FROM kategori WHERE nama_kategori = 'Makanan' LIMIT 1), 'MKN003', 'Roti Cokelat', 3000,  5000, 15, 5,  'pcs'),
((SELECT id_kategori FROM kategori WHERE nama_kategori = 'Minuman' LIMIT 1), 'MNM001', 'Teh Botol',    3000,  5000, 40, 10, 'botol'),
((SELECT id_kategori FROM kategori WHERE nama_kategori = 'Minuman' LIMIT 1), 'MNM002', 'Air Mineral',  2000,  3500, 50, 10, 'botol'),
((SELECT id_kategori FROM kategori WHERE nama_kategori = 'Minuman' LIMIT 1), 'MNM003', 'Es Jeruk',     3500,  6000,  0, 5,  'gelas');
-- Es Jeruk sengaja stok 0 untuk menguji skenario "Stok Habis"
