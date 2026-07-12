<?php
require_once '../config.php';
require_once '../includes/admin_auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT * FROM admin_users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $admin = mysqli_stmt_get_result($stmt)->fetch_assoc();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Вход в админ-панель - TrailPeak</title>
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="admin-wrap">
    <div class="admin-card">
        <h1>🏔 Вход в админ-панель</h1>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <p style="color:var(--muted);font-size:0.85rem;">Если это первый запуск, откройте сначала <a href="setup.php" style="color:var(--green);">setup.php</a>, чтобы создать администратора (admin / admin123).</p>
        <form method="post" class="admin-form">
            <label for="username">Логин</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Войти</button>
        </form>
        <p style="margin-top:20px;"><a href="/index.php" style="color:var(--muted);">&larr; Вернуться на сайт</a></p>
    </div>
</div>
</body>
</html>
