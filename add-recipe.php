<?php
// ============================================
//  CookEase — Add Recipe (PHP + DB)
//  File: add-recipe.php
// ============================================
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = clean_input($_POST['recipeName']   ?? '');
    $category    = clean_input($_POST['category']     ?? '');
    $cook_time   = clean_input($_POST['cookTime']     ?? '');
    $servings    = clean_input($_POST['servings']     ?? '');
    $description = clean_input($_POST['description']  ?? '');
    $ingredients = clean_input($_POST['ingredients']  ?? '');
    $steps       = clean_input($_POST['steps']        ?? '');
    $author_name = clean_input($_POST['authorName']   ?? '');
    $author_email= clean_input($_POST['authorEmail']  ?? '');

    // Get user_id if logged in, else NULL
    $user_id = is_logged_in() ? $_SESSION['user_id'] : null;

    // Server-side validation
    if (empty($title) || empty($category) || empty($cook_time) || empty($servings) || empty($description) || empty($ingredients) || empty($steps) || empty($author_name) || empty($author_email)) {
        $error = 'Please fill in all required fields.';
    } elseif (!is_valid_email($author_email)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($description) < 20) {
        $error = 'Description must be at least 20 characters.';
    } elseif (strlen($ingredients) < 10) {
        $error = 'Please provide the ingredients list.';
    } elseif (strlen($steps) < 20) {
        $error = 'Please provide the cooking steps.';
    } else {
        // Insert into database
        $stmt = mysqli_prepare($conn,
            "INSERT INTO recipes (title, category, cook_time, servings, description, ingredients, steps, author_name, author_email, user_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sssssssssi",
            $title, $category, $cook_time, $servings,
            $description, $ingredients, $steps,
            $author_name, $author_email, $user_id
        );

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
        } else {
            $error = 'Something went wrong saving your recipe. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Recipe – CookEase</title>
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
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link active" href="add-recipe.php">+ Add Recipe</a></li>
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
      <nav aria-label="breadcrumb" style="margin-bottom:12px;">
        <ol class="breadcrumb" style="background:none;padding:0;font-size:0.83rem;">
          <li class="breadcrumb-item"><a href="index.php" style="color:var(--primary);">Home</a></li>
          <li class="breadcrumb-item active" style="color:var(--text-muted);">Add Recipe</li>
        </ol>
      </nav>
      <h1 class="page-header-title">Share Your <em>Recipe</em></h1>
      <p>Fill in the form below to share your favourite dish with the CookEase community.</p>
    </div>
  </div>

  <!-- ══ FORM ══ -->
  <div class="form-page">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">

          <!-- Success Banner -->
          <?php if ($success): ?>
            <div class="success-banner show">
              <i class="bi bi-check-circle-fill"></i>
              <div>
                <h5>Recipe Submitted Successfully!</h5>
                <p>Your recipe has been saved. <a href="recipes.php" style="color:#155724;font-weight:700;">View all recipes →</a></p>
              </div>
            </div>
          <?php endif; ?>

          <!-- Error Banner -->
          <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4" style="border-radius:12px;font-size:0.88rem;">
              <i class="bi bi-exclamation-circle-fill"></i> <?= $error ?>
            </div>
          <?php endif; ?>

          <form method="POST" action="" id="addRecipeForm" novalidate>

            <!-- Section 1: Basic Info -->
            <div class="form-card">
              <h4 class="form-card-title">
                <span class="step-num">1</span> Basic Information
              </h4>
              <p style="font-size:0.88rem;color:var(--text-muted);margin-bottom:0;">Start with the basics — what's your recipe called?</p>
              <hr class="form-divider">

              <div class="mb-4">
                <label class="ce-label" for="recipeName">Recipe Name <span class="req">*</span></label>
                <input type="text" id="recipeName" name="recipeName" class="ce-input"
                  placeholder="e.g. Mum's Classic Lasagne"
                  value="<?= isset($_POST['recipeName']) ? htmlspecialchars($_POST['recipeName']) : '' ?>">
                <span class="invalid-feedback-ce" id="recipeNameError"></span>
              </div>

              <div class="mb-4">
                <label class="ce-label" for="category">Category <span class="req">*</span></label>
                <select id="category" name="category" class="ce-select">
                  <option value="">Select a category...</option>
                  <option value="Breakfast"    <?= (isset($_POST['category']) && $_POST['category']==='Breakfast')    ? 'selected':'' ?>>🍳 Breakfast</option>
                  <option value="Pasta"        <?= (isset($_POST['category']) && $_POST['category']==='Pasta')        ? 'selected':'' ?>>🍝 Pasta</option>
                  <option value="Vegetarian"   <?= (isset($_POST['category']) && $_POST['category']==='Vegetarian')   ? 'selected':'' ?>>🥗 Vegetarian</option>
                  <option value="Non-Vegetarian"<?= (isset($_POST['category']) && $_POST['category']==='Non-Vegetarian')? 'selected':'' ?>>🍗 Non-Vegetarian</option>
                  <option value="Dessert"      <?= (isset($_POST['category']) && $_POST['category']==='Dessert')      ? 'selected':'' ?>>🍮 Dessert</option>
                  <option value="Drinks"       <?= (isset($_POST['category']) && $_POST['category']==='Drinks')       ? 'selected':'' ?>>🥤 Drinks</option>
                  <option value="Baking"       <?= (isset($_POST['category']) && $_POST['category']==='Baking')       ? 'selected':'' ?>>🥖 Baking</option>
                  <option value="Other"        <?= (isset($_POST['category']) && $_POST['category']==='Other')        ? 'selected':'' ?>>🍽️ Other</option>
                </select>
                <span class="invalid-feedback-ce" id="categoryError"></span>
              </div>

              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="ce-label" for="cookTime">Cooking Time <span class="req">*</span></label>
                  <input type="text" id="cookTime" name="cookTime" class="ce-input"
                    placeholder="e.g. 30 minutes"
                    value="<?= isset($_POST['cookTime']) ? htmlspecialchars($_POST['cookTime']) : '' ?>">
                  <span class="invalid-feedback-ce" id="cookTimeError"></span>
                </div>
                <div class="col-md-6">
                  <label class="ce-label" for="servings">Servings <span class="req">*</span></label>
                  <input type="text" id="servings" name="servings" class="ce-input"
                    placeholder="e.g. 4 people"
                    value="<?= isset($_POST['servings']) ? htmlspecialchars($_POST['servings']) : '' ?>">
                  <span class="invalid-feedback-ce" id="servingsError"></span>
                </div>
              </div>

              <div class="mb-2">
                <label class="ce-label" for="description">Short Description <span class="req">*</span></label>
                <textarea id="description" name="description" class="ce-textarea" rows="3"
                  placeholder="Write a short, appetising description..."
                  maxlength="300"><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?></textarea>
                <span class="char-counter" id="descCounter">0 / 250</span>
                <span class="invalid-feedback-ce" id="descriptionError"></span>
              </div>
            </div>

            <!-- Section 2: Ingredients -->
            <div class="form-card">
              <h4 class="form-card-title"><span class="step-num">2</span> Ingredients</h4>
              <p style="font-size:0.88rem;color:var(--text-muted);margin-bottom:0;">List each ingredient on a new line.</p>
              <hr class="form-divider">
              <div class="mb-2">
                <label class="ce-label" for="ingredients">Ingredients List <span class="req">*</span></label>
                <textarea id="ingredients" name="ingredients" class="ce-textarea" rows="8"
                  placeholder="e.g.&#10;2 cups flour&#10;1 tsp baking powder&#10;3 eggs..."><?= isset($_POST['ingredients']) ? htmlspecialchars($_POST['ingredients']) : '' ?></textarea>
                <span class="field-hint"><i class="bi bi-info-circle"></i> One ingredient per line including quantities.</span>
                <span class="invalid-feedback-ce" id="ingredientsError"></span>
              </div>
            </div>

            <!-- Section 3: Steps -->
            <div class="form-card">
              <h4 class="form-card-title"><span class="step-num">3</span> Cooking Steps</h4>
              <p style="font-size:0.88rem;color:var(--text-muted);margin-bottom:0;">Walk through how to prepare the dish, step by step.</p>
              <hr class="form-divider">
              <div class="mb-2">
                <label class="ce-label" for="steps">Step-by-Step Instructions <span class="req">*</span></label>
                <textarea id="steps" name="steps" class="ce-textarea" rows="10"
                  placeholder="e.g.&#10;Step 1: Preheat oven to 180°C...&#10;Step 2: Mix flour and butter..."><?= isset($_POST['steps']) ? htmlspecialchars($_POST['steps']) : '' ?></textarea>
                <span class="invalid-feedback-ce" id="stepsError"></span>
              </div>
            </div>

            <!-- Section 4: About You -->
            <div class="form-card">
              <h4 class="form-card-title"><span class="step-num">4</span> About You</h4>
              <hr class="form-divider">
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="ce-label" for="authorName">Your Name <span class="req">*</span></label>
                  <input type="text" id="authorName" name="authorName" class="ce-input"
                    placeholder="e.g. Sithara Weerasinghe"
                    value="<?= isset($_POST['authorName']) ? htmlspecialchars($_POST['authorName']) : '' ?>">
                  <span class="invalid-feedback-ce" id="authorNameError"></span>
                </div>
                <div class="col-md-6">
                  <label class="ce-label" for="authorEmail">Email Address <span class="req">*</span></label>
                  <input type="email" id="authorEmail" name="authorEmail" class="ce-input"
                    placeholder="your@email.com"
                    value="<?= isset($_POST['authorEmail']) ? htmlspecialchars($_POST['authorEmail']) : '' ?>">
                  <span class="invalid-feedback-ce" id="authorEmailError"></span>
                </div>
              </div>
            </div>

            <!-- Submit -->
            <div class="submit-area">
              <div class="terms-check">
                <input type="checkbox" id="termsCheck" name="termsCheck">
                <label for="termsCheck">I confirm this is my own original recipe and give CookEase permission to display it.</label>
              </div>
              <span class="invalid-feedback-ce" id="termsError" style="display:none;margin-bottom:16px;">Please agree to the terms before submitting.</span>
              <div class="d-flex flex-wrap gap-3 align-items-center">
                <button type="submit" class="btn-submit-ce" id="submitBtn">
                  <i class="bi bi-send"></i> Submit Recipe
                </button>
                <button type="button" class="btn-reset-ce" id="resetBtn">
                  <i class="bi bi-arrow-counterclockwise"></i> Reset Form
                </button>
              </div>
            </div>

          </form>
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
  <script src="js/add-recipe.js"></script>
</body>
</html>
