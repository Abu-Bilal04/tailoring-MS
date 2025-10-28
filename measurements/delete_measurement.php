<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../index.php");
  exit();
}

include '../includes/db.php';

// Check if ID is passed
if (!isset($_GET['id']) || empty($_GET['id'])) {
  header("Location: list_measurements.php?msg=invalid");
  exit();
}

$id = intval($_GET['id']);

// Prepare delete query
$stmt = $conn->prepare("DELETE FROM measurements WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
  header("Location: list_measurements.php?msg=deleted");
  exit();
} else {
  header("Location: list_measurements.php?msg=error");
  exit();
}
