<?php
require_once 'config.php';
require_once 'includes/helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM routes WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$route = mysqli_stmt_get_result($stmt)->fetch_assoc();

if (!$route) {
    $page_title = 'Не найдено';
    include 'includes/header.php';
    echo '<div class="container"><p class="no-results">Маршрут не найден. <a href="/index.php">Вернуться на главную</a>.</p></div>';
    include 'includes/footer.php';
    exit;
}

$page_title = $route['name'];
include 'includes/header.php';

$revStmt = mysqli_prepare($conn, "SELECT * FROM comments WHERE route_id = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($revStmt, 'i', $id);
mysqli_stmt_execute($revStmt);
$comments = mysqli_stmt_get_result($revStmt);
$commentsArr = mysqli_fetch_all($comments, MYSQLI_ASSOC);

$avgStmt = mysqli_prepare($conn, "SELECT COALESCE(AVG(rating),0) AS avg_rating, COUNT(*) AS cnt FROM comments WHERE route_id = ?");
mysqli_stmt_bind_param($avgStmt, 'i', $id);
mysqli_stmt_execute($avgStmt);
$stats = mysqli_stmt_get_result($avgStmt)->fetch_assoc();

$diffClass = difficulty_class($route['difficulty']);
?>

<div class="container">
    <a class="back-link" href="/index.php">&larr; Ко всем маршрутам</a>

    <div class="detail-hero" style="margin-top:14px;">
        <img src="<?php echo htmlspecialchars($route['image_url']); ?>" alt="<?php echo htmlspecialchars($route['name']); ?>">
    </div>

    <div class="detail-header">
        <span class="badge-difficulty badge-<?php echo $diffClass; ?>" style="position:static;display:inline-block;margin-bottom:10px;"><?php echo htmlspecialchars($route['difficulty']); ?></span>
        <h1><?php echo htmlspecialchars($route['name']); ?></h1>
        <div class="meta-row">
            <span>📍 <?php echo htmlspecialchars($route['region']); ?>, <?php echo htmlspecialchars($route['country']); ?></span>
            <span>🥾 <?php echo htmlspecialchars($route['length_km']); ?> км</span>
            <span>⏱ <?php echo htmlspecialchars($route['duration']); ?></span>
            <span>📅 Сезон: <?php echo htmlspecialchars($route['season']); ?></span>
            <?php if ((int)$stats['cnt'] > 0): ?>
                <span class="card-rating">★ <?php echo round((float)$stats['avg_rating'], 1); ?> (<?php echo (int)$stats['cnt']; ?> отзывов)</span>
            <?php endif; ?>
        </div>
        <p style="color:#c4cdc8;max-width:800px;"><?php echo nl2br(htmlspecialchars($route['description'])); ?></p>
    </div>

    <section class="comments-section">
        <h2>Комментарии и отзывы</h2>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'ok'): ?>
            <div class="alert alert-success">Спасибо! Ваш комментарий опубликован.</div>
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'error'): ?>
            <div class="alert alert-error">Пожалуйста, заполните все поля перед отправкой.</div>
        <?php endif; ?>

        <?php if (empty($commentsArr)): ?>
            <p style="color:var(--muted);">Пока нет комментариев. Будьте первым, кто поделится впечатлениями!</p>
        <?php else: ?>
            <?php foreach ($commentsArr as $c): ?>
                <div class="comment">
                    <div class="comment-header">
                        <span><?php echo htmlspecialchars($c['author_name']); ?></span>
                        <span class="stars"><?php echo render_stars($c['rating']); ?></span>
                    </div>
                    <p style="margin:0;color:#c4cdc8;"><?php echo nl2br(htmlspecialchars($c['comment'])); ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="comment-form">
            <h3>Оставить комментарий</h3>
            <form method="post" action="/add_comment.php">
                <input type="hidden" name="route_id" value="<?php echo (int)$route['id']; ?>">

                <label for="author_name">Ваше имя</label>
                <input type="text" id="author_name" name="author_name" required>

                <label for="rating">Оценка</label>
                <select id="rating" name="rating" required>
                    <option value="5">★★★★★ Отлично</option>
                    <option value="4">★★★★☆ Хорошо</option>
                    <option value="3">★★★☆☆ Средне</option>
                    <option value="2">★★☆☆☆ Плохо</option>
                    <option value="1">★☆☆☆☆ Ужасно</option>
                </select>

                <label for="comment">Комментарий</label>
                <textarea id="comment" name="comment" rows="4" required></textarea>

                <button type="submit">Отправить</button>
            </form>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
