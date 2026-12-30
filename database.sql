CREATE DATABASE IF NOT EXISTS sozluk CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE sozluk;
CREATE TABLE kullanicilar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kullanici_adi VARCHAR(30) NOT NULL UNIQUE,
  sifre VARCHAR(255) NOT NULL,
  rol ENUM('admin','kullanici') NOT NULL DEFAULT 'kullanici'
);
CREATE TABLE icerikler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  baslik VARCHAR(150) NOT NULL,
  tur ENUM('film','kitap') NOT NULL,
  yapimci VARCHAR(100) NOT NULL,
  yil SMALLINT NOT NULL
);
CREATE TABLE incelemeler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kullanici_id INT NOT NULL,
  icerik_id INT NOT NULL,
  puan TINYINT NOT NULL CHECK (puan BETWEEN 1 AND 5),
  yorum TEXT NOT NULL,
  tarih TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (kullanici_id, icerik_id),
  FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id) ON DELETE CASCADE,
  FOREIGN KEY (icerik_id) REFERENCES icerikler(id) ON DELETE CASCADE
);
CREATE TABLE liste (
  kullanici_id INT NOT NULL,
  icerik_id INT NOT NULL,
  durum ENUM('planlandi','tamamlandi') NOT NULL DEFAULT 'planlandi',
  PRIMARY KEY (kullanici_id, icerik_id),
  FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id) ON DELETE CASCADE,
  FOREIGN KEY (icerik_id) REFERENCES icerikler(id) ON DELETE CASCADE
);
INSERT INTO icerikler (baslik,tur,yapimci,yil) VALUES
('Dönüşüm','kitap','Franz Kafka',1915),('Kürk Mantolu Madonna','kitap','Sabahattin Ali',1943),('Yol','film','Şerif Gören',1982);
