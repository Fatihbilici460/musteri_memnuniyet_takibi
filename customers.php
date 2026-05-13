<?php
require_once 'includes/auth.php';
require_once 'db.php';

// Silme işlemi
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: customers.php");
    exit;
}

require_once 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM customers ORDER BY created_at DESC");
$customers = $stmt->fetchAll();
?>

<header style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>👥 Müşteri Yönetimi (Yönetici)</h1>
        <p>Tüm müşterileri görüntüleyebilir, silebilir veya yeni kayıt açabilirsiniz.</p>
    </div>
    <a href="customer_add.php" class="btn btn-primary">+ Yeni Müşteri Kaydı</a>
</header>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ad Soyad</th>
                <th>E-posta</th>
                <th>Telefon</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): ?>
                <tr>
                    <td>#<?= $customer['id'] ?></td>
                    <td><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']) ?></td>
                    <td><?= htmlspecialchars($customer['email']) ?></td>
                    <td><?= htmlspecialchars($customer['phone']) ?></td>
                    <td>
                        <a href="request_add.php?customer_id=<?= $customer['id'] ?>" class="btn btn-success" style="font-size: 0.8rem; padding: 0.3rem 0.6rem;">+ Talep</a>
                        <a href="customers.php?delete=<?= $customer['id'] ?>" class="btn" style="background: var(--danger); color: white; font-size: 0.8rem; padding: 0.3rem 0.6rem;" onclick="return confirm('Bu müşteriyi ve tüm taleplerini silmek istediğinize emin misiniz?')">Sil</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
