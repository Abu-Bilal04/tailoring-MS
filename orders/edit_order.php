<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../index.php");
  exit();
}

include '../includes/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid order ID.");
}

$order_id = (int)$_GET['id'];

// Fetch the order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    die("Order not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_POST['customer_id'];
    $style = $_POST['style'];
    $price = $_POST['price'];
    $collection_date = $_POST['collection_date'];
    $status = $_POST['status'];

    $update = $conn->prepare("UPDATE orders SET customer_id=?, style=?, price=?, collection_date=?, status=? WHERE id=?");
    $update->bind_param("isdssi", $customer_id, $style, $price, $collection_date, $status, $order_id);

    if ($update->execute()) {
        header("Location: list_orders.php?msg=updated");
        exit();
    } else {
        $error = "Error updating order: " . $update->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Order | Tailoring Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body { background-color: #f3f4f6; font-family: 'Poppins', sans-serif; }
    .navbar { background: linear-gradient(135deg, #4f46e5, #7c3aed); }
    .navbar-brand { color: #fff !important; font-weight: 600; }
    .card { border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); padding: 2rem; margin-top: 2rem; background: #fff; }
    .btn-primary { background: #4f46e5; border: none; }
    .btn-primary:hover { background: #4338ca; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark py-3">
  <div class="container">
    <a class="navbar-brand" href="../dashboard.php"><i class="bi bi-receipt"></i> Edit Order</a>
    <div class="ms-auto">
      <a href="list_orders.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left-circle"></i> Back</a>
    </div>
  </div>
</nav>

<div class="container">
  <div class="card mx-auto col-md-8 animate__animated animate__fadeInUp">
    <?php if(isset($error)): ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <h4 class="fw-bold mb-3">Edit Order</h4>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Customer</label>
        <select name="customer_id" class="form-select" required>
          <option value="">-- Select Customer --</option>
          <?php
            $customers = $conn->query("SELECT id, name FROM customers ORDER BY name ASC");
            while($c = $customers->fetch_assoc()){
                $selected = ($c['id'] == $order['customer_id']) ? "selected" : "";
                echo "<option value='{$c['id']}' {$selected}>".htmlspecialchars($c['name'])."</option>";
            }
          ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Style Description</label>
        <textarea name="style" class="form-control" rows="3" required><?php echo htmlspecialchars($order['style']); ?></textarea>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Price (₦)</label>
          <input type="number" name="price" class="form-control" step="0.01" value="<?php echo $order['price']; ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Collection Date</label>
          <input type="date" name="collection_date" class="form-control" value="<?php echo $order['collection_date']; ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
          <?php
            $statuses = ['Pending','Completed','Cancelled'];
            foreach($statuses as $s){
                $sel = ($s == $order['status']) ? "selected" : "";
                echo "<option value='{$s}' {$sel}>{$s}</option>";
            }
          ?>
        </select>
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle"></i> Update Order</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
