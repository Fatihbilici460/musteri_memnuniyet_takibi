<?php
require_once 'db.php';

$message = '';
$selected_customer_id = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $subject = $_POST['subject'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];
    $assigned_personnel_id = !empty($_POST['assigned_personnel_id']) ? $_POST['assigned_personnel_id'] : null;

    if (!empty($customer_id) && !empty($subject)) {
        $stmt = $pdo->prepare("INSERT INTO requests (customer_id, subject, description, priority, assigned_personnel_id) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$customer_id, $subject, $description, $priority, $assigned_personnel_id])) {
            header("Location: requests.php");
            exit;
        } else {
            $message = 'Bir hata oluştu.';
        }
    } else {
        $message = 'Lütfen müşteri ve konu alanlarını doldurun.';
    }
}

// Müşterileri çek
$customers = $pdo->query("SELECT id, first_name, last_name FROM customers ORDER BY first_name ASC")->fetchAll();
// Personelleri çek
$personnel = $pdo->query("SELECT id, full_name FROM personnel ORDER BY full_name ASC")->fetchAll();

require_once 'includes/header.php';
?>

<header>
    <h1>Yeni Talep/Şikayet Oluştur</h1>
    <p>Müşteri için yeni bir destek kaydı oluşturun.</p>
</header>

<div class="form-container">
    <?php if ($message): ?>
        <p style="color: var(--danger); margin-bottom: 1rem;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="customer_id">Müşteri Seçin *</label>
            <select id="customer_id" name="customer_id" required>
                <option value="">-- Müşteri Seçin --</option>
                <?php foreach ($customers as $customer): ?>
                    <option value="<?= $customer['id'] ?>" <?= $selected_customer_id == $customer['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="subject">Konu *</label>
            <input type="text" id="subject" name="subject" required placeholder="Talep konusunu kısa bir başlık olarak yazın">
        </div>

        <div class="form-group">
            <label for="description">Detaylar / Şikayet Metni</label>
            <textarea id="description" name="description" rows="5" placeholder="Müşterinin talebiyle ilgili tüm ayrıntıları buraya ekleyin..."></textarea>
        </div>

        <div class="form-group">
            <label for="priority">Öncelik</label>
            <select id="priority" name="priority">
                <option value="Düşük">Düşük</option>
                <option value="Orta" selected>Orta</option>
                <option value="Yüksek">Yüksek</option>
            </select>
        </div>

        <div class="form-group">
            <label for="assigned_personnel_id">Personel Ataması</label>
            <select id="assigned_personnel_id" name="assigned_personnel_id">
                <option value="">-- Personel Seçin (İsteğe Bağlı) --</option>
                <?php foreach ($personnel as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Talebi Kaydet</button>
            <a href="requests.php" class="btn" style="background-color: var(--gray-light);">İptal</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
