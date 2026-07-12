<?php
require_once '../config.php';
require_once '../includes/admin_auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?tab=places');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim($_POST['name'] ?? '');
$country = trim($_POST['country'] ?? '');
$region = trim($_POST['region'] ?? '');
$category = trim($_POST['category'] ?? '');
$short_description = trim($_POST['short_description'] ?? '');
$description = trim($_POST['description'] ?? '');
$image_url = trim($_POST['image_url'] ?? '');

if ($name === '' || $country === '' || $region === '' || $category === '' || $short_description === '' || $description === '' || $image_url === '') {
    header('Location: place_form.php?id=' . $id . '&error=1');
    exit;
}

if ($id > 0) {
    $stmt = mysqli_prepare($conn, "UPDATE places SET name=?, country=?, region=?, category=?, short_description=?, description=?, image_url=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'sssssssi', $name, $country, $region, $category, $short_description, $description, $image_url, $id);
} else {
    $stmt = mysqli_prepare($conn, "INSERT INTO places (name, country, region, category, short_description, description, image_url) VALUES (?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, 'sssssss', $name, $country, $region, $category, $short_description, $description, $image_url);
}

mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: index.php?tab=places&saved=1');
exit;
?>
