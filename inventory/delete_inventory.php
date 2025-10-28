<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

include '../includes/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize input

    // Prepare and execute deletion
    $stmt = $conn->prepare("DELETE FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirect back to inventory list with success message
        header("Location: list_inventory.php?msg=deleted");
        exit();
    } else {
        die("Error deleting record: " . $stmt->error);
    }
} else {
    header("Location: list_inventory.php");
    exit();
}
?>
