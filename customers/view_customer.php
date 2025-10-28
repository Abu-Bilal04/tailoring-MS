<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../index.php");
  exit();
}

include '../includes/db.php';

// Get customer ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
  header("Location: list_customers.php");
  exit();
}

$customer_id = intval($_GET['id']);

// Fetch customer details
$cust_sql = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$cust_sql->bind_param("i", $customer_id);
$cust_sql->execute();
$customer = $cust_sql->get_result()->fetch_assoc();

if (!$customer) {
  die("<div style='margin:40px; font-weight:bold; color:red;'>Customer not found.</div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Details | Tailoring Management System</title>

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
    }

    .info-label {
      font-weight: 600;
      color: #555;
    }

    .table th {
      background-color: #f3f4f6;
    }

    .btn-outline-primary {
      border-radius: 8px;
    }

    footer {
      text-align: center;
      padding: 1rem;
      font-size: 0.9rem;
      color: #777;
      margin-top: 3rem;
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
    <h3 class="fw-bold"><i class="bi bi-person-circle"></i> Customer Details</h3>
    <p class="text-muted">View customer info, measurements, and orders</p>
  </div>

  <!-- Customer Info -->
  <div class="container mt-4 animate__animated animate__fadeInUp">
    <div class="card p-4 col-md-8 mx-auto">
      <h5 class="fw-semibold mb-3"><i class="bi bi-person-lines-fill"></i> Personal Information</h5>
      <div class="row mb-2">
        <div class="col-md-6"><span class="info-label">Name:</span> <?php echo htmlspecialchars($customer['name']); ?></div>
        <div class="col-md-6"><span class="info-label">Phone:</span> <?php echo htmlspecialchars($customer['phone']); ?></div>
      </div>
      <div class="row mb-2">
        <div class="col-md-6"><span class="info-label">Email:</span> <?php echo htmlspecialchars($customer['email'] ?? '—'); ?></div>
        <div class="col-md-6"><span class="info-label">Address:</span> <?php echo htmlspecialchars($customer['address'] ?? '—'); ?></div>
      </div>
      <div><span class="info-label">Created:</span> <?php echo date('d M, Y', strtotime($customer['created_at'])); ?></div>
    </div>
  </div>

  <!-- Measurements -->
  <div class="container mt-5 animate__animated animate__fadeInUp">
    <div class="card p-4">
      <h5 class="fw-semibold mb-3"><i class="bi bi-rulers"></i> Measurements</h5>
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead>
            <tr>
              <th>Type</th>
              <th>Value</th>
              <th>Date Added</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $m_result = $conn->query("SELECT * FROM measurements WHERE customer_id = $customer_id ORDER BY created_at DESC");
              if ($m_result && $m_result->num_rows > 0) {
                while ($m = $m_result->fetch_assoc()) {
                  echo "<tr>
                          <td>" . htmlspecialchars($m['measurement_type']) . "</td>
                          <td>" . htmlspecialchars($m['measurement_value']) . "</td>
                          <td>" . date('d M, Y', strtotime($m['created_at'])) . "</td>
                        </tr>";
                }
              } else {
                echo "<tr><td colspan='3' class='text-center text-muted'>No measurements found.</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Orders -->
  <div class="container mt-5 animate__animated animate__fadeInUp">
    <div class="card p-4">
      <h5 class="fw-semibold mb-3"><i class="bi bi-receipt"></i> Orders</h5>
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead>
            <tr>
              <th>Style</th>
              <th>Price (₦)</th>
              <th>Status</th>
              <th>Collection Date</th>
              <th>Created</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $o_result = $conn->query("SELECT * FROM orders WHERE customer_id = $customer_id ORDER BY created_at DESC");
              if ($o_result && $o_result->num_rows > 0) {
                while ($o = $o_result->fetch_assoc()) {
                  $badge_class = match(strtolower($o['status'])) {
                    'completed' => 'success',
                    'in progress' => 'warning',
                    default => 'secondary'
                  };
                  echo "<tr>
                          <td>" . htmlspecialchars($o['style']) . "</td>
                          <td>" . number_format($o['price'], 2) . "</td>
                          <td><span class='badge bg-$badge_class'>" . htmlspecialchars($o['status']) . "</span></td>
                          <td>" . date('d M, Y', strtotime($o['collection_date'])) . "</td>
                          <td>" . date('d M, Y', strtotime($o['created_at'])) . "</td>
                        </tr>";
                }
              } else {
                echo "<tr><td colspan='5' class='text-center text-muted'>No orders found.</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <footer>
    &copy; <?php echo date("Y"); ?> Tailoring Management System. All rights reserved.
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
