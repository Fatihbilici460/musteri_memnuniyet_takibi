<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $description = $_POST['description'];

    // Önce müşteriyi e-posta üzerinden bulmaya çalış (yoksa oluştur)
    $stmt = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
    $stmt->execute([$email]);
    $customer = $stmt->fetch();

    if (!$customer) {
        $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, email, phone) VALUES (?, ?, ?, ?)");
        $stmt->execute([$first_name, $last_name, $email, $phone]);
        $customer_id = $pdo->lastInsertId();
    } else {
        $customer_id = $customer['id'];
        // Mevcut müşterinin bilgilerini güncelle (isteğe bağlı)
        $stmt = $pdo->prepare("UPDATE customers SET first_name = ?, last_name = ?, phone = ? WHERE id = ?");
        $stmt->execute([$first_name, $last_name, $phone, $customer_id]);
    }

    // Talebi ekle
    $stmt = $pdo->prepare("INSERT INTO requests (customer_id, subject, description) VALUES (?, ?, ?)");
    if ($stmt->execute([$customer_id, $subject, $description])) {
        $message = 'Talebiniz başarıyla alındı. Destek ekibimiz en kısa sürede ' . htmlspecialchars($email) . ' üzerinden sizinle iletişime geçecektir.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Müşteri Portalı - Destek Talebi Oluştur</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body style="background: #f1f5f9;">
    <div style="max-width: 700px; margin: 3rem auto; padding: 0 1rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: #1e293b;">👋 Merhaba!</h1>
            <p style="color: #64748b;">Hızlı destek için lütfen bilgilerinizi eksiksiz doldurun.</p>
        </div>

        <div class="form-container" style="max-width: 100%; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);">
            <?php if ($message): ?>
                <div style="padding: 1.25rem; background: #d1fae5; color: #065f46; border-radius: 8px; margin-bottom: 2rem; text-align: center; font-weight: 600; border: 1px solid #a7f3d0;">
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label>Adınız</label>
                        <input type="text" name="first_name" required placeholder="Örn: Ahmet">
                    </div>
                    <div class="form-group">
                        <label>Soyadınız</label>
                        <input type="text" name="last_name" required placeholder="Örn: Yılmaz">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label>E-posta Adresiniz</label>
                        <input type="email" name="email" required placeholder="ahmet@example.com">
                    </div>
                    <div class="form-group">
                        <label>Telefon Numaranız</label>
                        <input type="tel" name="phone" required placeholder="05XX XXX XX XX">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label>Talep Konusu</label>
                    <input type="text" name="subject" required placeholder="Sorununuzu kısaca özetleyin">
                </div>

                <div class="form-group" style="margin-bottom: 2rem;">
                    <label>Detaylı Açıklama</label>
                    <textarea name="description" rows="6" required placeholder="Yaşadığınız sorunu veya talebinizi buraya detaylıca yazın..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem; justify-content: center;">Destek Talebi Oluştur</button>
            </form>

            <div style="margin-top: 1.5rem; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 1.5rem;">
                <a href="login.php" style="font-size: 0.9rem; color: #64748b; text-decoration: none; font-weight: 500;">← Giriş Ekranına Dön</a>
            </div>
        </div>
    </div>
</body>
</html>
