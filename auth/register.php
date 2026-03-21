<?php
// ============================================
//  CookEase — User Registration
//  File: auth/register.php
// ============================================
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// If already logged in, go to dashboard
if (is_logged_in()) {
    redirect('../dashboard.php');
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = clean_input($_POST['username'] ?? '');
    $email    = clean_input($_POST['email']    ?? '');
    $password = $_POST['password']             ?? '';
    $confirm  = $_POST['confirm_password']     ?? '';

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'All fields are required.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    } elseif (!is_valid_email($email)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if username already exists
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = 'Username already taken. Please choose another.';
        } else {
            // Check if email already exists
            $stmt2 = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
            mysqli_stmt_bind_param($stmt2, "s", $email);
            mysqli_stmt_execute($stmt2);
            mysqli_stmt_store_result($stmt2);

            if (mysqli_stmt_num_rows($stmt2) > 0) {
                $error = 'An account with this email already exists.';
            } else {
                // Hash password and insert user
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt3  = mysqli_prepare($conn, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt3, "sss", $username, $email, $hashed);

                if (mysqli_stmt_execute($stmt3)) {
                    $success = 'Account created successfully! You can now log in.';
                } else {
                    $error = 'Something went wrong. Please try again.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register – CookEase</title>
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
          <li class="nav-item ms-lg-2"><a class="nav-link btn-nav" href="login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="auth-page">
    <div class="container">
      <div class="auth-card">

        <div class="auth-logo">👨‍🍳 Cook<span>Ease</span></div>
        <h2 class="auth-title">Create Account</h2>
        <p class="auth-subtitle">Join CookEase and start sharing your recipes!</p>

        <!-- Error / Success messages -->
        <?php if ($error): ?>
          <div class="alert alert-danger d-flex align-items-center gap-2" style="font-size:0.88rem;border-radius:10px;">
            <i class="bi bi-exclamation-circle-fill"></i> <?= $error ?>
          </div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert alert-success d-flex align-items-center gap-2" style="font-size:0.88rem;border-radius:10px;">
            <i class="bi bi-check-circle-fill"></i> <?= $success ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="" id="registerForm" novalidate>

          <div class="mb-3">
            <label class="ce-label" for="username">Username <span class="req">*</span></label>
            <input type="text" id="username" name="username" class="ce-input"
              placeholder="Choose a username"
              value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
          </div>

          <div class="mb-3">
            <label class="ce-label" for="email">Email Address <span class="req">*</span></label>
            <input type="email" id="email" name="email" class="ce-input"
              placeholder="your@email.com"
              value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
          </div>

          <div class="mb-3">
            <label class="ce-label" for="password">Password <span class="req">*</span></label>
            <input type="password" id="password" name="password" class="ce-input" placeholder="Minimum 6 characters">
          </div>

          <div class="mb-4">
            <label class="ce-label" for="confirm_password">Confirm Password <span class="req">*</span></label>
            <input type="password" id="confirm_password" name="confirm_password" class="ce-input" placeholder="Repeat your password">
          </div>

          <button type="submit" class="btn-submit-ce w-100 justify-content-center">
            <i class="bi bi-person-plus"></i> Create Account
          </button>

        </form>

        <hr class="auth-divider">
        <p class="auth-link">Already have an account? <a href="login.php">Log in here</a></p>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
