<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../index.php");
  exit();
}

include '../includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders | Tailoring Management System</title>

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
      box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
    }

    .table-container {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      padding: 2rem;
      margin-top: 2rem;
      animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    table th {
      background-color: #4f46e5;
      color: white;
    }

    .badge-status {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.85rem;
    }

    .badge-pending { background: #fbbf24; color: #fff; }
    .badge-completed { background: #10b981; color: #fff; }
    .badge-cancelled { background: #ef4444; color: #fff; }

    .btn-action {
      border-radius: 8px;
      transition: all 0.3s;
    }

    .btn-action:hover {
      transform: scale(1.05);
    }

    .search-bar {
      max-width: 300px;
      border-radius: 10px;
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
  <nav class="navbar navbar-expand-lg navbar-dark py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="../dashboard.php">
        <i class="bi bi-receipt"></i> Orders
      </a>
      <div class="ms-auto d-flex align-items-center">
        <a href="../dashboard.php" class="btn btn-light btn-sm me-2 d-flex align-items-center gap-1">
          <i class="bi bi-house-door"></i> Dashboard
        </a>
        <a href="../logout.php" class="btn btn-danger btn-sm d-flex align-items-center gap-1">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </div>
    </div>
  </nav>

  <!-- Orders Table -->
  <div class="container table-container animate__animated animate__fadeInUp">

    <!-- Notification Alerts -->
    <?php if (isset($_GET['msg'])): ?>
      <?php if ($_GET['msg'] === 'added'): ?>
        <div class="alert alert-success text-center animate__animated animate__fadeInDown">
          <i class="bi bi-check-circle"></i> Order added successfully!
        </div>
      <?php elseif ($_GET['msg'] === 'updated'): ?>
        <div class="alert alert-info text-center animate__animated animate__fadeInDown">
          <i class="bi bi-pencil-square"></i> Order updated successfully!
        </div>
      <?php elseif ($_GET['msg'] === 'deleted'): ?>
        <div class="alert alert-danger text-center animate__animated animate__fadeInDown">
          <i class="bi bi-trash"></i> Order deleted successfully!
        </div>
      <?php elseif ($_GET['msg'] === 'error'): ?>
        <div class="alert alert-warning text-center animate__animated animate__fadeInDown">
          <i class="bi bi-exclamation-triangle"></i> An error occurred. Please try again.
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="fw-bold mb-0"><i class="bi bi-receipt"></i> All Orders</h4>
      <input type="text" id="searchInput" class="form-control search-bar" placeholder="Search orders...">
    </div>

    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center">
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Style</th>
            <th>Price (₦)</th>
            <th>Collection Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="orderTable">
          <?php
          $sql = "SELECT o.*, c.name AS customer_name 
                  FROM orders o
                  LEFT JOIN customers c ON o.customer_id = c.id
                  ORDER BY o.id DESC";
          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
            $sn = 1;
            while ($row = $result->fetch_assoc()) {
              $statusClass = '';
              if ($row['status'] === 'Pending') $statusClass = 'badge-pending';
              elseif ($row['status'] === 'Completed') $statusClass = 'badge-completed';
              elseif ($row['status'] === 'Cancelled') $statusClass = 'badge-cancelled';

              echo "<tr class='animate__animated animate__fadeIn'>
                      <td>{$sn}</td>
                      <td>" . htmlspecialchars($row['customer_name']) . "</td>
                      <td>" . htmlspecialchars($row['style']) . "</td>
                      <td>₦" . number_format($row['price'], 2) . "</td>
                      <td>{$row['collection_date']}</td>
                      <td><span class='badge-status {$statusClass}'>{$row['status']}</span></td>
                      <td>
                        <a href='edit_order.php?id={$row['id']}' class='btn btn-sm btn-primary btn-action'>
                          <i class='bi bi-pencil-square'></i>
                        </a>
                        <a href='delete_order.php?id={$row['id']}' class='btn btn-sm btn-danger btn-action' onclick='return confirm(\"Delete this order?\")'>
                          <i class='bi bi-trash'></i>
                        </a>
                      </td>
                    </tr>";
              $sn++;
            }
          } else {
            echo "<tr><td colspan='7' class='text-center text-muted'>No orders found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

    <!-- Add Order Button -->
    <div class="text-end mt-3">
      <a href="add_order.php" class="btn btn-success d-flex align-items-center gap-2" style="width: fit-content;">
        <i class="bi bi-plus-circle"></i> Add New Order
      </a>
    </div>
  </div>

  <footer>
    &copy; <?php echo date("Y"); ?> Tailoring Management System. All rights reserved.
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Search Functionality
    document.getElementById("searchInput").addEventListener("keyup", function() {
      const filter = this.value.toLowerCase();
      const rows = document.querySelectorAll("#orderTable tr");
      rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? "" : "none";
      });
    });

    // Auto-hide alert after 3.5 seconds
    setTimeout(() => {
      const alert = document.querySelector('.alert');
      if (alert) {
        alert.classList.add('animate__fadeOutUp');
        setTimeout(() => alert.remove(), 800);
      }
    }, 3500);
  </script>
</body>
</html>
