<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../index.php");
  exit();
}

include '../includes/db.php';

// ✅ Fetch customer details
if (!isset($_GET['id'])) {
  header("Location: list_customers.php");
  exit();
}
$id = intval($_GET['id']);

$result = $conn->query("SELECT * FROM customers WHERE id = $id");
if ($result->num_rows === 0) {
  die("<div style='margin:20px; color:red; font-weight:bold;'>Customer not found.</div>");
}
$customer = $result->fetch_assoc();

// ✅ Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $phone = trim($_POST['phone']);
  $email = trim($_POST['email']);
  $address = trim($_POST['address']);

  $stmt = $conn->prepare("UPDATE customers SET name=?, phone=?, email=?, address=? WHERE id=?");
  $stmt->bind_param("ssssi", $name, $phone, $email, $address, $id);

  if ($stmt->execute()) {
    $_SESSION['success'] = "Customer updated successfully!";
    header("Location: list_customers.php");
    exit();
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
  <title>Edit Customer | Tailoring Management System</title>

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

    .btn-primary {
      background: #4f46e5;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: #4338ca;
      transform: scale(1.03);
    }

    .form-control {
      border-radius: 10px;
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
    <h3 class="fw-bold"><i class="bi bi-pencil-square"></i> Edit Customer</h3>
    <p class="text-muted">Update customer information below</p>
  </div>

  <!-- Edit Form -->
  <div class="container mt-4 animate__animated animate__fadeInUp">
    <div class="card p-4 col-md-8 mx-auto">
      <?php if (isset($error)): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Full Name</label>
          <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Phone Number</label>
          <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($customer['phone']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Email Address</label>
          <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($customer['email']); ?>">
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Address</label>
          <textarea name="address" class="form-control" rows="3"><?php echo htmlspecialchars($customer['address']); ?></textarea>
        </div>

        <div class="text-center mt-3">
          <button type="submit" class="btn btn-primary px-4 py-2">
            <i class="bi bi-check-circle"></i> Update Customer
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
