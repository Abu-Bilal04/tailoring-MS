<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../index.php");
  exit();
}

include '../includes/db.php';

// ✅ Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header("Location: list_customers.php");
  exit();
}
$id = intval($_GET['id']);

// ✅ Fetch customer data
$stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
  die("<div style='margin:20px; color:red; font-weight:bold;'>Customer not found.</div>");
}
$customer = $result->fetch_assoc();

// ✅ Handle confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
  $delete = $conn->prepare("DELETE FROM customers WHERE id = ?");
  $delete->bind_param("i", $id);

  if ($delete->execute()) {
    $_SESSION['success'] = "Customer deleted successfully!";
    header("Location: list_customers.php");
    exit();
  } else {
    $error = "Error deleting customer: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Customer | Tailoring Management System</title>

  <!-- Bootstrap & Animate.css -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #f3f4f6;
      font-family: 'Poppins', sans-serif;
      color: #333;
    }

    .navbar {
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
    }

    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      background: #fff;
      animation: fadeInUp 0.8s ease;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .btn-danger {
      background: #dc2626;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-danger:hover {
      background: #b91c1c;
      transform: scale(1.03);
    }

    .btn-secondary:hover {
      transform: scale(1.03);
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark py-3 animate__animated animate__fadeInDown">
    <div class="container">
      <a class="navbar-brand" href="../dashboard.php"><i class="bi bi-scissors"></i> TMS Dashboard</a>
      <div class="ms-auto">
        <a href="list_customers.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left-circle"></i> Back</a>
      </div>
    </div>
  </nav>

  <!-- Header -->
  <div class="container text-center mt-4 animate__animated animate__fadeInUp">
    <h3 class="fw-bold text-danger"><i class="bi bi-trash3-fill"></i> Delete Customer</h3>
    <p class="text-muted">Are you sure you want to delete this customer?</p>
  </div>

  <!-- Confirmation Card -->
  <div class="container mt-4 animate__animated animate__fadeInUp">
    <div class="card p-4 col-md-6 mx-auto text-center">
      <?php if (isset($error)): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
      <?php endif; ?>

      <h5 class="fw-semibold mb-3"><?php echo htmlspecialchars($customer['name']); ?></h5>
      <p class="text-muted mb-1"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($customer['phone']); ?></p>
      <?php if ($customer['email']): ?>
        <p class="text-muted mb-1"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($customer['email']); ?></p>
      <?php endif; ?>
      <?php if ($customer['address']): ?>
        <p class="text-muted"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($customer['address']); ?></p>
      <?php endif; ?>

      <form method="POST" class="mt-4">
        <button type="submit" name="confirm_delete" class="btn btn-danger px-4 py-2 me-2">
          <i class="bi bi-trash3"></i> Yes, Delete
        </button>
        <a href="list_customers.php" class="btn btn-secondary px-4 py-2">
          <i class="bi bi-x-circle"></i> Cancel
        </a>
      </form>
    </div>
  </div>

  <footer class="text-center mt-5 text-muted mb-3">
    &copy; <?php echo date("Y"); ?> Tailoring Management System
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
