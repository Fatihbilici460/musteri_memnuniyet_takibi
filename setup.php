<?php
$host = 'localhost';
$user = 'root'; 
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS musteri_destek DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE musteri_destek");

    // Tablolar
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL, password VARCHAR(255) NOT NULL) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS customers (id INT AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(50) NOT NULL, last_name VARCHAR(50) NOT NULL, email VARCHAR(100), phone VARCHAR(20), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS personnel (id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(100) NOT NULL, department VARCHAR(50)) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS requests (id INT AUTO_INCREMENT PRIMARY KEY, customer_id INT NOT NULL, subject VARCHAR(200) NOT NULL, description TEXT, admin_reply TEXT, priority ENUM('Düşük', 'Orta', 'Yüksek') DEFAULT 'Orta', status ENUM('Açık', 'İşlemde', 'Kapandı') DEFAULT 'Açık', assigned_personnel_id INT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE, FOREIGN KEY (assigned_personnel_id) REFERENCES personnel(id) ON DELETE SET NULL) ENGINE=InnoDB");

    // Örnek Admin ve Veriler
    $adminCheck = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    if ($adminCheck == 0) {
        $pdo->exec("INSERT INTO admins (username, password) VALUES ('admin', '123456')");
        $pdo->exec("INSERT INTO personnel (full_name, department) VALUES ('Ahmet Yılmaz', 'Destek Ekibi'), ('Ayşe Kaya', 'Teknik Destek')");
        $pdo->exec("INSERT INTO customers (first_name, last_name, email) VALUES ('Örnek', 'Müşteri', 'musteri@example.com')");
    }

    echo "<h1>✅ Sistem Başarıyla Güncellendi</h1><p>Admin Kullanıcı Adı: <b>admin</b><br>Şifre: <b>123456</b></p><a href='login.php'>Giriş Sayfasına Git</a>";

} catch (PDOException $e) { die("Hata: " . $e->getMessage()); }
?>
