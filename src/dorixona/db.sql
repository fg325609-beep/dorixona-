CREATE DATABASE IF NOT EXISTS dorixona CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dorixona;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    unique_code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    category_id INT,
    supplier_id INT,
    price DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    quantity INT NOT NULL DEFAULT 0,
    unit VARCHAR(50) NOT NULL DEFAULT 'dona',
    expiry_date DATE NOT NULL,
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES ('Antibiotik'), ('Me\'da-ichak'), ('Sovuq va gripp'), ('Analgetik'), ('Vitaminlar');
INSERT INTO suppliers (name) VALUES ('FarmOpt Servis'), ('SihatFarm'), ('Dori Tarqatuv MChJ');

INSERT INTO medicines (unique_code, name, category_id, supplier_id, price, quantity, unit, expiry_date, created_at) VALUES
('RX-26-0008', 'Azitromisin 250mg', 1, 1, 21000.00, 0, 'quti', '2026-11-01', '2026-06-19 10:00:00'),
('RX-26-0007', 'Mezim Forte 10000', 2, 2, 15500.00, 35, 'quti', '2027-09-12', '2026-06-19 10:05:00'),
('RX-26-0006', 'Teraflu issiq ichimlik', 3, 2, 9800.00, 5, 'quti', '2026-07-05', '2026-06-19 10:10:00'),
('RX-26-0004', 'Ibuprofen 400mg', 4, 3, 4500.00, 8, 'quti', '2026-08-10', '2026-06-19 10:20:00'),
('RX-26-0003', 'Paratsetamol 500mg', 4, 3, 3000.00, 200, 'quti', '2027-01-15', '2026-06-19 10:25:00');