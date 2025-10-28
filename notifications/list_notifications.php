<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

include '../includes/db.php';

// Mark notification as read
if (isset($_GET['mark_read'])) {
    $id = intval($_GET['mark_read']);
    $conn->query("UPDATE notifications SET is_read = 1 WHERE id = $id");
    header("Location: list_notifications.php");
    exit();
}

// Delete notification
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM notifications WHERE id = $id");
    header("Location: list_notifications.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifications | TMS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: #f3f4f6; }
.navbar { background: linear-gradient(135deg, #4f46e5, #7c3aed); }
.navbar-brand, .nav-link { color: #fff !important; }
.table-container { background: #fff; border-radius: 12px; padding: 2rem; margin-top: 2rem; box-shadow: 0 4px 12px rgba(0,0,0,0.08);}
.table th { background-color: #4f46e5; color: #fff; }
.btn-action { border-radius: 8px; transition: all 0.3s; }
.btn-action:hover { transform: scale(1.05); }
footer { text-align:center; padding:1rem; font-size:0.9rem; color:#777; margin-top:3rem;}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark py-3">
<div class="container">
    <a class="navbar-brand" href="../dashboard.php"><i class="bi bi-bell-fill"></i> Notifications</a>
    <div class="ms-auto d-flex align-items-center">
        <a href="../dashboard.php" class="btn btn-light btn-sm me-2"><i class="bi bi-house-door"></i> Dashboard</a>
        <a href="../logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</div>
</nav>

<div class="container table-container">
    <h4 class="fw-bold mb-3">All Notifications</h4>
    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $res = $conn->query("SELECT * FROM notifications ORDER BY id DESC");
            if ($res->num_rows > 0) {
                $sn = 1;
                while ($row = $res->fetch_assoc()) {
                    $statusText = $row['is_read'] ? "Read" : "Unread";
                    $statusClass = $row['is_read'] ? "text-success" : "text-danger";
                    echo "<tr>
                            <td>{$sn}</td>
                            <td>{$row['message']}</td>
                            <td class='{$statusClass}'>{$statusText}</td>
                            <td>{$row['created_at']}</td>
                            <td>
                                ".(!$row['is_read'] ? "<a href='?mark_read={$row['id']}' class='btn btn-sm btn-primary btn-action me-1'><i class='bi bi-check2'></i> Mark Read</a>" : "")."
                                <a href='?delete={$row['id']}' class='btn btn-sm btn-danger btn-action' onclick='return confirm(\"Delete this notification?\")'><i class='bi bi-trash'></i> Delete</a>
                            </td>
                        </tr>";
                    $sn++;
                }
            } else {
                echo "<tr><td colspan='5' class='text-center text-muted'>No notifications found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<footer>&copy; <?php echo date("Y"); ?> Tailoring Management System. All rights reserved.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
