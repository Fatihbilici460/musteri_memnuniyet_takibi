<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Müşteri Destek Paneli</title>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="wrapper">
        <aside>
            <h2>Destek Paneli</h2>
            <nav>
                <ul>
                    <li><a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">📊 Özet Rapor</a></li>
                    <li><a href="customers.php" class="<?= $current_page == 'customers.php' ? 'active' : '' ?>">👥 Müşteri Yönetimi</a></li>
                    <li><a href="requests.php" class="<?= $current_page == 'requests.php' ? 'active' : '' ?>">📋 Talep Listesi</a></li>
                    <li style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                        <a href="logout.php" style="color: #fca5a5;">🚪 Çıkış Yap</a>
                    </li>
                </ul>
            </nav>
        </aside>
        <main>
