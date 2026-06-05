CREATE DATABASE IF NOT EXISTS smart_laptop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_laptop;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS hasil;
DROP TABLE IF EXISTS alternatif;
DROP TABLE IF EXISTS sub_kriteria;
DROP TABLE IF EXISTS kriteria;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin') NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kriteria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  atribut ENUM('benefit','cost') NOT NULL DEFAULT 'benefit',
  bobot DECIMAL(10,4) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE sub_kriteria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kriteria_id INT NOT NULL,
  nama VARCHAR(150) NOT NULL,
  nilai DECIMAL(10,4) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kriteria_id) REFERENCES kriteria(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE alternatif (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  merek VARCHAR(100) NOT NULL,
  processor VARCHAR(150) NOT NULL,
  ram VARCHAR(50) NOT NULL,
  penyimpanan VARCHAR(50) NOT NULL,
  harga DECIMAL(15,2) NOT NULL DEFAULT 0,
  vga VARCHAR(200) NOT NULL,
  c1 DECIMAL(10,4) NOT NULL DEFAULT 0,
  c2 DECIMAL(10,4) NOT NULL DEFAULT 0,
  c3 DECIMAL(10,4) NOT NULL DEFAULT 0,
  c4 DECIMAL(10,4) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE hasil (
  id INT AUTO_INCREMENT PRIMARY KEY,
  alternatif_id INT NOT NULL,
  nilai_akhir DECIMAL(12,6) NOT NULL,
  ranking INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (alternatif_id) REFERENCES alternatif(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Login: username admin, password admin123
INSERT INTO users (name, username, password, role) VALUES
('Administrator', 'admin', '$2y$12$4HDoMprdacswtup19YNIzO6Ffxu0LzlteZLqVDmndpV2vftqPUbcC', 'admin');

-- Kriteria disesuaikan agar konsisten dengan BAB IV:
-- C1 User, C2 Budget, C3 Ukuran Layar, C4 Penggunaan.
-- Budget dibuat benefit karena nilai 5 berarti paling terjangkau/terbaik.
INSERT INTO kriteria (kode, nama, atribut, bobot) VALUES
('C1','User','benefit',30),
('C2','Budget','benefit',35),
('C3','Ukuran Layar','benefit',15),
('C4','Penggunaan','benefit',20);

INSERT INTO sub_kriteria (kriteria_id, nama, nilai) VALUES
(1,'Pengguna Umum',3),(1,'Siswa',4),(1,'Mahasiswa',5),
(2,'> 10 Juta',2),(2,'> 8 Juta / < 10 Juta',3),(2,'> 5 Juta / < 8 Juta',4),(2,'> 3 Juta / < 5 Juta',5),
(3,'11 Inch',3),(3,'14 Inch',4),(3,'15 Inch',5),
(4,'Penggunaan Sehari-Hari',2),(4,'Programing',3),(4,'Desain Grafis',4),(4,'Game',5);

INSERT INTO alternatif (kode,merek,processor,ram,penyimpanan,harga,vga,c1,c2,c3,c4) VALUES
('A1','ASUS A409FA-F322','I3-1011OU','4 GB','256 GB',5899000,'Intel UHD Graphics',5,4,4,2),
('A2','ASUS A416EAO-F551','I5-1135G7','4 GB','512 GB',8699000,'Intel UHD Graphics',5,3,4,2),
('A3','ASUS A416JAO','I5-1035GI','4 GB','256 GB',9600000,'Intel UHD Graphics',5,3,4,2),
('A4','ASUS A516KA','INTEL PENTIUM','4 GB','256 GB',5200000,'Intel UHD Graphics',4,4,5,4),
('A5','ASUS E410MA','INTEL PENTIUM','4 GB','512 GB',6500000,'Intel UHD Graphics',4,4,4,3),
('A6','ASUS M409DA','AMD ATHLON','4 GB','1 TB',5600000,'NVIDIA GeForce 930M',3,4,4,3),
('A7','ASUS M415DAO','Ryzen 3-3250','8 GB','512 GB',7500000,'AMD Radeon Graphics',3,4,4,3),
('A8','ASUS P140CJA','I3-1005GI','4 GB','256 GB',8350000,'Intel UHD Graphics',5,3,4,3),
('A9','ASUS P1411CJA','I3-1005GI','4 GB','256 GB',7800000,'Intel UHD Graphics',4,4,4,4),
('A10','ASUS P1411CJP','I3-1005GI','8 GB','256 GB',9800000,'NVIDIA GeForce MX330 2GB',3,3,4,5),
('A11','ASUS P1411CMA','INTEL CELERON','4 GB','256 GB',6500000,'Intel UHD Graphics',5,4,4,3),
('A12','ASUS PRO BR1100FKA','INTEL CELERON','4 GB','128 GB',6000000,'Intel UHD Graphics',5,4,3,2),
('A13','ASUS TUF GAMING FX50611','Ryzen 5 4600H','16 GB','512 GB',16900000,'NVIDIA GeForce GTX 1650 Ti',5,2,5,5),
('A14','ASUS TUF GAMING FX50611','Ryzen 7 4800H','8 GB','512 GB',17400000,'NVIDIA GeForce GTX 1650 Ti',5,2,5,5),
('A15','ASUS TUFGAMING FX506LH','I5-10300H','8 GB','512 GB',13500000,'NVIDIA GeForce GTX 1650 Ti',5,2,5,5),
('A16','ASUS VIVOBOOK A416MAO','INTEL CELERON','4 GB','256 GB',5100000,'Intel UHD Graphics',4,4,4,4),
('A17','ASUS VIVOBOOK K413EA','I5-GEN 11','8 GB','512 GB',12500000,'NVIDIA GeForce MX350',3,2,4,4),
('A18','ACER A314','Ryzen 3','4 GB','256 GB',7000000,'Radeon Graphics',3,4,4,3),
('A19','ACER A314-AOUJ','AMD ATHLON','4 GB','256 GB',5300000,'Radeon Graphics',5,4,4,3),
('A20','ACER A314-ROBT','AMD ATHLON','4 GB','256 GB',4800000,'Radeon Graphics',5,5,4,3),
('A21','ACER A314-22-R1B4','AMD ATHLON','4 GB','256 GB',6500000,'Radeon Graphics',4,4,4,4),
('A22','ACER A314-22-R2C4','Ryzen 3-3250','4 GB','256 GB',8200000,'Radeon Graphics',4,3,4,4),
('A23','ACER A314-22','Ryzen 3-3250','4 GB','512 GB',8250000,'Radeon Graphics',3,3,4,4),
('A24','ACER A314-35-CBQL','INTEL CELERON','4 GB','256 GB',5700000,'Intel UHD Graphics',4,4,4,4),
('A25','ACER SWIFT 3','Intel Core-I7','8 GB','1 TB',13000000,'Intel UHD Graphics',3,2,4,4),
('A26','ACER Z3-451/8','AMD A8-7410','4 GB','1 TB',5500000,'AMD Radeon 8650G',5,4,4,3),
('A27','ACER A314-33','INTEL CELERON','4 GB','256 GB',5570000,'Intel UHD Graphics',5,4,4,3),
('A28','ACER ASPIRE 5','INTEL CORE I3','4 GB','1 TB',6300000,'Nvidia GeForce MX350 Graphics',4,4,4,4),
('A29','ACER TRAVELMATE','Intel Core-I3','4 GB','1 TB',6200000,'Intel UHD Graphics',4,4,4,4),
('A30','HP 14-DQ2089','I3-1115G4','8 GB','256 GB',6850000,'Intel UHD Graphics',5,4,4,4),
('A31','HP 14S-CF2018TU','INTEL CELERON','4 GB','1 TB',5600000,'Intel UHD Graphics',5,4,4,4),
('A32','HP 14S-CF2516TU','INTEL CELERON','4 GB','256 GB',7300000,'Intel UHD Graphics',5,4,4,4),
('A33','HP 14S-CF2517TU','I3-1011U','4 GB','256 GB',6600000,'Intel UHD Graphics',4,4,4,3),
('A34','HP 14S-CF3018TX','I5-1035GI','8 GB','512 GB',11500000,'Intel UHD Graphics',4,2,4,3),
('A35','HP 14S-CF3039TU','I3 GEN 10','4 GB','1 TB',7500000,'Intel UHD Graphics',3,4,4,2),
('A36','HP 14S-DK1122AU','AMD ATHLON-3150U','4 GB','512 GB',7550000,'AMD Radeon Graphics',3,4,4,3),
('A37','HP 14S-DK1507AU','AMD ATHLON-3050U','4 GB','512 GB',7300000,'AMD Radeon Graphics',3,4,4,3),
('A38','HP 14S-DQ0508TU','INTEL CELERON','4 GB','256 GB',7550000,'Intel UHD Graphics',4,4,4,4),
('A39','HP 14S-DK1507AU','AMD ATHLON-3050U','4 GB','512 GB',7300000,'AMD Radeon Graphics',5,4,4,3),
('A40','HP 14S-DQ0508TU','INTEL CELERON-N4120','4 GB','512 GB',5200000,'Intel UHD Graphics',5,4,4,3),
('A41','HP 14S-FQ1037AU','AMD R7-5700','16 GB','512 GB',15000000,'AMD Radeon Graphics',3,2,4,4),
('A42','HP-240 G7','I3-10050GI','4 GB','256 GB',7300000,'Intel UHD Graphics',5,4,4,4),
('A43','HP-245 G8','AMD ATHLON-3050','4 GB','512 GB',7700000,'AMD Radeon Graphics',5,4,4,3),
('A44','LENOVO IP SLIM 3','INTEL CELERON N4020','4 GB','256 GB',6400000,'Intel UHD Graphics',5,4,4,3),
('A45','LENOVO FLEX D330','INTEL CELERON N4020','8 GB','256 GB',6000000,'Intel UHD Graphics',4,4,3,2),
('A46','LENOVO G40-30','INTEL CELERON N2940','4 GB','500 GB',5540000,'Intel UHD Graphics',3,4,4,3),
('A47','LENOVO IDEAPAD 3','AMD R7','8 GB','512 GB',10700000,'AMD Radeon Graphics',3,2,4,4),
('A48','LENOVO IP SLIM 3-14IML05','INTEL I3-10110U','4 GB','256 GB',7500000,'Intel UHD Graphics',5,4,4,4),
('A49','LENOVO IP SLIM 3I-14GVID','INTEL I7-1165G7','8 GB','512 GB',13500000,'Intel UHD Graphics',4,2,4,4),
('A50','LENOVO V14','AMD ATHLON 3020','8 GB','256 GB',6200000,'AMD Radeon Graphics',5,4,4,3);
