CREATE DATABASE IF NOT EXISTS inventra CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventra;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    description VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB;
CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(40) NOT NULL DEFAULT '',
    address VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB;
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    category_id INT NOT NULL,
    supplier_id INT NOT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    FOREIGN KEY(category_id) REFERENCES categories(id),
    FOREIGN KEY(supplier_id) REFERENCES suppliers(id)
) ENGINE=InnoDB;
CREATE TABLE stock_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NULL,
    product_name VARCHAR(100) NOT NULL,
    type ENUM('in','out') NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    note VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;
INSERT INTO users(username,password) VALUES ('admin','$2y$12$znpOcSU3VvcdRMI5swuC9eaNgGRdYmwmV8AYJ0yJdSjYMayUY0ioq');
INSERT INTO categories(name,description) VALUES ('Elektronik','Perangkat elektronik'),('ATK','Alat tulis kantor'),('Perlengkapan','Peralatan operasional');
INSERT INTO suppliers(name,phone,address) VALUES ('PT Sinar Teknologi','081234567890','Surabaya'),('CV Pena Jaya','081234567891','Sidoarjo'),('CV Mitra Kantor','081234567892','Surabaya');
INSERT INTO products(code,name,category_id,supplier_id,price,stock) VALUES ('BRG001','Keyboard',1,1,150000,20),('BRG002','Mouse',1,1,85000,4),('BRG003','Monitor',1,1,1500000,8),('BRG004','Kertas A4',2,2,55000,50),('BRG005','Pulpen',2,2,5000,100),('BRG006','Stapler',2,2,25000,3),('BRG007','Map Dokumen',2,2,6000,30),('BRG008','Kursi Kantor',3,3,450000,12),('BRG009','Rak Arsip',3,3,350000,0),('BRG010','Kabel HDMI',1,1,65000,15);

INSERT INTO stock_transactions (product_id, product_name, type, quantity, note)
SELECT id, name, 'in', stock, 'Stok awal'
FROM products WHERE stock > 0 ORDER BY id;
