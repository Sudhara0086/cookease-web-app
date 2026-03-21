<?php
// ============================================
//  CookEase — Recipes Page (PHP + DB)
//  File: recipes.php
// ============================================
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Fetch all recipes from DB
$db_recipes = [];
$result = mysqli_query($conn, "SELECT * FROM recipes ORDER BY created_at DESC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $db_recipes[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recipes – CookEase</title>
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
          <li class="nav-item"><a class="nav-link active" href="recipes.php">Recipes</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="add-recipe.php">+ Add Recipe</a></li>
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
      <h1 class="page-header-title">All <em>Recipes</em></h1>
      <p>Browse our full collection — search by name or filter by category.</p>
    </div>
  </div>

  <!-- ══ SEARCH & FILTERS ══ -->
  <div class="search-section">
    <div class="container">
      <div class="search-wrap">
        <i class="bi bi-search search-icon"></i>
        <input type="text" id="recipeSearch" class="search-input"
          placeholder="Search recipes by name, category..." autocomplete="off">
      </div>
      <div class="filter-row">
        <span class="filter-label">Filter:</span>
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="Breakfast">🍳 Breakfast</button>
        <button class="filter-btn" data-filter="Pasta">🍝 Pasta</button>
        <button class="filter-btn" data-filter="Vegetarian">🥗 Vegetarian</button>
        <button class="filter-btn" data-filter="Non-Vegetarian">🍗 Non-Veg</button>
        <button class="filter-btn" data-filter="Dessert">🍮 Dessert</button>
        <button class="filter-btn" data-filter="Drinks">🥤 Drinks</button>
      </div>
    </div>
  </div>

  <!-- ══ RECIPES GRID ══ -->
  <section class="section-pad">
    <div class="container">
      <p class="results-info" id="resultsInfo">
        Showing <span id="resultsCount"><?= count($db_recipes) ?></span> recipe<?= count($db_recipes) !== 1 ? 's' : '' ?>
        <?php if (count($db_recipes) > 0): ?>
          — including <strong><?= count($db_recipes) ?></strong> community submitted
        <?php endif; ?>
      </p>

      <div class="row g-4" id="recipesGrid">

        <!-- ── DB Recipes (user submitted) ── -->
        <?php if (count($db_recipes) > 0): ?>
          <?php foreach ($db_recipes as $r): ?>
            <div class="col-xl-3 col-lg-4 col-md-6 reveal recipe-col"
                 data-category="<?= htmlspecialchars($r['category']) ?>"
                 data-name="<?= strtolower(htmlspecialchars($r['title'])) ?>">
              <div class="ce-card">
                <div class="ce-card-img">
                  <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&h=300&fit=crop"
                       alt="<?= htmlspecialchars($r['title']) ?>" loading="lazy">
                  <span class="card-badge"><?= htmlspecialchars($r['category']) ?></span>
                  <span class="card-time"><i class="bi bi-clock"></i> <?= htmlspecialchars($r['cook_time']) ?></span>
                </div>
                <div class="ce-card-body">
                  <h5><?= htmlspecialchars($r['title']) ?></h5>
                  <p><?= htmlspecialchars(substr($r['description'], 0, 100)) ?>...</p>
                  <div class="ce-card-footer">
                    <span class="card-difficulty" style="font-size:0.75rem;color:var(--primary);">
                      <i class="bi bi-person"></i> <?= htmlspecialchars($r['author_name']) ?>
                    </span>
                    <button class="btn-view"
                      data-bs-toggle="modal" data-bs-target="#dbModal<?= $r['id'] ?>">
                      View Recipe <i class="bi bi-arrow-right"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Modal for this recipe -->
            <div class="modal fade ce-modal" id="dbModal<?= $r['id'] ?>" tabindex="-1">
              <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title"><?= htmlspecialchars($r['title']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="modal-meta">
                      <span class="meta-tag"><i class="bi bi-tag"></i> <?= htmlspecialchars($r['category']) ?></span>
                      <span class="meta-tag"><i class="bi bi-clock"></i> <?= htmlspecialchars($r['cook_time']) ?></span>
                      <span class="meta-tag"><i class="bi bi-people"></i> <?= htmlspecialchars($r['servings']) ?></span>
                      <span class="meta-tag"><i class="bi bi-person"></i> <?= htmlspecialchars($r['author_name']) ?></span>
                    </div>
                    <p style="font-size:0.9rem;color:#555;margin-bottom:20px;"><?= htmlspecialchars($r['description']) ?></p>
                    <h6 class="modal-section-title">Ingredients</h6>
                    <ul class="ingredients-list">
                      <?php foreach (explode("\n", $r['ingredients']) as $ing): ?>
                        <?php if (trim($ing)): ?>
                          <li><?= htmlspecialchars(trim($ing)) ?></li>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </ul>
                    <h6 class="modal-section-title">Instructions</h6>
                    <ol class="steps-list">
                      <?php foreach (explode("\n", $r['steps']) as $step): ?>
                        <?php if (trim($step)): ?>
                          <li><?= htmlspecialchars(trim($step)) ?></li>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </ol>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <!-- ── Static JS-rendered cards (from recipes.js) ── -->
        <!-- These will be injected by recipes.js below the DB cards -->

      </div>

      <!-- No results -->
      <div class="no-results" id="noResults">
        <i class="bi bi-search d-block mx-auto"></i>
        <h5>No recipes found</h5>
        <p style="color:var(--text-muted);font-size:0.9rem;">Try a different search term or select another category.</p>
      </div>
    </div>
  </section>

  <!-- ══ RECIPE DETAIL MODAL (for JS cards) ══ -->
  <div class="modal fade ce-modal" id="recipeModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Recipe</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img id="modalImg" src="" alt="" class="modal-recipe-img">
          <div class="modal-meta">
            <span class="meta-tag"><i class="bi bi-tag"></i> <span id="modalCategory"></span></span>
            <span class="meta-tag"><i class="bi bi-clock"></i> <span id="modalTime"></span></span>
            <span class="meta-tag"><i class="bi bi-bar-chart-fill"></i> <span id="modalDiff"></span></span>
          </div>
          <h6 class="modal-section-title">Ingredients</h6>
          <ul class="ingredients-list" id="modalIngredients"></ul>
          <h6 class="modal-section-title">Instructions</h6>
          <ol class="steps-list" id="modalSteps"></ol>
        </div>
      </div>
    </div>
  </div>

  <button id="scrollTopBtn" title="Back to top"><i class="bi bi-arrow-up"></i></button>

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
  <script src="js/recipes.js"></script>

  <!-- Search & filter for DB cards -->
  <script>
    // Count DB cards
    var dbCardCount = <?= count($db_recipes) ?>;

    // Filter/search also works on DB recipe columns
    document.getElementById('recipeSearch').addEventListener('input', function () {
      filterAll(this.value.trim().toLowerCase(), document.querySelector('.filter-btn.active')?.dataset.filter || 'all');
    });

    document.querySelectorAll('.filter-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        filterAll(document.getElementById('recipeSearch').value.trim().toLowerCase(), this.dataset.filter);
      });
    });

    function filterAll(search, filter) {
      var cols = document.querySelectorAll('.recipe-col');
      var visible = 0;
      cols.forEach(function (col) {
        var name = col.dataset.name || '';
        var cat  = col.dataset.category || '';
        var matchSearch = name.includes(search) || cat.toLowerCase().includes(search);
        var matchFilter = filter === 'all' || cat === filter;
        col.style.display = (matchSearch && matchFilter) ? '' : 'none';
        if (matchSearch && matchFilter) visible++;
      });
      var noRes = document.getElementById('noResults');
      if (noRes) noRes.classList.toggle('visible', visible === 0 && dbCardCount > 0);
    }
  </script>
</body>
</html>
