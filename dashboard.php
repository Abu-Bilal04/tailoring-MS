<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Tailoring Management System</title>

    <!-- Bootstrap & Animate.css & Icons -->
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
        }
        .navbar-brand, .nav-link, .navbar-text {
            color: #fff !important;
        }
        .dashboard-header {
            margin: 2rem 0 1.5rem;
            text-align: center;
        }
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .card-icon {
            font-size: 2.2rem;
            color: #4f46e5;
        }
        .quick-actions a {
            border-radius: 10px;
            transition: all 0.3s;
        }
        .quick-actions a:hover {
            transform: scale(1.05);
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
        <a class="navbar-brand" href="#">TMS Dashboard</a>
        <div class="ms-auto d-flex align-items-center">
            <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?></span>
            <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<!-- Dashboard Header -->
<div class="container dashboard-header animate__animated animate__fadeInUp">
    <h3 class="fw-bold">Tailoring Management Dashboard</h3>
    <p class="text-muted">Access and manage all tailoring operations from here</p>
</div>

<!-- Statistics Cards -->
<div class="container">
    <div class="row g-4">
        <!-- Customers -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center p-3 animate__animated animate__fadeInUp">
                <div class="card-body">
                    <div class="card-icon mb-2"><i class="bi bi-people-fill"></i></div>
                    <h6 class="text-muted">Customers</h6>
                    <?php
                    $res = $conn->query("SELECT COUNT(*) AS total FROM customers");
                    $row = $res->fetch_assoc();
                    echo "<h3 class='fw-bold'>{$row['total']}</h3>";
                    ?>
                    <a href="customers/view_customer.php" class="btn btn-sm btn-outline-primary mt-2">View</a>
                </div>
            </div>
        </div>

        <!-- Measurements -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center p-3 animate__animated animate__fadeInUp">
                <div class="card-body">
                    <div class="card-icon mb-2"><i class="bi bi-rulers"></i></div>
                    <h6 class="text-muted">Measurements</h6>
                    <?php
                    $res = $conn->query("SELECT COUNT(*) AS total FROM measurements");
                    $row = $res->fetch_assoc();
                    echo "<h3 class='fw-bold'>{$row['total']}</h3>";
                    ?>
                    <a href="measurements/list_measurements.php" class="btn btn-sm btn-outline-primary mt-2">View</a>
                </div>
            </div>
        </div>

        <!-- Orders -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center p-3 animate__animated animate__fadeInUp">
                <div class="card-body">
                    <div class="card-icon mb-2"><i class="bi bi-receipt"></i></div>
                    <h6 class="text-muted">Orders</h6>
                    <?php
                    $res = $conn->query("SELECT COUNT(*) AS total FROM orders");
                    $row = $res->fetch_assoc();
                    echo "<h3 class='fw-bold'>{$row['total']}</h3>";
                    ?>
                    <a href="orders/list_orders.php" class="btn btn-sm btn-outline-primary mt-2">View</a>
                </div>
            </div>
        </div>

        <!-- Inventory -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center p-3 animate__animated animate__fadeInUp">
                <div class="card-body">
                    <div class="card-icon mb-2"><i class="bi bi-box-seam"></i></div>
                    <h6 class="text-muted">Inventory Items</h6>
                    <?php
                    $res = $conn->query("SELECT COUNT(*) AS total FROM inventory");
                    $row = $res->fetch_assoc();
                    echo "<h3 class='fw-bold'>{$row['total']}</h3>";
                    ?>
                    <a href="inventory/list_inventory.php" class="btn btn-sm btn-outline-primary mt-2">View</a>
                </div>
            </div>
        </div>

        <!-- Payments -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center p-3 animate__animated animate__fadeInUp">
                <div class="card-body">
                    <div class="card-icon mb-2"><i class="bi bi-cash-stack"></i></div>
                    <h6 class="text-muted">Payments</h6>
                    <?php
                    $res = $conn->query("SELECT COUNT(*) AS total FROM payments");
                    $row = $res->fetch_assoc();
                    echo "<h3 class='fw-bold'>{$row['total']}</h3>";
                    ?>
                    <a href="payments/list_payments.php" class="btn btn-sm btn-outline-primary mt-2">View</a>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="col-md-3 col-sm-6">
            <div class="card text-center p-3 animate__animated animate__fadeInUp">
                <div class="card-body">
                    <div class="card-icon mb-2"><i class="bi bi-bell-fill"></i></div>
                    <h6 class="text-muted">Notifications</h6>
                    <?php
                    $res = $conn->query("SELECT COUNT(*) AS total FROM notifications WHERE is_read = 0");
                    $row = $res->fetch_assoc();
                    echo "<h3 class='fw-bold'>{$row['total']}</h3>";
                    ?>
                    <a href="notifications/list_notifications.php" class="btn btn-sm btn-outline-primary mt-2">View</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions mt-5 text-center animate__animated animate__fadeInUp">
        <h5 class="fw-bold mb-3">Quick Actions</h5>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="customers/add_customer.php" class="btn btn-outline-primary px-4 py-2"><i class="bi bi-person-plus"></i> Add Customer</a>
            <a href="measurements/add_measurement.php" class="btn btn-outline-success px-4 py-2"><i class="bi bi-rulers"></i> Add Measurement</a>
            <a href="orders/add_order.php" class="btn btn-outline-warning px-4 py-2"><i class="bi bi-receipt"></i> New Order</a>
            <a href="inventory/add_item.php" class="btn btn-outline-info px-4 py-2"><i class="bi bi-box-seam"></i> Add Inventory</a>
            <a href="payments/add_payment.php" class="btn btn-outline-secondary px-4 py-2"><i class="bi bi-cash-stack"></i> Record Payment</a>
        </div>
    </div>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> Tailoring Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
