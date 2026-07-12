<?php
require_once '../config.php';

$existing = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM admin_users")->fetch_assoc();
$message = '';

if ((int)$existing['cnt'] === 0) {
    $username = 'admin';
    $password = 'admin123';
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn, "INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, 'ss', $username, $hash);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $message = "Администратор создан! Логин: <b>admin</b>, пароль: <b>admin123</b>. "
              . "Обязательно смените пароль и удалите (или переименуйте) файл admin/setup.php после первого входа.";
} else {
    $message = "Администратор уже существует. Этот файл можно удалить. Перейдите на <a href='login.php'>страницу входа</a>.";
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Настройка администратора - TrailPeak</title>
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="admin-wrap">
    <div class="admin-card">
        <h1>Настройка администратора</h1>
        <p style="color:#c4cdc8;"><?php echo $message; ?></p>
        <a class="btn-primary" href="login.php">Перейти ко входу</a>
    </div>
</div>
</body>
</html>
