<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../index.php");
  exit();
}

include '../includes/db.php';

// ✅ Handle success message from add/edit/delete actions
$success = '';
if (isset($_SESSION['success'])) {
  $success = $_SESSION['success'];
  unset($_SESSION['success']);
}

// ✅ Fetch all customers
$search = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
  $search = trim($_GET['search']);
  $stmt = $conn->prepare("SELECT * FROM customers WHERE name LIKE CONCAT('%', ?, '%') OR phone LIKE CONCAT('%', ?, '%') ORDER BY id DESC");
  $stmt->bind_param("ss", $search, $search);
} else {
  $stmt = $conn->prepare("SELECT * FROM customers ORDER BY id DESC");
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer List | Tailoring Management System</title>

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

    .btn-outline-secondary:hover {
      transform: scale(1.03);
    }

    table {
      border-radius: 10px;
      overflow: hidden;
    }

    thead {
      background: #4f46e5;
      color: white;
    }

    tr:hover {
      background-color: #f1f5f9;
    }

    .search-bar input {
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
        <a href="../dashboard.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left-circle"></i> Back</a>
      </div>
    </div>
  </nav>

  <!-- Page Header -->
  <div class="container text-center mt-4 animate__animated animate__fadeInUp">
    <h3 class="fw-bold"><i class="bi bi-people"></i> Customer List</h3>
    <p class="text-muted">View, edit, or delete registered customers</p>
  </div>

  <!-- Search Bar -->
  <div class="container mt-3 animate__animated animate__fadeInUp">
    <form method="GET" class="d-flex justify-content-center search-bar mb-3">
      <input type="text" name="search" class="form-control w-50 me-2" placeholder="Search by name or phone..." value="<?php echo htmlspecialchars($search); ?>">
      <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
    </form>
  </div>

  <!-- Success Message -->
  <?php if ($success): ?>
    <div class="container">
      <div class="alert alert-success text-center animate__animated animate__fadeInUp">
        <i class="bi bi-check-circle"></i> <?php echo $success; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Customer Table -->
  <div class="container mt-3 animate__animated animate__fadeInUp">
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold mb-0"><i class="bi bi-list-ul"></i> All Customers</h5>
        <a href="add_customer.php" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Add Customer</a>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Phone</th>
              <th>Email</th>
              <th>Address</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): ?>
              <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?php echo $i++; ?></td>
                  <td><?php echo htmlspecialchars($row['name']); ?></td>
                  <td><?php echo htmlspecialchars($row['phone']); ?></td>
                  <td><?php echo htmlspecialchars($row['email']); ?></td>
                  <td><?php echo htmlspecialchars($row['address']); ?></td>
                  <td>
                    <a href="view_customer.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-secondary btn-sm">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="edit_customer.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <a href="delete_customer.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm">
                      <i class="bi bi-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center text-muted">No customers found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-center mt-5 text-muted mb-3">
    &copy; <?php echo date("Y"); ?> Tailoring Management System
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
