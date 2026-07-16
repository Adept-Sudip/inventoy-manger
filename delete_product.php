<?php
require_once 'includes/config.php';
require_once 'includes/auth_check.php';
require_once 'includes/owner_only.php';

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: view_products.php");
exit();
?>
