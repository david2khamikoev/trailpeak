<?php
require_once '../includes/admin_auth.php';
session_unset();
session_destroy();
header('Location: login.php');
exit;
?>
