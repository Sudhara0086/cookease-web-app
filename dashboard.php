<?php
// ============================================
//  CookEase — User Dashboard
//  File: dashboard.php
// ============================================
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Must be logged in
if (!is_logged_in()) {
    redirect('auth/login.php');
}

$username = get_username();
$user_id  = $_SESSION['user_id'];

// Get user's submitted recipes
$recipes_result = mysqli_query($conn,
    "SELECT * FROM recipes WHERE user_id = $user_id ORDER BY created_at DESC"
);

// Count total recipes by this user
$count_result = mysqli_query($conn,
    "SELECT COUNT(*) as total FROM recipes WHERE user_id = $user_id"
);
$count_row    = mysqli_fetch_assoc($count_result);
$total_recipes = $count_row['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard – CookEase</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .dash-welcome { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dk) 100%); border-radius: 16px; padding: 32px; color: #fff; margin-bottom: 28px; }
    .dash-welcome h2 { font-family: 'Playfair Display', serif; font-size: 1.8rem; color: #fff; margin-bottom: 6px; }
    .dash-welcome p { color: rgba(255,255,255,0.85); margin: 0; }
    .dash-stat { background: #fff; border-radius: 14px; padding: 24px; border: 1px solid #f0e8e0; text-align: center; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
    .dash-stat .stat-num { font-family: 'Playfair Display', serif; font-size: 2.4rem; font-weight: 700; color: var(--primary); }
    .dash-stat .stat-lbl { font-size: 0.82rem; color: #777; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; }
    .recipe-row { background: #fff; border-radius: 12px; padding: 16px 20px; border: 1px solid #f0e8e0; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s; }
    .recipe-row:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.08); transform: translateY(-2px); }
    .recipe-row-title { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 600; color: #1a1a1a; margin-bottom: 4px; }
    .recipe-row-meta { font-size: 0.8rem; color: #777; }
    .badge-cat { background: rgba(224,92,42,0.1); color: var(--primary); font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; }
  </style>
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
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item ms-lg-2">
            <a class="nav-link btn-nav" href="auth/logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ══ PAGE HEADER ══ -->
  <div class="page-header">
    <div class="container">
      <h1 class="page-header-title">My <em>Dashboard</em></h1>
      <p>Manage your submitted recipes and account details.</p>
    </div>
  </div>

  <section class="section-pad">
    <div class="container">

      <!-- Welcome Banner -->
      <div class="dash-welcome">
        <h2>Welcome back, <?= htmlspecialchars($username) ?>! 👋</h2>
        <p>Here's a summary of your CookEase activity.</p>
      </div>

      <!-- Stats -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
          <div class="dash-stat">
            <div class="stat-num"><?= $total_recipes ?></div>
            <div class="stat-lbl">Recipes Submitted</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="dash-stat">
            <div class="stat-num"><i class="bi bi-person-check" style="font-size:1.8rem;color:var(--primary);"></i></div>
            <div class="stat-lbl">Account Active</div>
          </div>
        </div>
      </div>

      <div class="row g-4">

        <!-- My Recipes -->
        <div class="col-lg-8">
          <div class="form-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h4 class="form-card-title mb-0">
                <span class="step-num"><i class="bi bi-journal-richtext"></i></span>
                My Recipes
              </h4>
              <a href="add-recipe.php" class="btn-view" style="font-size:0.82rem;">
                + Add New
              </a>
            </div>
            <hr class="form-divider">

            <?php if (mysqli_num_rows($recipes_result) > 0): ?>
              <?php while ($r = mysqli_fetch_assoc($recipes_result)): ?>
                <div class="recipe-row">
                  <div>
                    <div class="recipe-row-title"><?= htmlspecialchars($r['title']) ?></div>
                    <div class="recipe-row-meta">
                      <span class="badge-cat"><?= htmlspecialchars($r['category']) ?></span>
                      &nbsp;·&nbsp; <?= htmlspecialchars($r['cook_time']) ?>
                      &nbsp;·&nbsp; Submitted: <?= date('d M Y', strtotime($r['created_at'])) ?>
                    </div>
                  </div>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <div style="text-align:center;padding:40px 20px;">
                <p style="font-size:2rem;margin-bottom:12px;">🍽️</p>
                <p style="color:#777;font-size:0.9rem;">You haven't submitted any recipes yet.</p>
                <a href="add-recipe.php" class="btn-primary-ce" style="margin-top:12px;display:inline-flex;">
                  <i class="bi bi-plus-circle"></i> Add Your First Recipe
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Account Info -->
        <div class="col-lg-4">
          <div class="form-card">
            <h4 class="form-card-title mb-3" style="font-size:1.1rem;">
              <span class="step-num"><i class="bi bi-person"></i></span>
              Account Info
            </h4>
            <hr class="form-divider">
            <?php
              $user_stmt = mysqli_prepare($conn, "SELECT username, email, created_at FROM users WHERE id = ?");
              mysqli_stmt_bind_param($user_stmt, "i", $user_id);
              mysqli_stmt_execute($user_stmt);
              $user_result = mysqli_stmt_get_result($user_stmt);
              $user = mysqli_fetch_assoc($user_result);
            ?>
            <p style="font-size:0.82rem;color:#777;margin-bottom:4px;font-weight:700;">USERNAME</p>
            <p style="font-size:0.95rem;margin-bottom:16px;"><?= htmlspecialchars($user['username']) ?></p>
            <p style="font-size:0.82rem;color:#777;margin-bottom:4px;font-weight:700;">EMAIL</p>
            <p style="font-size:0.95rem;margin-bottom:16px;"><?= htmlspecialchars($user['email']) ?></p>
            <p style="font-size:0.82rem;color:#777;margin-bottom:4px;font-weight:700;">MEMBER SINCE</p>
            <p style="font-size:0.95rem;margin-bottom:0;"><?= date('d F Y', strtotime($user['created_at'])) ?></p>
            <hr class="form-divider">
            <a href="auth/logout.php" class="btn-reset-ce w-100 text-center d-block" style="padding:12px;">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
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
