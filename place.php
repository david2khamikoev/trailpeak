<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM places WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$place = mysqli_stmt_get_result($stmt)->fetch_assoc();

if (!$place) {
    $page_title = 'Не найдено';
    include 'includes/header.php';
    echo '<div class="container"><p class="no-results">Место не найдено. <a href="/places.php">Вернуться к списку</a>.</p></div>';
    include 'includes/footer.php';
    exit;
}

$page_title = $place['name'];
include 'includes/header.php';
?>

<div class="container">
    <a class="back-link" href="/places.php">&larr; Ко всем местам</a>

    <div class="detail-hero" style="margin-top:14px;">
        <img src="<?php echo htmlspecialchars($place['image_url']); ?>" alt="<?php echo htmlspecialchars($place['name']); ?>">
    </div>

    <div class="detail-header">
        <span class="category-badge"><?php echo htmlspecialchars($place['category']); ?></span>
        <h1><?php echo htmlspecialchars($place['name']); ?></h1>
        <div class="meta-row">
            <span>📍 <?php echo htmlspecialchars($place['region']); ?>, <?php echo htmlspecialchars($place['country']); ?></span>
        </div>
        <p style="color:#c4cdc8;max-width:800px;"><?php echo nl2br(htmlspecialchars($place['description'])); ?></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
