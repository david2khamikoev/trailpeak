<?php
require_once 'config.php';
require_once 'includes/helpers.php';
$page_title = 'Главная';
include 'includes/header.php';

// ---- Параметры фильтрации и поиска ----
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$difficulty = isset($_GET['difficulty']) ? trim($_GET['difficulty']) : 'Все';
$country = isset($_GET['country']) ? trim($_GET['country']) : '';
$region = isset($_GET['region']) ? trim($_GET['region']) : '';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'popular';

$filtersActive = ($q !== '' || $difficulty !== 'Все' || $country !== '' || $region !== '');

// Базовый запрос: маршруты + средний рейтинг + число отзывов
$sql = "SELECT r.*, COALESCE(AVG(c.rating),0) AS avg_rating, COUNT(c.id) AS review_count
        FROM routes r
        LEFT JOIN comments c ON c.route_id = r.id
        WHERE 1=1";
$params = [];
$types = '';

if ($q !== '') {
    $sql .= " AND (r.name LIKE ? OR r.region LIKE ? OR r.country LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'sss';
}
if ($difficulty !== 'Все' && $difficulty !== '') {
    $sql .= " AND r.difficulty = ?";
    $params[] = $difficulty;
    $types .= 's';
}
if ($country !== '') {
    $sql .= " AND r.country = ?";
    $params[] = $country;
    $types .= 's';
}
if ($region !== '') {
    $sql .= " AND r.region = ?";
    $params[] = $region;
    $types .= 's';
}

$sql .= " GROUP BY r.id";

switch ($sort) {
    case 'name': $sql .= " ORDER BY r.name ASC"; break;
    case 'length': $sql .= " ORDER BY r.length_km ASC"; break;
    case 'new': $sql .= " ORDER BY r.created_at DESC"; break;
    default: $sql .= " ORDER BY avg_rating DESC"; break;
}

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$allRoutes = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

// Списки для выпадающих фильтров
$countries = mysqli_query($conn, "SELECT DISTINCT country FROM routes ORDER BY country ASC");
$regions = mysqli_query($conn, "SELECT DISTINCT region FROM routes ORDER BY region ASC");
?>

<section class="hero">
    <div class="container hero-inner">
        <h1>Открой мир гор<br>с нами</h1>
        <p>Лучшие маршруты, проверенные путешественниками</p>

        <form class="search-bar" method="get" action="/index.php">
            <input type="text" name="q" placeholder="Куда вы хотите отправиться?" value="<?php echo htmlspecialchars($q); ?>">
            <select name="difficulty">
                <option value="Все">Сложность</option>
                <option value="Лёгкий" <?php echo $difficulty === 'Лёгкий' ? 'selected' : ''; ?>>Лёгкий</option>
                <option value="Средний" <?php echo $difficulty === 'Средний' ? 'selected' : ''; ?>>Средний</option>
                <option value="Сложный" <?php echo $difficulty === 'Сложный' ? 'selected' : ''; ?>>Сложный</option>
                <option value="Экстремальный" <?php echo $difficulty === 'Экстремальный' ? 'selected' : ''; ?>>Экстремальный</option>
            </select>
            <select name="country">
                <option value="">Страна</option>
                <?php while ($row = mysqli_fetch_assoc($countries)): ?>
                    <option value="<?php echo htmlspecialchars($row['country']); ?>" <?php echo $country === $row['country'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($row['country']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <select name="region">
                <option value="">Регион</option>
                <?php while ($row = mysqli_fetch_assoc($regions)): ?>
                    <option value="<?php echo htmlspecialchars($row['region']); ?>" <?php echo $region === $row['region'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($row['region']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Найти маршрут</button>
        </form>
    </div>
</section>

<div class="container">
    <div class="chips-row">
        <a href="?<?php echo http_build_query(array_merge($_GET, ['difficulty' => 'Все'])); ?>" class="chip <?php echo $difficulty === 'Все' ? 'active' : ''; ?>">Все маршруты</a>
        <a href="?<?php echo http_build_query(array_merge($_GET, ['difficulty' => 'Лёгкий'])); ?>" class="chip <?php echo $difficulty === 'Лёгкий' ? 'active' : ''; ?>"><span class="dot dot-easy"></span> Лёгкий</a>
        <a href="?<?php echo http_build_query(array_merge($_GET, ['difficulty' => 'Средний'])); ?>" class="chip <?php echo $difficulty === 'Средний' ? 'active' : ''; ?>"><span class="dot dot-medium"></span> Средний</a>
        <a href="?<?php echo http_build_query(array_merge($_GET, ['difficulty' => 'Сложный'])); ?>" class="chip <?php echo $difficulty === 'Сложный' ? 'active' : ''; ?>"><span class="dot dot-hard"></span> Сложный</a>
        <a href="?<?php echo http_build_query(array_merge($_GET, ['difficulty' => 'Экстремальный'])); ?>" class="chip <?php echo $difficulty === 'Экстремальный' ? 'active' : ''; ?>"><span class="dot dot-extreme"></span> Экстремальный</a>

        <form method="get" action="/index.php" style="margin-left:auto;display:flex;gap:8px;align-items:center;">
            <?php foreach (['q'=>$q,'difficulty'=>$difficulty,'country'=>$country,'region'=>$region] as $k=>$v): ?>
                <input type="hidden" name="<?php echo $k; ?>" value="<?php echo htmlspecialchars($v); ?>">
            <?php endforeach; ?>
            <select name="sort" onchange="this.form.submit()" style="background:var(--card);border:1px solid var(--border);color:var(--text);padding:8px 14px;border-radius:20px;">
                <option value="popular" <?php echo $sort==='popular'?'selected':''; ?>>По популярности</option>
                <option value="new" <?php echo $sort==='new'?'selected':''; ?>>Сначала новые</option>
                <option value="name" <?php echo $sort==='name'?'selected':''; ?>>По названию</option>
                <option value="length" <?php echo $sort==='length'?'selected':''; ?>>По длине маршрута</option>
            </select>
        </form>
    </div>

    <?php if ($filtersActive): ?>
        <div class="section-head">
            <h2>Результаты поиска (<?php echo count($allRoutes); ?>)</h2>
            <a href="/index.php">Сбросить фильтры</a>
        </div>
        <div class="grid">
            <?php if (empty($allRoutes)): ?>
                <p class="no-results">Ничего не найдено. Попробуйте изменить параметры поиска.</p>
            <?php else: ?>
                <?php foreach ($allRoutes as $route): include 'includes/route_card.php'; endforeach; ?>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <?php
        $popular = array_slice($allRoutes, 0, 4);
        $newest = array_values(array_filter($allRoutes, fn($r) => (int)$r['is_new'] === 1));
        $newest = array_slice($newest, 0, 4);
        ?>
        <div class="section-head">
            <h2>Популярные маршруты</h2>
        </div>
        <div class="grid">
            <?php foreach ($popular as $route): include 'includes/route_card.php'; endforeach; ?>
        </div>

        <?php if (!empty($newest)): ?>
            <div class="section-head">
                <h2>Новые маршруты</h2>
            </div>
            <div class="grid">
                <?php foreach ($newest as $route): include 'includes/route_card.php'; endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <section id="about" style="margin: 30px 0 60px;">
        <h2>О проекте</h2>
        <p style="color:#c4cdc8;max-width:700px;">TrailPeak — учебный сайт о горных маршрутах России. Все маршруты и места хранятся в базе данных MySQL и управляются через админ-панель. Оставляйте отзывы под маршрутами, чтобы помочь другим туристам!</p>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
