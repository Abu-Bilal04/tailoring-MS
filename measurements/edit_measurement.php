<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../index.php");
  exit();
}

include '../includes/db.php';

// Get measurement by ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
  header("Location: list_measurements.php");
  exit();
}

$id = intval($_GET['id']);
$query = $conn->prepare("SELECT * FROM measurements WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$measurement = $result->fetch_assoc();

if (!$measurement) {
  echo "<div style='margin:20px; color:red;'>Measurement not found.</div>";
  exit();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $customer_id = $_POST['customer_id'];
  $shirt_length = $_POST['shirt_length'];
  $shoulder = $_POST['shoulder'];
  $hand = $_POST['hand'];
  $width = $_POST['width'];
  $neck = $_POST['neck'];
  $trouser_length = $_POST['trouser_length'];

  $stmt = $conn->prepare("UPDATE measurements 
                          SET customer_id=?, shirt_length=?, shoulder=?, hand=?, width=?, neck=?, trouser_length=? 
                          WHERE id=?");
  $stmt->bind_param("iddddddi", $customer_id, $shirt_length, $shoulder, $hand, $width, $neck, $trouser_length, $id);

  if ($stmt->execute()) {
    $success = "Measurement updated successfully!";
  } else {
    $error = "Error updating record: " . $stmt->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Measurement | Tailoring Management System</title>

  <!-- Bootstrap & Icons -->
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
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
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
  <nav class="navbar navbar-expand-lg navbar-dark py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="../dashboard.php">
        <i class="bi bi-rulers"></i> Edit Measurement
      </a>
      <div class="ms-auto">
        <a href="list_measurements.php" class="btn btn-light btn-sm me-2 d-flex align-items-center gap-1">
          <i class="bi bi-arrow-left-circle"></i> Back
        </a>
      </div>
    </div>
  </nav>

  <!-- Edit Form -->
  <div class="container mt-4">
    <div class="card p-4 col-md-8 mx-auto animate__animated animate__fadeInUp">
      <h4 class="fw-bold mb-3 text-center"><i class="bi bi-pencil-square"></i> Edit Measurement</h4>

      <?php if (isset($success)): ?>
        <div class="alert alert-success text-center"><?php echo $success; ?></div>
      <?php elseif (isset($error)): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <!-- Customer Selection -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Customer</label>
          <select name="customer_id" class="form-select" required>
            <option value="">-- Select Customer --</option>
            <?php
              $customers = $conn->query("SELECT id, name FROM customers ORDER BY name ASC");
              while ($cust = $customers->fetch_assoc()) {
                $selected = ($cust['id'] == $measurement['customer_id']) ? 'selected' : '';
                echo "<option value='{$cust['id']}' $selected>" . htmlspecialchars($cust['name']) . "</option>";
              }
            ?>
          </select>
        </div>

        <!-- Measurement Inputs -->
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Shirt Length (R)</label>
            <input type="number" name="shirt_length" class="form-control" step="0.01" value="<?php echo $measurement['shirt_length']; ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Shoulder (SH)</label>
            <input type="number" name="shoulder" class="form-control" step="0.01" value="<?php echo $measurement['shoulder']; ?>" required>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Hand (H)</label>
            <input type="number" name="hand" class="form-control" step="0.01" value="<?php echo $measurement['hand']; ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Shirt Width (W)</label>
            <input type="number" name="width" class="form-control" step="0.01" value="<?php echo $measurement['width']; ?>" required>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Neck (NK)</label>
            <input type="number" name="neck" class="form-control" step="0.01" value="<?php echo $measurement['neck']; ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Trouser Length (T)</label>
            <input type="number" name="trouser_length" class="form-control" step="0.01" value="<?php echo $measurement['trouser_length']; ?>" required>
          </div>
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary px-4 py-2">
            <i class="bi bi-check-circle"></i> Update Measurement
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
