<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login_type'])) {
    if ($_POST['login_type'] == 'admin') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);
        $admin = $stmt->fetch();

        if ($admin) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['role'] = 'admin';
            header("Location: index.php");
            exit;
        } else {
            $error = 'Hatalı kullanıcı adı veya şifre!';
        }
    } elseif ($_POST['login_type'] == 'customer') {
        $_SESSION['role'] = 'customer';
        header("Location: customer_portal.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş - Müşteri Destek Sistemi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; background: #f1f5f9; }
        .login-card { background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 400px; text-align: center; }
        .login-card h2 { margin-bottom: 1.5rem; color: #1e293b; }
        .tabs { display: flex; margin-bottom: 1.5rem; border-bottom: 1px solid #e2e8f0; }
        .tab { flex: 1; padding: 0.75rem; cursor: pointer; color: #64748b; font-weight: 600; }
        .tab.active { color: #2563eb; border-bottom: 2px solid #2563eb; }
        .admin-form { display: none; }
        .btn-full { width: 100%; margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Hoş Geldiniz</h2>
        <div class="tabs">
            <div class="tab active" onclick="switchTab('customer')">Müşteri Girişi</div>
            <div class="tab" onclick="switchTab('admin')">Admin Girişi</div>
        </div>

        <!-- Müşteri Formu -->
        <form id="customer-form" method="POST">
            <input type="hidden" name="login_type" value="customer">
            <p style="color: #64748b; margin-bottom: 1.5rem;">Herhangi bir bilgi gerekmeden doğrudan talep açabilirsiniz.</p>
            <button type="submit" class="btn btn-primary btn-full">Müşteri Olarak Devam Et</button>
        </form>

        <!-- Admin Formu -->
        <form id="admin-form" class="admin-form" method="POST">
            <input type="hidden" name="login_type" value="admin">
            <?php if ($error): ?>
                <p style="color: var(--danger); font-size: 0.85rem; margin-bottom: 1rem;"><?= $error ?></p>
            <?php endif; ?>
            <div class="form-group" style="text-align: left;">
                <label>Kullanıcı Adı</label>
                <input type="text" name="username" placeholder="admin" required>
            </div>
            <div class="form-group" style="text-align: left;">
                <label>Şifre</label>
                <input type="password" name="password" placeholder="123456" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Yönetici Girişi</button>
        </form>
    </div>

    <script>
        function switchTab(type) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            if (type === 'admin') {
                document.getElementById('admin-form').style.display = 'block';
                document.getElementById('customer-form').style.display = 'none';
                document.querySelector('.tab:nth-child(2)').classList.add('active');
            } else {
                document.getElementById('admin-form').style.display = 'none';
                document.getElementById('customer-form').style.display = 'block';
                document.querySelector('.tab:nth-child(1)').classList.add('active');
            }
        }
    </script>
</body>
</html>
