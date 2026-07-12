<?php
/** @var array $place */
?>
<a class="card" href="/place.php?id=<?php echo (int)$place['id']; ?>">
    <div class="card-image">
        <img src="<?php echo htmlspecialchars($place['image_url']); ?>" alt="<?php echo htmlspecialchars($place['name']); ?>">
        <span class="badge-new" style="background:var(--card);border:1px solid var(--border);"><?php echo htmlspecialchars($place['category']); ?></span>
    </div>
    <div class="card-body">
        <h3><?php echo htmlspecialchars($place['name']); ?></h3>
        <div class="card-location"><?php echo htmlspecialchars($place['region']); ?>, <?php echo htmlspecialchars($place['country']); ?></div>
        <p class="desc"><?php echo htmlspecialchars($place['short_description']); ?></p>
        <span class="btn-outline">Подробнее</span>
    </div>
</a>
