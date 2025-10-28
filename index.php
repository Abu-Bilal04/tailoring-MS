<?php
// index.php — Tailoring Management System Login
include 'includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = md5(trim($_POST['password']));

  $sql = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
  $result = $conn->query($sql);

  if ($result && $result->num_rows > 0) {
    $_SESSION['admin'] = $username;
    header("Location: dashboard.php");
    exit();
  } else {
    $error = "❌ Invalid username or password!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Tailoring Management System</title>

  <!-- ✅ Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- ✅ Animate.css CDN -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

  <!-- ✅ Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      height: 100vh;
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      color: #333;
    }

    .login-card {
      width: 100%;
      max-width: 420px;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      animation: fadeInUp 0.9s ease;
    }

    .login-header {
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      color: #fff;
      text-align: center;
      padding: 1.5rem;
    }

    .login-header h3 {
      margin: 0;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .login-body {
      padding: 2rem;
    }

    .form-control {
      border-radius: 10px;
      height: 45px;
      border: 1px solid #ddd;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #4f46e5;
      box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
    }

    .btn-login {
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      border: none;
      border-radius: 10px;
      height: 45px;
      color: #fff;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background: linear-gradient(135deg, #4338ca, #6d28d9);
      transform: scale(1.03);
    }

    .alert {
      animation: shake 0.5s;
    }

    .footer-text {
      font-size: 0.85rem;
      color: #777;
      text-align: center;
      margin-top: 20px;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      50% { transform: translateX(5px); }
      75% { transform: translateX(-5px); }
    }

    @media (max-width: 576px) {
      .login-card { margin: 1rem; }
    }
  </style>
</head>

<body>
  <div class="login-card animate__animated animate__fadeInDown">
    <div class="login-header">
      <h3>YUSAB Tailoring Management System</h3>
      <p class="mb-0 small text-light">Admin Login</p>
    </div>

    <div class="login-body">
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger text-center py-2"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <div class="mb-3">
          <label for="username" class="form-label fw-semibold">Username</label>
          <input type="text" name="username" id="username" class="form-control" placeholder="Enter your username" required autofocus>
        </div>

        <div class="mb-4">
          <label for="password" class="form-label fw-semibold">Password</label>
          <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
        </div>

        <button type="submit" class="btn btn-login w-100">Login</button>
      </form>

      <p class="footer-text">&copy; <?php echo date("Y"); ?> Tailoring Management System</p>
    </div>
  </div>

  <!-- ✅ Bootstrap JS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
