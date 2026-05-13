<?php
require_once 'db.php';

$message = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header("Location: requests.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    $priority = $_POST['priority'];
    $assigned_personnel_id = !empty($_POST['assigned_personnel_id']) ? $_POST['assigned_personnel_id'] : null;
    $description = $_POST['description'];

    $stmt = $pdo->prepare("UPDATE requests SET status = ?, priority = ?, assigned_personnel_id = ?, description = ? WHERE id = ?");
    if ($stmt->execute([$status, $priority, $assigned_personnel_id, $description, $id])) {
        $message = 'Talep başarıyla güncellendi.';
    } else {
        $message = 'Bir hata oluştu.';
    }
}

// Talep verisini çek
$stmt = $pdo->prepare("SELECT r.*, c.first_name, c.last_name FROM requests r JOIN customers c ON r.customer_id = c.id WHERE r.id = ?");
$stmt->execute([$id]);
$request = $stmt->fetch();

if (!$request) {
    header("Location: requests.php");
    exit;
}

// Personelleri çek
$personnel = $pdo->query("SELECT id, full_name FROM personnel ORDER BY full_name ASC")->fetchAll();

require_once 'includes/header.php';
?>

<header>
    <h1>Talep Düzenle #<?= $request['id'] ?></h1>
    <p>Müşteri: <strong><?= htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) ?></strong></p>
</header>

<div class="form-container">
    <?php if ($message): ?>
        <p style="color: var(--success); font-weight: bold; margin-bottom: 1rem;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Konu</label>
            <input type="text" value="<?= htmlspecialchars($request['subject']) ?>" disabled style="background-color: #f1f5f9;">
        </div>

        <div class="form-group">
            <label for="description">Detaylar / Güncelleme Notları</label>
            <textarea id="description" name="description" rows="5"><?= htmlspecialchars($request['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="status">Durum</label>
            <select id="status" name="status">
                <option value="Açık" <?= $request['status'] == 'Açık' ? 'selected' : '' ?>>Açık</option>
                <option value="İşlemde" <?= $request['status'] == 'İşlemde' ? 'selected' : '' ?>>İşlemde</option>
                <option value="Kapandı" <?= $request['status'] == 'Kapandı' ? 'selected' : '' ?>>Kapandı</option>
            </select>
        </div>

        <div class="form-group">
            <label for="priority">Öncelik</label>
            <select id="priority" name="priority">
                <option value="Düşük" <?= $request['priority'] == 'Düşük' ? 'selected' : '' ?>>Düşük</option>
                <option value="Orta" <?= $request['priority'] == 'Orta' ? 'selected' : '' ?>>Orta</option>
                <option value="Yüksek" <?= $request['priority'] == 'Yüksek' ? 'selected' : '' ?>>Yüksek</option>
            </select>
        </div>

        <div class="form-group">
            <label for="assigned_personnel_id">Personel Ataması</label>
            <select id="assigned_personnel_id" name="assigned_personnel_id">
                <option value="">-- Personel Seçin --</option>
                <?php foreach ($personnel as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= $request['assigned_personnel_id'] == $p['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Değişiklikleri Kaydet</button>
            <a href="requests.php" class="btn" style="background-color: var(--gray-light);">Listeye Dön</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
