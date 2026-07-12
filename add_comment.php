<?php
require_once 'config.php';

$route_id = isset($_POST['route_id']) ? (int)$_POST['route_id'] : 0;
$author_name = isset($_POST['author_name']) ? trim($_POST['author_name']) : '';
$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';

if ($route_id <= 0 || $author_name === '' || $comment === '' || $rating < 1 || $rating > 5) {
    header('Location: /route.php?id=' . $route_id . '&status=error');
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO comments (route_id, author_name, rating, comment) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'isis', $route_id, $author_name, $rating, $comment);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: /route.php?id=' . $route_id . '&status=ok');
exit;
?>
