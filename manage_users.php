<?php
session_start();
include 'dp.php';

// التحقق من صلاحية المدير
if (!isset($_SESSION['admin_id'])) {
  header("Location: login.php");
  exit();
}

// معالجة طلب الحذف
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: manage_users.php");
    exit();
}

// جلب البيانات لعرضها
$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin';

$result = $conn->query("SELECT id, name, email, created_at FROM users ORDER BY created_at DESC");

// تحويل النتائج لمصفوفة ليسهل استخدامها في القالب
$users_data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users_data[] = $row;
    }
}

// استدعاء ملف التصميم (HTML)
include 'templates/manage_users_view.php';
?>
