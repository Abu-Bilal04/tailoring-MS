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

// Fetch payment record
$stmt = $conn->prepare("SELECT p.*, c.name AS customer_name 
                        FROM payments p 
                        JOIN orders o ON p.order_id = o.id 
                        JOIN customers c ON o.customer_id = c.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();

if (!$payment) {
    die("Payment record not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];

    $update_stmt = $conn->prepare("UPDATE payments SET amount=?, payment_date=?, payment_method=? WHERE id=?");
    $update_stmt->bind_param("dssi", $amount, $payment_date, $payment_method, $payment_id);

    if ($update_stmt->execute()) {
        $success = "Payment updated successfully!";
        // Refresh payment data
        $payment['amount'] = $amount;
        $payment['payment_date'] = $payment_date;
        $payment['payment_method'] = $payment_method;
    } else {
        $error = "Error updating payment: " . $update_stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Payment | Tailoring Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }
.navbar { background: linear-gradient(135deg, #4f46e5, #7c3aed); box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
.navbar-brand { color: #fff !important; font-weight: 600; }
.card { border-radius: 1rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08); background: #fff; padding: 2rem; margin-top: 2rem; animation: fadeInUp 0.8s ease; }
@keyframes fadeInUp { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
.btn-primary { background: #4f46e5; border: none; transition: 0.3s; }
.btn-primary:hover { background: #4338ca; transform: scale(1.03); }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark py-3">
<div class="container">
  <a class="navbar-brand" href="../dashboard.php"><i class="bi bi-cash-stack"></i> Edit Payment</a>
  <div class="ms-auto">
    <a href="list_payments.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left-circle"></i> Back</a>
  </div>
</div>
</nav>

<div class="container">
  <div class="card mx-auto col-md-6">
    <?php if (isset($success)) echo "<div class='alert alert-success text-center'>{$success}</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger text-center'>{$error}</div>"; ?>

    <h4 class="fw-bold mb-3">Edit Payment for <?php echo htmlspecialchars($payment['customer_name']); ?></h4>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Amount (₦)</label>
        <input type="number" name="amount" class="form-control" step="0.01" value="<?php echo $payment['amount']; ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Payment Date</label>
        <input type="date" name="payment_date" class="form-control" value="<?php echo $payment['payment_date']; ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Payment Method</label>
        <select name="payment_method" class="form-select" required>
          <?php
          $methods = ['Cash', 'Card', 'Bank Transfer', 'Mobile Payment'];
          foreach ($methods as $method) {
              $selected = $payment['payment_method'] === $method ? 'selected' : '';
              echo "<option value='$method' $selected>$method</option>";
          }
          ?>
        </select>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Update Payment</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
