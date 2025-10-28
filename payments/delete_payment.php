<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

include '../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: list_payments.php");
    exit();
}

$payment_id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM payments WHERE id=?");
$stmt->bind_param("i", $payment_id);

if ($stmt->execute()) {
    header("Location: list_payments.php?msg=deleted");
} else {
    die("Error deleting payment: " . $stmt->error);
}
