<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

include '../includes/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: list_orders.php?msg=error");
    exit();
}

$order_id = (int)$_GET['id'];

// Delete order
$stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);

if ($stmt->execute()) {
    header("Location: list_orders.php?msg=deleted");
} else {
    header("Location: list_orders.php?msg=error");
}
exit();
