<?php
session_start();
include 'dp.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: manage_products.php");
    exit();
}

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
$products_data = [];
while ($row = $result->fetch_assoc()) {
    $products_data[] = $row;
}

include 'templates/manage_products_view.php';
?>
