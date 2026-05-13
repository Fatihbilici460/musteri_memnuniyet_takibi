-- MySQL Database Schema for Müşteri Destek ve Talep Yönetim Sistemi

CREATE DATABASE IF NOT EXISTS musteri_destek DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE musteri_destek;

-- Müşteriler Tablosu
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Personeller Tablosu
CREATE TABLE IF NOT EXISTS personnel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    department VARCHAR(50)
) ENGINE=InnoDB;

-- Talepler/Şikayetler Tablosu
CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    subject VARCHAR(200) NOT NULL,
    description TEXT,
    priority ENUM('Düşük', 'Orta', 'Yüksek') DEFAULT 'Orta',
    status ENUM('Açık', 'İşlemde', 'Kapandı') DEFAULT 'Açık',
    assigned_personnel_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_personnel_id) REFERENCES personnel(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- [VERİ SETİ] Örnek Personel Verileri
INSERT INTO personnel (full_name, department) VALUES 
('Ahmet Yılmaz', 'Destek Ekibi'),
('Ayşe Kaya', 'Teknik Destek'),
('Mehmet Demir', 'Müşteri İlişkileri'),
('Zeynep Çelik', 'Şikayet Yönetimi');

-- [VERİ SETİ] Örnek Müşteri Verileri
INSERT INTO customers (first_name, last_name, email, phone) VALUES 
('Ali', 'Vural', 'ali.vural@example.com', '05551112233'),
('Fatma', 'Sönmez', 'fatma.son@example.com', '05442223344'),
('Can', 'Öztürk', 'can.ozturk@example.com', '05333334455'),
('Merve', 'Aydın', 'merve.ay@example.com', '05054445566'),
('Hüseyin', 'Yıldız', 'huseyin.y@example.com', '05225556677');

-- [VERİ SETİ] Örnek Talep ve Şikayet Verileri
INSERT INTO requests (customer_id, subject, description, priority, status, assigned_personnel_id) VALUES 
(1, 'İnternet Bağlantı Sorunu', 'Modem ışıkları yanıyor ama internete erişim sağlanamıyor.', 'Yüksek', 'İşlemde', 2),
(2, 'Fatura İtirazı', 'Geçen aya göre fatura tutarı çok yüksek geldi, detaylı döküm istiyorum.', 'Orta', 'Açık', 3),
(3, 'Ürün İadesi Hakkında', 'Aldığım cihazın ekranında ölü pikseller var, değişim talep ediyorum.', 'Yüksek', 'Açık', 4),
(4, 'Teşekkür Mesajı', 'Müşteri temsilciniz Ayşe hanım çok yardımcı oldu, teşekkürler.', 'Düşük', 'Kapandı', 3),
(5, 'Adres Değişikliği', 'Yeni taşındığım adresin sisteme tanımlanmasını istiyorum.', 'Düşük', 'Kapandı', 1),
(1, 'Hız Profili Güncelleme', 'İnternet hızımın 100 Mbps paketine yükseltilmesini talep ediyorum.', 'Orta', 'İşlemde', 2);
