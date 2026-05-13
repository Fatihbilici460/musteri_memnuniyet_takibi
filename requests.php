<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/header.php';

$sql = "SELECT r.*, c.first_name, c.last_name, p.full_name as personnel_name 
        FROM requests r 
        JOIN customers c ON r.customer_id = c.id 
        LEFT JOIN personnel p ON r.assigned_personnel_id = p.id 
        ORDER BY r.created_at DESC";
$stmt = $pdo->query($sql);
$requests = $stmt->fetchAll();
?>

<header style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>📋 Tüm Talep ve Şikayetler</h1>
        <p>Yönetici olarak talepleri cevaplayabilir ve durumlarını güncelleyebilirsiniz.</p>
    </div>
</header>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Müşteri</th>
                <th>Konu</th>
                <th>Öncelik</th>
                <th>Durum</th>
                <th>Personel</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($requests as $request): ?>
                <tr>
                    <td>#<?= $request['id'] ?></td>
                    <td><?= htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) ?></td>
                    <td><?= htmlspecialchars($request['subject']) ?></td>
                    <td><span class="badge"><?= $request['priority'] ?></span></td>
                    <td>
                        <?php 
                            $status_class = '';
                            if($request['status'] == 'Açık') $status_class = 'badge-open';
                            elseif($request['status'] == 'İşlemde') $status_class = 'badge-process';
                            else $status_class = 'badge-closed';
                        ?>
                        <span class="badge <?= $status_class ?>"><?= $request['status'] ?></span>
                    </td>
                    <td><?= $request['personnel_name'] ?? '<i>Atanmadı</i>' ?></td>
                    <td>
                        <a href="request_edit.php?id=<?= $request['id'] ?>" class="btn btn-primary" style="font-size: 0.8rem; padding: 0.3rem 0.6rem;">Yanıtla/Düzenle</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
