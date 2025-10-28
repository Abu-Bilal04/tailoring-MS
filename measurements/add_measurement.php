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
  $shirt_length = $_POST['shirt_length'];
  $shoulder = $_POST['shoulder'];
  $hand = $_POST['hand'];
  $width = $_POST['width'];
  $neck = $_POST['neck'];
  $trouser_length = $_POST['trouser_length'];

  $stmt = $conn->prepare("INSERT INTO measurements (customer_id, shirt_length, shoulder, hand, width, neck, trouser_length) VALUES (?, ?, ?, ?, ?, ?, ?)");
  
  if (!$stmt) {
    die("<div style='margin:20px; color:red;'>SQL Error: " . $conn->error . "</div>");
  }

  $stmt->bind_param("idddddd", $customer_id, $shirt_length, $shoulder, $hand, $width, $neck, $trouser_length);

  if ($stmt->execute()) {
    $success = "✅ Measurement added successfully!";
  } else {
    $error = "❌ Error adding measurement: " . $stmt->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Measurement | Tailoring Management System</title>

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

    .form-control {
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
      <a class="navbar-brand" href="../dashboard.php"><i class="bi bi-rulers"></i> TMS Dashboard</a>
      <div class="ms-auto">
        <a href="view_measurement.php" class="btn btn-light btn-sm">
          <i class="bi bi-arrow-left-circle"></i> Back
        </a>
      </div>
    </div>
  </nav>

  <!-- Page Header -->
  <div class="container text-center mt-4 animate__animated animate__fadeInUp">
    <h3 class="fw-bold">Add New Measurement</h3>
    <p class="text-muted">Record customer body measurements for tailoring</p>
  </div>

  <!-- Add Measurement Form -->
  <div class="container mt-4 animate__animated animate__fadeInUp">
    <div class="card p-4 col-md-8 mx-auto">
      <?php if (isset($success)): ?>
        <div class="alert alert-success text-center"><?php echo $success; ?></div>
      <?php elseif (isset($error)): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">

        <!-- Select Customer -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Select Customer</label>
          <select name="customer_id" class="form-select" required>
            <option value="">-- Choose Customer --</option>
            <?php
              $customers = $conn->query("SELECT id, name FROM customers ORDER BY name ASC");
              if ($customers->num_rows > 0) {
                while ($row = $customers->fetch_assoc()) {
                  echo "<option value='{$row['id']}'>" . htmlspecialchars($row['name']) . "</option>";
                }
              } else {
                echo "<option disabled>No customers available</option>";
              }
            ?>
          </select>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Shirt Length (R)</label>
            <input type="number" step="0.01" name="shirt_length" class="form-control" required>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Shoulder (SH)</label>
            <input type="number" step="0.01" name="shoulder" class="form-control" required>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Hand (H)</label>
            <input type="number" step="0.01" name="hand" class="form-control" required>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Width (W)</label>
            <input type="number" step="0.01" name="width" class="form-control" required>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Neck (NK)</label>
            <input type="number" step="0.01" name="neck" class="form-control" required>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Trouser Length (T)</label>
            <input type="number" step="0.01" name="trouser_length" class="form-control" required>
          </div>
        </div>

        <div class="text-center mt-3">
          <button type="submit" class="btn btn-primary px-4 py-2">
            <i class="bi bi-check-circle"></i> Save Measurement
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-center mt-5 text-muted mb-3">
    &copy; <?php echo date("Y"); ?> Tailoring Management System
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
