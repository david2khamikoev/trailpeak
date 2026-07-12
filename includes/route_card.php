<?php
/** @var array $route */
$diffClass = difficulty_class($route['difficulty']);
$avg = round((float)$route['avg_rating'], 1);
$count = (int)$route['review_count'];
?>
<a class="card" href="/route.php?id=<?php echo (int)$route['id']; ?>">
    <div class="card-image">
        <img src="<?php echo htmlspecialchars($route['image_url']); ?>" alt="<?php echo htmlspecialchars($route['name']); ?>">
        <?php if (!empty($route['is_new'])): ?>
            <span class="badge-new">Новинка</span>
        <?php else: ?>
            <span class="badge-difficulty badge-<?php echo $diffClass; ?>"><?php echo htmlspecialchars($route['difficulty']); ?></span>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <h3><?php echo htmlspecialchars($route['name']); ?></h3>
        <div class="card-location"><?php echo htmlspecialchars($route['region']); ?>, <?php echo htmlspecialchars($route['country']); ?></div>
        <div class="card-stats">
            <span>🥾 <?php echo htmlspecialchars($route['length_km']); ?> км</span>
            <span>⏱ <?php echo htmlspecialchars($route['duration']); ?></span>
            <?php if ($count > 0): ?>
                <span class="card-rating">★ <?php echo $avg; ?> (<?php echo $count; ?>)</span>
            <?php else: ?>
                <span>Пока нет отзывов</span>
            <?php endif; ?>
        </div>
        <p class="desc"><?php echo htmlspecialchars($route['short_description']); ?></p>
        <span class="btn-outline">Подробнее</span>
    </div>
</a>
