<?php
require_once '../config.php';
require_once '../includes/admin_auth.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$place = [
    'id' => '', 'name' => '', 'country' => 'Россия', 'region' => '', 'category' => '',
    'short_description' => '', 'description' => '', 'image_url' => ''
];

if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM places WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $found = mysqli_stmt_get_result($stmt)->fetch_assoc();
    if ($found) { $place = $found; }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $id > 0 ? 'Изменить место' : 'Новое место'; ?> - TrailPeak</title>
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="admin-wrap" style="max-width:700px;">
    <div class="admin-card">
        <h1><?php echo $id > 0 ? 'Изменить место' : 'Новое место для посещения'; ?></h1>
        <form method="post" action="save_place.php" class="admin-form">
            <input type="hidden" name="id" value="<?php echo (int)$place['id']; ?>">

            <label>Название места</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($place['name']); ?>" required>

            <label>Страна</label>
            <input type="text" name="country" value="<?php echo htmlspecialchars($place['country']); ?>" required>

            <label>Регион</label>
            <input type="text" name="region" value="<?php echo htmlspecialchars($place['region']); ?>" required>

            <label>Категория (например: Водопад, Озеро, Пещера, Смотровая площадка)</label>
            <input type="text" name="category" value="<?php echo htmlspecialchars($place['category']); ?>" required>

            <label>Короткое описание (для карточки)</label>
            <input type="text" name="short_description" value="<?php echo htmlspecialchars($place['short_description']); ?>" required>

            <label>Полное описание</label>
            <textarea name="description" required><?php echo htmlspecialchars($place['description']); ?></textarea>

            <label>Ссылка на изображение (URL)</label>
            <input type="text" name="image_url" value="<?php echo htmlspecialchars($place['image_url']); ?>" required>

            <button type="submit">Сохранить</button>
        </form>
        <p style="margin-top:16px;"><a href="index.php?tab=places" style="color:var(--muted);">&larr; Назад к списку</a></p>
    </div>
</div>
</body>
</html>
