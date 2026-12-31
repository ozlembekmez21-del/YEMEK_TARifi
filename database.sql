CREATE DATABASE IF NOT EXISTS tarif_sitesi CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE tarif_sitesi;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS favoriler, tarif_malzemeler, tarifler, malzemeler, kullanicilar;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE kullanicilar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kullanici_adi VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  sifre VARCHAR(255) NOT NULL,
  rol ENUM('admin','kullanici') NOT NULL DEFAULT 'kullanici',
  olusturma TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE malzemeler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ad VARCHAR(60) NOT NULL UNIQUE,
  kalori_100g DECIMAL(6,1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE tarifler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kullanici_id INT NOT NULL,
  baslik VARCHAR(120) NOT NULL,
  aciklama VARCHAR(255) NOT NULL DEFAULT '',
  yapilis TEXT NOT NULL,
  porsiyon TINYINT UNSIGNED NOT NULL DEFAULT 2,
  sure SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  olusturma TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tarif_malzemeler (
  tarif_id INT NOT NULL,
  malzeme_id INT NOT NULL,
  gram DECIMAL(7,1) NOT NULL,
  PRIMARY KEY (tarif_id, malzeme_id),
  FOREIGN KEY (tarif_id) REFERENCES tarifler(id) ON DELETE CASCADE,
  FOREIGN KEY (malzeme_id) REFERENCES malzemeler(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE favoriler (
  kullanici_id INT NOT NULL,
  tarif_id INT NOT NULL,
  eklenme TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (kullanici_id, tarif_id),
  FOREIGN KEY (kullanici_id) REFERENCES kullanicilar(id) ON DELETE CASCADE,
  FOREIGN KEY (tarif_id) REFERENCES tarifler(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Yönetici: admin@tarif.local / Admin123!
-- Kullanıcı: kullanici@tarif.local / Kullanici123!
INSERT INTO kullanicilar (kullanici_adi,email,sifre,rol) VALUES
('admin','admin@tarif.local','$2b$12$l0J5I.3KoKUHRrdMOonauOvhl8PtK9S3PXnE.Q9yxDCwMvsM.TGFy','admin'),
('kullanici','kullanici@tarif.local','$2y$10$9RjoBC820OpNdXyJhQKsU.B37FuwSqXdOd8LACGPs2xjmzx7r/Gey','kullanici');

INSERT INTO malzemeler (id,ad,kalori_100g) VALUES
(1,'Yumurta',143),(2,'Domates',18),(3,'Soğan',40),(4,'Zeytinyağı',884),(5,'Un',364),
(6,'Süt',61),(7,'Tavuk göğsü',165),(8,'Pirinç',360),(9,'Makarna',371),(10,'Beyaz peynir',264),
(11,'Patates',77),(12,'Kırmızı mercimek',352),(13,'Salça',82),(14,'Biber',31);

INSERT INTO tarifler (id,kullanici_id,baslik,aciklama,yapilis,porsiyon,sure) VALUES
(1,1,'Menemen','Kahvaltıların klasiği.','Soğan ve biberi zeytinyağında kavurun. Domatesleri ekleyip suyunu çekene kadar pişirin. Yumurtaları kırıp karıştırmadan veya hafifçe karıştırarak pişirin.',2,15),
(2,1,'Mercimek çorbası','Doyurucu ve hafif.','Soğan, patates ve salçayı yağda kavurun. Mercimeği ekleyip 6 su bardağı su ile yumuşayana kadar pişirin. Blenderdan geçirin.',4,35),
(3,1,'Tavuklu pilav','Pratik ana yemek.','Tavuğu küp doğrayıp soğanla kavurun. Yıkanmış pirinci ekleyin, 2 kat sıcak su ile kısık ateşte demlenmeye bırakın.',3,40),
(4,1,'Peynirli makarna','Hızlı akşam yemeği.','Makarnayı haşlayıp süzün. Süt ve ezilmiş peynirle düşük ateşte karıştırarak sosu oluşturun.',3,20),
(5,2,'Patatesli omlet','Kullanıcı hesabının örnek tarifi.','Patates ve soğanı yağda yumuşayana kadar kavurun. Çırpılmış yumurtayı ekleyip iki yüzünü de pişirin.',2,20);

INSERT INTO tarif_malzemeler (tarif_id,malzeme_id,gram) VALUES
(1,1,150),(1,2,200),(1,14,80),(1,4,15),
(2,12,150),(2,3,80),(2,11,100),(2,4,20),(2,13,15),
(3,7,300),(3,8,200),(3,4,15),(3,3,60),
(4,9,250),(4,10,120),(4,6,100),
(5,1,200),(5,11,200),(5,3,50),(5,4,15);
