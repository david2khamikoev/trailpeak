<?php
function difficulty_class($difficulty) {
    switch ($difficulty) {
        case 'Лёгкий': return 'easy';
        case 'Средний': return 'medium';
        case 'Сложный': return 'hard';
        case 'Экстремальный': return 'extreme';
        default: return 'medium';
    }
}

function render_stars($rating) {
    $rating = round($rating);
    return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
}
?>
