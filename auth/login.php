<?php
// ============================================
//  CookEase — User Login
//  File: auth/login.php
// ============================================
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// If already logged in, go to dashboard
if (is_logged_in()) {
    redirect('../dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = clean_input($_POST['email']    ?? '');
    $password = $_POST['password']             ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter your email and password.';
    } elseif (!is_valid_email($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Find user by email
        $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Verify password
            if (password_verify($password, $row['password'])) {
                // Start session
                $_SESSION['user_id']  = $row['id'];
                $_SESSION['username'] = $row['username'];
                redirect('../dashboard.php');
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No account found with that email address.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login – CookEase</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .auth-page { min-height: 100vh; display: flex; align-items: center; padding: 100px 0 60px; background: linear-gradient(135deg, #fff5ee 0%, #fff8f3 100%); }
    .auth-card { background: #fff; border-radius: 20px; padding: 48px 44px; box-shadow: 0 8px 40px rgba(0,0,0,0.10); border: 1px solid #f0e8e0; width: 100%; max-width: 460px; margin: 0 auto; }
    .auth-logo { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; color: #1a1a1a; margin-bottom: 6px; }
    .auth-logo span { color: #e05c2a; }
    .auth-title { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: #1a1a1a; margin-bottom: 6px; }
    .auth-subtitle { font-size: 0.88rem; color: #777; margin-bottom: 28px; }
    .auth-divider { border: none; border-top: 2px solid #f0e8e0; margin: 24px 0; }
    .auth-link { font-size: 0.88rem; color: #777; text-align: center; margin-top: 20px; }
    .auth-link a { color: #e05c2a; font-weight: 700; }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg ce-navbar fixed-top">
    <div class="container">
      <a class="navbar-brand" href="../index.php">👨‍🍳 Cook<span>Ease</span></a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
          <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="../recipes.php">Recipes</a></li>
          <li class="nav-item"><a class="nav-link" href="../contact.php">Contact</a></li>
          <li class="nav-item ms-lg-2"><a class="nav-link btn-nav" href="register.php">Register</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="auth-page">
    <div class="container">
      <div class="auth-card">

        <div class="auth-logo">👨‍🍳 Cook<span>Ease</span></div>
        <h2 class="auth-title">Welcome Back!</h2>
        <p class="auth-subtitle">Log in to your CookEase account.</p>

        <?php if ($error): ?>
          <div class="alert alert-danger d-flex align-items-center gap-2" style="font-size:0.88rem;border-radius:10px;">
            <i class="bi bi-exclamation-circle-fill"></i> <?= $error ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="">

          <div class="mb-3">
            <label class="ce-label" for="email">Email Address <span class="req">*</span></label>
            <input type="email" id="email" name="email" class="ce-input"
              placeholder="your@email.com"
              value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
          </div>

          <div class="mb-4">
            <label class="ce-label" for="password">Password <span class="req">*</span></label>
            <input type="password" id="password" name="password" class="ce-input" placeholder="Your password">
          </div>

          <button type="submit" class="btn-submit-ce w-100 justify-content-center">
            <i class="bi bi-box-arrow-in-right"></i> Log In
          </button>

        </form>

        <hr class="auth-divider">
        <p class="auth-link">Don't have an account? <a href="register.php">Register here</a></p>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
