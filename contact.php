<?php
// ============================================
//  CookEase — Contact Form
//  File: contact.php
// ============================================
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = clean_input($_POST['name']    ?? '');
    $email   = clean_input($_POST['email']   ?? '');
    $subject = clean_input($_POST['subject'] ?? '');
    $message = clean_input($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Name, email, and message are required.';
    } elseif (!is_valid_email($email)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($message) < 10) {
        $error = 'Message must be at least 10 characters.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);

        if (mysqli_stmt_execute($stmt)) {
            $success = 'Thank you! Your message has been sent successfully.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact – CookEase</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- ══ NAVBAR ══ -->
  <nav class="navbar navbar-expand-lg ce-navbar fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">👨‍🍳 Cook<span>Ease</span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="recipes.php">Recipes</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
          <?php if (is_logged_in()): ?>
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item ms-lg-2"><a class="nav-link btn-nav" href="auth/logout.php">Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="auth/login.php">Login</a></li>
            <li class="nav-item ms-lg-2"><a class="nav-link btn-nav" href="auth/register.php">Register</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ══ PAGE HEADER ══ -->
  <div class="page-header">
    <div class="container">
      <h1 class="page-header-title">Get in <em>Touch</em></h1>
      <p>Have a question or suggestion? We'd love to hear from you.</p>
    </div>
  </div>

  <!-- ══ CONTACT FORM ══ -->
  <section class="section-pad">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-7">

          <?php if ($success): ?>
            <div class="success-banner show mb-4">
              <i class="bi bi-check-circle-fill"></i>
              <div>
                <h5>Message Sent!</h5>
                <p><?= $success ?></p>
              </div>
            </div>
          <?php endif; ?>

          <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4" style="border-radius:12px;font-size:0.88rem;">
              <i class="bi bi-exclamation-circle-fill"></i> <?= $error ?>
            </div>
          <?php endif; ?>

          <div class="form-card">
            <h4 class="form-card-title">
              <span class="step-num"><i class="bi bi-envelope"></i></span>
              Send Us a Message
            </h4>
            <hr class="form-divider">

            <form method="POST" action="">

              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="ce-label" for="name">Your Name <span class="req">*</span></label>
                  <input type="text" id="name" name="name" class="ce-input"
                    placeholder="e.g. Sithara Weerasinghe"
                    value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                </div>
                <div class="col-md-6">
                  <label class="ce-label" for="email">Email Address <span class="req">*</span></label>
                  <input type="email" id="email" name="email" class="ce-input"
                    placeholder="your@email.com"
                    value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>
              </div>

              <div class="mb-3">
                <label class="ce-label" for="subject">Subject</label>
                <input type="text" id="subject" name="subject" class="ce-input"
                  placeholder="e.g. Recipe suggestion"
                  value="<?= isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : '' ?>">
              </div>

              <div class="mb-4">
                <label class="ce-label" for="message">Message <span class="req">*</span></label>
                <textarea id="message" name="message" class="ce-textarea" rows="6"
                  placeholder="Write your message here..."><?= isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '' ?></textarea>
              </div>

              <button type="submit" class="btn-submit-ce">
                <i class="bi bi-send"></i> Send Message
              </button>

            </form>
          </div>

        </div>

        <!-- Contact Info -->
        <div class="col-lg-4 mt-4 mt-lg-0">
          <div class="form-card h-100">
            <h4 class="form-card-title mb-3" style="font-size:1.1rem;">
              <span class="step-num"><i class="bi bi-info-circle"></i></span>
              Contact Info
            </h4>
            <hr class="form-divider">
            <div class="d-flex align-items-start gap-3 mb-3">
              <div class="feature-icon" style="min-width:44px;height:44px;font-size:1.1rem;">📧</div>
              <div>
                <p style="font-size:0.82rem;font-weight:700;color:#1a1a1a;margin-bottom:2px;">Email</p>
                <p style="font-size:0.85rem;color:#777;margin:0;">cookease@example.com</p>
              </div>
            </div>
            <div class="d-flex align-items-start gap-3 mb-3">
              <div class="feature-icon" style="min-width:44px;height:44px;font-size:1.1rem;">🏫</div>
              <div>
                <p style="font-size:0.82rem;font-weight:700;color:#1a1a1a;margin-bottom:2px;">University</p>
                <p style="font-size:0.85rem;color:#777;margin:0;">Rajarata University of Sri Lanka</p>
              </div>
            </div>
            <div class="d-flex align-items-start gap-3">
              <div class="feature-icon" style="min-width:44px;height:44px;font-size:1.1rem;">📚</div>
              <div>
                <p style="font-size:0.82rem;font-weight:700;color:#1a1a1a;margin-bottom:2px;">Subject</p>
                <p style="font-size:0.85rem;color:#777;margin:0;">ICT 2204 – Web Technologies</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ══ FOOTER ══ -->
  <footer class="ce-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="footer-brand">👨‍🍳 Cook<span>Ease</span></div>
          <p>Your go-to digital recipe book.</p>
        </div>
        <div class="col-lg-4">
          <p class="footer-heading">Navigate</p>
          <ul class="footer-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="recipes.php">Recipes</a></li>
            <li><a href="contact.php">Contact</a></li>
          </ul>
        </div>
      </div>
      <hr class="footer-divider">
      <p class="footer-copy text-center">© 2024 CookEase · W. P. S. P. Weerasinghe · ICT/2023/018</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
