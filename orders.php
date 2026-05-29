<?php
session_start();
include 'dp.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// جلب الطلبات
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders_result = $stmt->get_result();

$orders_data = [];
if ($orders_result->num_rows > 0) {
    while ($order = $orders_result->fetch_assoc()) {
        $order_id = $order['id'];
        
        // جلب تفاصيل منتجات كل طلب
        $items_sql = "SELECT oi.*, p.name, p.image 
                      FROM order_items oi 
                      JOIN products p ON oi.product_id = p.id 
                      WHERE oi.order_id = $order_id";
        $items_result = $conn->query($items_sql);
        
        $items = [];
        while ($item = $items_result->fetch_assoc()) {
            $items[] = $item;
        }
        $order['items'] = $items; // إضافة المنتجات داخل مصفوفة الطلب
        
        $orders_data[] = $order;
    }
}

include 'templates/orders_view.php';
?>
