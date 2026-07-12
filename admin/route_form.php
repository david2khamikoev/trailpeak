<?php
require_once '../config.php';
require_once '../includes/admin_auth.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$route = [
    'id' => '', 'name' => '', 'country' => 'Россия', 'region' => '', 'difficulty' => 'Средний',
    'length_km' => '', 'duration' => '', 'season' => '', 'short_description' => '',
    'description' => '', 'image_url' => '', 'is_new' => 0
];

if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM routes WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $found = mysqli_stmt_get_result($stmt)->fetch_assoc();
    if ($found) { $route = $found; }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $id > 0 ? 'Изменить маршрут' : 'Новый маршрут'; ?> - TrailPeak</title>
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="admin-wrap" style="max-width:700px;">
    <div class="admin-card">
        <h1><?php echo $id > 0 ? 'Изменить маршрут' : 'Новый маршрут'; ?></h1>
        <form method="post" action="save_route.php" class="admin-form">
            <input type="hidden" name="id" value="<?php echo (int)$route['id']; ?>">

            <label>Название маршрута</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($route['name']); ?>" required>

            <label>Страна</label>
            <input type="text" name="country" value="<?php echo htmlspecialchars($route['country']); ?>" required>

            <label>Регион</label>
            <input type="text" name="region" value="<?php echo htmlspecialchars($route['region']); ?>" required>

            <label>Сложность</label>
            <select name="difficulty" required>
                <?php foreach (['Лёгкий','Средний','Сложный','Экстремальный'] as $d): ?>
                    <option value="<?php echo $d; ?>" <?php echo $route['difficulty'] === $d ? 'selected' : ''; ?>><?php echo $d; ?></option>
                <?php endforeach; ?>
            </select>

            <label>Длина маршрута (км)</label>
            <input type="number" step="0.1" name="length_km" value="<?php echo htmlspecialchars($route['length_km']); ?>" required>

            <label>Продолжительность (например: "6-8 ч" или "2-3 дня")</label>
            <input type="text" name="duration" value="<?php echo htmlspecialchars($route['duration']); ?>" required>

            <label>Лучший сезон</label>
            <input type="text" name="season" value="<?php echo htmlspecialchars($route['season']); ?>" required>

            <label>Короткое описание (для карточки)</label>
            <input type="text" name="short_description" value="<?php echo htmlspecialchars($route['short_description']); ?>" required>

            <label>Полное описание</label>
            <textarea name="description" required><?php echo htmlspecialchars($route['description']); ?></textarea>

            <label>Ссылка на изображение (URL)</label>
            <input type="text" name="image_url" value="<?php echo htmlspecialchars($route['image_url']); ?>" required>

            <div class="checkbox-row">
                <input type="checkbox" id="is_new" name="is_new" <?php echo (int)$route['is_new'] === 1 ? 'checked' : ''; ?>>
                <label for="is_new" style="margin:0;">Отметить как "Новинка"</label>
            </div>

            <button type="submit">Сохранить</button>
        </form>
        <p style="margin-top:16px;"><a href="index.php" style="color:var(--muted);">&larr; Назад к списку</a></p>
    </div>
</div>
</body>
</html>
