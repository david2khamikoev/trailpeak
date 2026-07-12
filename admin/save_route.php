<?php
require_once '../config.php';
require_once '../includes/admin_auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim($_POST['name'] ?? '');
$country = trim($_POST['country'] ?? '');
$region = trim($_POST['region'] ?? '');
$difficulty = trim($_POST['difficulty'] ?? 'Средний');
$length_km = (float)($_POST['length_km'] ?? 0);
$duration = trim($_POST['duration'] ?? '');
$season = trim($_POST['season'] ?? '');
$short_description = trim($_POST['short_description'] ?? '');
$description = trim($_POST['description'] ?? '');
$image_url = trim($_POST['image_url'] ?? '');
$is_new = isset($_POST['is_new']) ? 1 : 0;

if ($name === '' || $country === '' || $region === '' || $duration === '' || $season === '' || $short_description === '' || $description === '' || $image_url === '') {
    header('Location: route_form.php?id=' . $id . '&error=1');
    exit;
}

if ($id > 0) {
    $stmt = mysqli_prepare($conn, "UPDATE routes SET name=?, country=?, region=?, difficulty=?, length_km=?, duration=?, season=?, short_description=?, description=?, image_url=?, is_new=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'ssssdsssssii', $name, $country, $region, $difficulty, $length_km, $duration, $season, $short_description, $description, $image_url, $is_new, $id);
} else {
    $stmt = mysqli_prepare($conn, "INSERT INTO routes (name, country, region, difficulty, length_km, duration, season, short_description, description, image_url, is_new) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, 'ssssdsssssi', $name, $country, $region, $difficulty, $length_km, $duration, $season, $short_description, $description, $image_url, $is_new);
}

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php?tab=routes&saved=1');
exit;
?>
