<?php
require_once 'config.php';
$page_title = 'Места для посещения';
include 'includes/header.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$sql = "SELECT * FROM places WHERE 1=1";
$params = [];
$types = '';

if ($q !== '') {
    $sql .= " AND (name LIKE ? OR region LIKE ? OR country LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'sss';
}
if ($category !== '' && $category !== 'Все') {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= 's';
}
$sql .= " ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$categories = mysqli_query($conn, "SELECT DISTINCT category FROM places ORDER BY category ASC");
?>

<div class="container" style="padding-top:40px;">
    <div class="section-head">
        <h2>Места для посещения</h2>
    </div>

    <form class="search-bar" method="get" action="/places.php" style="margin-bottom:24px;">
        <input type="text" name="q" placeholder="Поиск по названию или региону..." value="<?php echo htmlspecialchars($q); ?>">
        <select name="category">
            <option value="Все">Все категории</option>
            <?php while ($row = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo htmlspecialchars($row['category']); ?>" <?php echo $category === $row['category'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($row['category']); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit">Найти</button>
    </form>

    <div class="grid">
        <?php if (mysqli_num_rows($result) === 0): ?>
            <p class="no-results">Ничего не найдено.</p>
        <?php else: ?>
            <?php while ($place = mysqli_fetch_assoc($result)): ?>
                <?php include 'includes/place_card.php'; ?>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
