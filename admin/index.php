<?php
require_once '../config.php';
require_once '../includes/admin_auth.php';
require_once '../includes/helpers.php';
require_admin();

$tab = isset($_GET['tab']) && $_GET['tab'] === 'places' ? 'places' : 'routes';

if ($tab === 'routes') {
    $routes = mysqli_query($conn, "SELECT r.*, COALESCE(AVG(c.rating),0) AS avg_rating, COUNT(c.id) AS review_count
                                    FROM routes r LEFT JOIN comments c ON c.route_id = r.id
                                    GROUP BY r.id ORDER BY r.created_at DESC");
} else {
    $places = mysqli_query($conn, "SELECT * FROM places ORDER BY created_at DESC");
}

$diffColor = ['Лёгкий' => 'var(--green)', 'Средний' => 'var(--yellow)', 'Сложный' => 'var(--orange)', 'Экстремальный' => 'var(--red)'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Админ-панель - TrailPeak</title>
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="/index.php" class="logo">TrailPeak · Админ</a>
        <nav class="main-nav">
            <span style="color:var(--muted);">Здравствуйте, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
        </nav>
        <a href="logout.php" class="logout-link">Выйти →</a>
    </div>
</header>

<div class="container">
    <div class="admin-header">
        <h1 style="margin:0;">Управление контентом</h1>
        <a class="btn-primary" style="margin-top:0;" href="<?php echo $tab === 'routes' ? 'route_form.php' : 'place_form.php'; ?>">
            + Добавить <?php echo $tab === 'routes' ? 'маршрут' : 'место'; ?>
        </a>
    </div>

    <div class="admin-tabs">
        <a href="?tab=routes" class="<?php echo $tab === 'routes' ? 'active' : ''; ?>">Маршруты</a>
        <a href="?tab=places" class="<?php echo $tab === 'places' ? 'active' : ''; ?>">Места для посещения</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Запись успешно удалена.</div>
    <?php endif; ?>
    <?php if (isset($_GET['saved'])): ?>
        <div class="alert alert-success">Изменения сохранены.</div>
    <?php endif; ?>

    <?php if ($tab === 'routes'): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Регион</th>
                    <th>Сложность</th>
                    <th>Длина</th>
                    <th>Рейтинг</th>
                    <th>Новинка</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = mysqli_fetch_assoc($routes)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['name']); ?></td>
                        <td><?php echo htmlspecialchars($r['region']); ?></td>
                        <td><span class="small-badge" style="background:<?php echo $diffColor[$r['difficulty']] ?? '#666'; ?>;"><?php echo htmlspecialchars($r['difficulty']); ?></span></td>
                        <td><?php echo htmlspecialchars($r['length_km']); ?> км</td>
                        <td><?php echo (int)$r['review_count'] > 0 ? '★ ' . round((float)$r['avg_rating'],1) . ' (' . (int)$r['review_count'] . ')' : '—'; ?></td>
                        <td><?php echo (int)$r['is_new'] === 1 ? 'Да' : 'Нет'; ?></td>
                        <td class="admin-actions">
                            <a class="link-edit" href="route_form.php?id=<?php echo (int)$r['id']; ?>">Изменить</a>
                            <a class="link-delete" href="delete_route.php?id=<?php echo (int)$r['id']; ?>" onclick="return confirm('Удалить этот маршрут? Все комментарии к нему тоже будут удалены.');">Удалить</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Регион</th>
                    <th>Категория</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = mysqli_fetch_assoc($places)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo htmlspecialchars($p['region']); ?></td>
                        <td><?php echo htmlspecialchars($p['category']); ?></td>
                        <td class="admin-actions">
                            <a class="link-edit" href="place_form.php?id=<?php echo (int)$p['id']; ?>">Изменить</a>
                            <a class="link-delete" href="delete_place.php?id=<?php echo (int)$p['id']; ?>" onclick="return confirm('Удалить это место?');">Удалить</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
