<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../index.php");
  exit();
}

include '../includes/db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $customer_id = $_POST['customer_id'];
  $style = $_POST['style'];
  $price = $_POST['price'];
  $collection_date = $_POST['collection_date'];
  $status = 'Pending';

  // ✅ Safe SQL with backticks
  $stmt = $conn->prepare("INSERT INTO `orders` (customer_id, style, price, collection_date, status) VALUES (?, ?, ?, ?, ?)");

  // Check if prepare failed
  if (!$stmt) {
    die("<div style='margin:20px; color:red; font-weight:bold;'>SQL Error: " . $conn->error . "</div>");
  }

  $stmt->bind_param("isdss", $customer_id, $style, $price, $collection_date, $status);

  if ($stmt->execute()) {
    $success = "✅ Order added successfully!";
  } else {
    $error = "❌ Error adding order: " . $stmt->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Order | Tailoring Management System</title>

  <!-- Bootstrap & Animate.css -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #f3f4f6;
      font-family: 'Poppins', sans-serif;
    }

    .navbar {
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
    }

    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      background: #fff;
      animation: fadeInUp 0.8s ease;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .form-control, .form-select {
      border-radius: 10px;
    }

    .btn-primary {
      background: #4f46e5;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: #4338ca;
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
        <a href="../dashboard.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left-circle"></i> Back</a>
      </div>
    </div>
  </nav>

  <!-- Page Header -->
  <div class="container text-center mt-4 animate__animated animate__fadeInUp">
    <h3 class="fw-bold">Add New Order</h3>
    <p class="text-muted">Record a customer’s tailoring order</p>
  </div>

  <!-- Add Order Form -->
  <div class="container mt-4 animate__animated animate__fadeInUp">
    <div class="card p-4 col-md-8 mx-auto">
      <?php if (isset($success)): ?>
        <div class="alert alert-success text-center"><?php echo $success; ?></div>
      <?php elseif (isset($error)): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <!-- Customer Dropdown -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Select Customer</label>
          <select name="customer_id" class="form-select" required>
            <option value="">-- Choose Customer --</option>
            <?php
              $result = $conn->query("SELECT id, name FROM customers ORDER BY name ASC");
              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo "<option value='{$row['id']}'>" . htmlspecialchars($row['name']) . "</option>";
                }
              } else {
                echo "<option disabled>No customers found</option>";
              }
            ?>
          </select>
        </div>

        <!-- Style -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Style Description</label>
          <textarea name="style" class="form-control" rows="3" placeholder="Describe the style or design..." required></textarea>
        </div>

        <!-- Price and Collection Date -->
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Price (₦)</label>
            <input type="number" name="price" class="form-control" step="0.01" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Collection Date</label>
            <input type="date" name="collection_date" class="form-control" required>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center mt-3">
          <button type="submit" class="btn btn-primary px-4 py-2">
            <i class="bi bi-check-circle"></i> Add Order
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-center mt-5 text-muted mb-3">
    &copy; <?php echo date("Y"); ?> Tailoring Management System
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
