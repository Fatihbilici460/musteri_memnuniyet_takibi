<?php
require_once 'db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    if (!empty($first_name) && !empty($last_name)) {
        $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, email, phone) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$first_name, $last_name, $email, $phone])) {
            header("Location: customers.php");
            exit;
        } else {
            $message = 'Bir hata oluştu.';
        }
    } else {
        $message = 'Lütfen ad ve soyad alanlarını doldurun.';
    }
}

require_once 'includes/header.php';
?>

<header>
    <h1>Yeni Müşteri Kaydı</h1>
    <p>Sisteme yeni bir müşteri tanımlayın.</p>
</header>

<div class="form-container">
    <?php if ($message): ?>
        <p style="color: var(--danger); margin-bottom: 1rem;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="first_name">Ad *</label>
            <input type="text" id="first_name" name="first_name" required>
        </div>
        <div class="form-group">
            <label for="last_name">Soyad *</label>
            <input type="text" id="last_name" name="last_name" required>
        </div>
        <div class="form-group">
            <label for="email">E-posta</label>
            <input type="email" id="email" name="email">
        </div>
        <div class="form-group">
            <label for="phone">Telefon</label>
            <input type="tel" id="phone" name="phone">
        </div>
        
        <div style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Müşteriyi Kaydet</button>
            <a href="customers.php" class="btn" style="background-color: var(--gray-light);">İptal</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
