<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

include '../includes/db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = trim($_POST['item_name']);
    $quantity = $_POST['quantity'];
    $unit = trim($_POST['unit']);
    $price = $_POST['price'];

    $stmt = $conn->prepare("INSERT INTO inventory (item_name, quantity, unit, price) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("sisd", $item_name, $quantity, $unit, $price);

    if ($stmt->execute()) {
        $success = "Inventory item added successfully!";
    } else {
        $error = "Error adding item: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Inventory | Tailoring Management System</title>

<!-- Bootstrap & Animate.css -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body { background-color: #f3f4f6; font-family: 'Poppins', sans-serif; }
.navbar { background: linear-gradient(135deg, #4f46e5, #7c3aed); }
.navbar-brand { color: #fff !important; font-weight: 600; }
.card { border-radius: 1rem; background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.08); padding: 2rem; animation: fadeInUp 0.8s ease; }
@keyframes fadeInUp { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
.form-control { border-radius: 10px; }
.btn-primary { background: #4f46e5; border: none; transition: all 0.3s ease; }
.btn-primary:hover { background: #4338ca; transform: scale(1.03); }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark py-3 animate__animated animate__fadeInDown">
  <div class="container">
    <a class="navbar-brand" href="../dashboard.php"><i class="bi bi-box-seam"></i> TMS Dashboard</a>
    <div class="ms-auto">
      <a href="list_inventory.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left-circle"></i> Back</a>
    </div>
  </div>
</nav>

<div class="container mt-4 animate__animated animate__fadeInUp">
  <div class="card col-md-8 mx-auto">
    <h3 class="fw-bold text-center mb-3">Add New Inventory Item</h3>

    <?php if (isset($success)): ?>
      <div class="alert alert-success text-center"><?php echo $success; ?></div>
    <?php elseif (isset($error)): ?>
      <div class="alert alert-danger text-center"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Item Name</label>
        <input type="text" name="item_name" class="form-control" placeholder="Enter item name" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Quantity</label>
        <input type="number" name="quantity" class="form-control" min="1" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Unit</label>
        <input type="text" name="unit" class="form-control" placeholder="e.g., pcs, meters" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Price per Unit (₦)</label>
        <input type="number" name="price" class="form-control" step="0.01" min="0" required>
      </div>

      <div class="text-center mt-3">
        <button type="submit" class="btn btn-primary px-4 py-2">
          <i class="bi bi-check-circle"></i> Add Item
        </button>
      </div>
    </form>
  </div>
</div>

<footer class="text-center mt-5 text-muted">
  &copy; <?php echo date("Y"); ?> Tailoring Management System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
