<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

include '../includes/db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];

    $stmt = $conn->prepare("INSERT INTO payments (order_id, amount, payment_date, payment_method) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("idss", $order_id, $amount, $payment_date, $payment_method);

    if ($stmt->execute()) {
        $success = "Payment recorded successfully!";
    } else {
        $error = "Error adding payment: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Payment | Tailoring Management System</title>

  <!-- Bootstrap & Animate.css & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }
    .navbar { background: linear-gradient(135deg, #4f46e5, #7c3aed); box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
    .navbar-brand { color: #fff !important; font-weight: 600; }
    .card { border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.08); background: #fff; animation: fadeInUp 0.8s ease; }
    @keyframes fadeInUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
    .form-control, .form-select { border-radius: 10px; }
    .btn-primary { background: #4f46e5; border: none; transition: all 0.3s ease; }
    .btn-primary:hover { background: #4338ca; transform: scale(1.03); }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark py-3 animate__animated animate__fadeInDown">
    <div class="container">
      <a class="navbar-brand" href="../dashboard.php"><i class="bi bi-cash-stack"></i> Payments</a>
      <div class="ms-auto">
        <a href="../dashboard.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left-circle"></i> Back</a>
      </div>
    </div>
  </nav>

  <!-- Page Header -->
  <div class="container text-center mt-4 animate__animated animate__fadeInUp">
    <h3 class="fw-bold">Record Payment</h3>
    <p class="text-muted">Add a payment for a customer’s order</p>
  </div>

  <!-- Add Payment Form -->
  <div class="container mt-4 animate__animated animate__fadeInUp">
    <div class="card p-4 col-md-8 mx-auto">
      <?php if(isset($success)): ?>
        <div class="alert alert-success text-center"><?php echo $success; ?></div>
      <?php elseif(isset($error)): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Select Order</label>
          <select name="order_id" class="form-select" required>
            <option value="">-- Choose Order --</option>
            <?php
              $orders = $conn->query("SELECT o.id, c.name AS customer_name, o.style FROM orders o JOIN customers c ON o.customer_id = c.id ORDER BY o.id DESC");
              if($orders && $orders->num_rows > 0) {
                while($row = $orders->fetch_assoc()) {
                  echo "<option value='{$row['id']}'>Order #{$row['id']} - {$row['customer_name']} ({$row['style']})</option>";
                }
              } else {
                echo "<option disabled>No orders found</option>";
              }
            ?>
          </select>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Amount (₦)</label>
            <input type="number" name="amount" class="form-control" step="0.01" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Payment Date</label>
            <input type="date" name="payment_date" class="form-control" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Payment Method</label>
          <select name="payment_method" class="form-select" required>
            <option value="">-- Select Method --</option>
            <option value="Cash">Cash</option>
            <option value="Card">Card</option>
            <option value="Bank Transfer">Bank Transfer</option>
          </select>
        </div>

        <div class="text-center mt-3">
          <button type="submit" class="btn btn-primary px-4 py-2">
            <i class="bi bi-check-circle"></i> Record Payment
          </button>
        </div>
      </form>
    </div>
  </div>

  <footer class="text-center mt-5 text-muted mb-3">
    &copy; <?php echo date("Y"); ?> Tailoring Management System
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
