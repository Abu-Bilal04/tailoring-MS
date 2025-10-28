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
<title>Inventory | Tailoring Management System</title>

<!-- Bootstrap & Animate.css -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body { background-color: #f3f4f6; font-family: 'Poppins', sans-serif; color: #333; }
.navbar { background: linear-gradient(135deg, #4f46e5, #7c3aed); box-shadow: 0 3px 15px rgba(0,0,0,0.1); }
.navbar-brand { color: #fff !important; font-weight: 600; }
.table-container { background: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); padding: 2rem; margin-top: 2rem; animation: fadeIn 1s ease; }
@keyframes fadeIn { from {opacity:0; transform:translateY(15px);} to {opacity:1; transform:translateY(0);} }
table th { background-color: #4f46e5; color: white; }
.btn-action { border-radius: 8px; transition: all 0.3s; }
.btn-action:hover { transform: scale(1.05); }
.search-bar { max-width: 300px; border-radius: 10px; }
footer { text-align: center; padding: 1rem; font-size: 0.9rem; color: #777; margin-top: 3rem; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark py-3">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="../dashboard.php">
      <i class="bi bi-box-seam"></i> Inventory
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

<!-- Inventory Table -->
<div class="container table-container animate__animated animate__fadeInUp">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-box-seam"></i> Inventory Records</h4>
    <input type="text" id="searchInput" class="form-control search-bar" placeholder="🔍 Search...">
  </div>

  <div class="table-responsive">
    <table class="table table-bordered align-middle text-center">
      <thead>
        <tr>
          <th>#</th>
          <th>Item Name</th>
          <th>Quantity</th>
          <th>Unit</th>
          <th>Price per Unit (₦)</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="inventoryTable">
        <?php
        $sql = "SELECT * FROM inventory ORDER BY id DESC";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $sn = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr class='animate__animated animate__fadeIn'>
                        <td>{$sn}</td>
                        <td>{$row['item_name']}</td>
                        <td>{$row['quantity']}</td>
                        <td>{$row['unit']}</td>
                        <td>₦" . number_format($row['price'], 2) . "</td>
                        <td>
                          <a href='edit_item.php?id={$row['id']}' class='btn btn-sm btn-primary btn-action'>
                            <i class='bi bi-pencil-square'></i>
                          </a>
                          <a href='delete_inventory.php?id={$row['id']}' class='btn btn-sm btn-danger btn-action' onclick='return confirm(\"Delete this item?\")'>
                            <i class='bi bi-trash'></i>
                          </a>
                        </td>
                      </tr>";
                $sn++;
            }
        } else {
            echo "<tr><td colspan='6' class='text-center text-muted'>No inventory records found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <a href="add_item.php" class="btn btn-success mt-3 d-flex align-items-center gap-1">
    <i class="bi bi-plus-circle"></i> Add New Inventory
  </a>
</div>

<footer>
  &copy; <?php echo date("Y"); ?> Tailoring Management System. All rights reserved.
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Search functionality
  document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#inventoryTable tr");
    rows.forEach(row => {
      let text = row.textContent.toLowerCase();
      row.style.display = text.includes(filter) ? "" : "none";
    });
  });
</script>
</body>
</html>
