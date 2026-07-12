<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_admin = isset($_SESSION['admin_id']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - TrailPeak' : 'TrailPeak - Горные маршруты'; ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="/index.php" class="logo">🏔 TrailPeak</a>
            <nav class="main-nav">
                <a href="/index.php">Маршруты</a>
                <a href="/places.php">Места</a>
                <a href="/index.php#about">О проекте</a>
            </nav>
            <?php if ($is_admin): ?>
                <a href="/admin/index.php" class="btn-accent">Админ-панель</a>
            <?php else: ?>
                <a href="/admin/login.php" class="btn-accent">Войти</a>
            <?php endif; ?>
        </div>
    </header>
    <main>
