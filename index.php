<?php session_start(); require_once "includes/functions.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CookEase – Digital Recipe Book</title>
  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- ══════════════════════════════════════
       NAVBAR
  ══════════════════════════════════════ -->
  <nav class="navbar navbar-expand-lg ce-navbar fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        👨‍🍳 Cook<span>Ease</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="recipes.php">Recipes</a></li>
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

  <!-- ══════════════════════════════════════
       HERO
  ══════════════════════════════════════ -->
  <section class="ce-hero" id="home">
    <div class="container">
      <div class="row align-items-center g-5">

        <!-- Left: Text -->
        <div class="col-lg-6">
          <div class="hero-badge">
            <i class="bi bi-stars"></i> Your Digital Recipe Book
          </div>
          <h1 class="hero-title">
            Cook with <em>Confidence</em>,<br>Eat with Joy
          </h1>
          <p class="hero-subtitle">
            Discover hundreds of delicious recipes, filter by category, and share your own creations with the CookEase community.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="recipes.php" class="btn-primary-ce">
              <i class="bi bi-search"></i> Browse Recipes
            </a>
            <a href="add-recipe.php" class="btn-outline-ce">
              <i class="bi bi-plus-circle"></i> Add Yours
            </a>
          </div>
          <!-- Stats — counters animated by JS -->
          <div class="hero-stats">
            <div class="stat-item">
              <span class="stat-number" data-target="120" data-suffix="+">0</span>
              <span class="stat-label">Recipes</span>
            </div>
            <div class="stat-item">
              <span class="stat-number" data-target="8" data-suffix="">0</span>
              <span class="stat-label">Categories</span>
            </div>
            <div class="stat-item">
              <span class="stat-number" data-target="340" data-suffix="+">0</span>
              <span class="stat-label">Happy Cooks</span>
            </div>
          </div>
        </div>

        <!-- Right: Carousel -->
        <div class="col-lg-6">
          <div class="hero-visual reveal">
            <div class="hero-carousel-wrap">
              <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3500">
                <div class="carousel-inner">

                  <div class="carousel-item active">
                    <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=600&h=400&fit=crop" alt="Pancakes">
                    <div class="carousel-caption-ce">
                      <h5>Classic Fluffy Pancakes</h5>
                      <p>Golden &amp; fluffy — perfect for Sunday mornings</p>
                    </div>
                  </div>

                  <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1611270629569-8b357cb88da9?w=600&h=400&fit=crop" alt="Pasta">
                    <div class="carousel-caption-ce">
                      <h5>Creamy Pasta Carbonara</h5>
                      <p>Rich Italian classic with crispy pancetta</p>
                    </div>
                  </div>

                  <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=600&h=400&fit=crop" alt="Curry">
                    <div class="carousel-caption-ce">
                      <h5>Aromatic Chicken Curry</h5>
                      <p>Warming spices in a rich tomato sauce</p>
                    </div>
                  </div>

                  <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=600&h=400&fit=crop" alt="Lava Cake">
                    <div class="carousel-caption-ce">
                      <h5>Chocolate Lava Cake</h5>
                      <p>Decadent molten centre — pure indulgence</p>
                    </div>
                  </div>

                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon"></span>
                </button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════
       MARQUEE STRIP
  ══════════════════════════════════════ -->
  <div class="marquee-strip">
    <div class="marquee-track">
      <span class="marquee-item"><span class="marquee-dot"></span>Breakfast</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Pasta</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Desserts</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Vegetarian</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Non-Veg</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Drinks</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Quick Meals</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Baking</span>
      <!-- duplicate for seamless loop -->
      <span class="marquee-item"><span class="marquee-dot"></span>Breakfast</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Pasta</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Desserts</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Vegetarian</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Non-Veg</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Drinks</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Quick Meals</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Baking</span>
    </div>
  </div>

  <!-- ══════════════════════════════════════
       FEATURED RECIPES
  ══════════════════════════════════════ -->
  <section class="section-pad" id="featured">
    <div class="container">

      <div class="text-center mb-2 reveal">
        <span class="section-label">Our Collection</span>
        <h2 class="section-title">Featured Recipes</h2>
        <p class="section-subtitle mx-auto">Browse our top picks across every category — from quick bites to showstopper desserts.</p>
      </div>

      <!-- Category Pills (JS filtering) -->
      <div class="category-pills reveal" style="margin-top:2rem;">
        <button class="cat-pill active" data-filter="all"><span class="pill-icon">🍽️</span> All</button>
        <button class="cat-pill" data-filter="breakfast"><span class="pill-icon">🍳</span> Breakfast</button>
        <button class="cat-pill" data-filter="pasta"><span class="pill-icon">🍝</span> Pasta</button>
        <button class="cat-pill" data-filter="vegetarian"><span class="pill-icon">🥗</span> Vegetarian</button>
        <button class="cat-pill" data-filter="non-vegetarian"><span class="pill-icon">🍗</span> Non-Veg</button>
        <button class="cat-pill" data-filter="dessert"><span class="pill-icon">🍮</span> Dessert</button>
        <button class="cat-pill" data-filter="drinks"><span class="pill-icon">🥤</span> Drinks</button>
      </div>

      <!-- Recipe Cards Grid -->
      <div class="row g-4" id="homeRecipesGrid">

        <!-- Pancakes -->
        <div class="col-xl-4 col-lg-4 col-md-6 reveal">
          <div class="ce-card home-recipe-card" data-category="breakfast">
            <div class="ce-card-img">
              <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&h=300&fit=crop" alt="Pancakes" loading="lazy">
              <span class="card-badge">Breakfast</span>
              <span class="card-time"><i class="bi bi-clock"></i> 20 min</span>
            </div>
            <div class="ce-card-body">
              <h5>Classic Fluffy Pancakes</h5>
              <p>Golden, fluffy pancakes perfect for lazy mornings — light, airy, and topped with maple syrup.</p>
              <div class="ce-card-footer">
                <span class="card-difficulty"><i class="bi bi-bar-chart-fill"></i> Easy</span>
                <button class="btn-view" data-bs-toggle="modal" data-bs-target="#modalPancakes">View Recipe <i class="bi bi-arrow-right"></i></button>
              </div>
            </div>
          </div>
        </div>

        <!-- Pasta -->
        <div class="col-xl-4 col-lg-4 col-md-6 reveal">
          <div class="ce-card home-recipe-card" data-category="pasta">
            <div class="ce-card-img">
              <img src="https://images.unsplash.com/photo-1611270629569-8b357cb88da9?w=400&h=300&fit=crop" alt="Pasta" loading="lazy">
              <span class="card-badge">Pasta</span>
              <span class="card-time"><i class="bi bi-clock"></i> 25 min</span>
            </div>
            <div class="ce-card-body">
              <h5>Creamy Pasta Carbonara</h5>
              <p>A rich Italian classic with eggs, cheese, and crispy bacon — absolutely no cream needed.</p>
              <div class="ce-card-footer">
                <span class="card-difficulty"><i class="bi bi-bar-chart-fill"></i> Medium</span>
                <button class="btn-view" data-bs-toggle="modal" data-bs-target="#modalPasta">View Recipe <i class="bi bi-arrow-right"></i></button>
              </div>
            </div>
          </div>
        </div>

        <!-- Salad -->
        <div class="col-xl-4 col-lg-4 col-md-6 reveal">
          <div class="ce-card home-recipe-card" data-category="vegetarian">
            <div class="ce-card-img">
              <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400&h=300&fit=crop" alt="Salad" loading="lazy">
              <span class="card-badge">Vegetarian</span>
              <span class="card-time"><i class="bi bi-clock"></i> 10 min</span>
            </div>
            <div class="ce-card-body">
              <h5>Fresh Garden Salad</h5>
              <p>A crisp, colourful salad loaded with fresh garden vegetables and a tangy lemon dressing.</p>
              <div class="ce-card-footer">
                <span class="card-difficulty"><i class="bi bi-bar-chart-fill"></i> Easy</span>
                <button class="btn-view" data-bs-toggle="modal" data-bs-target="#modalSalad">View Recipe <i class="bi bi-arrow-right"></i></button>
              </div>
            </div>
          </div>
        </div>

        <!-- Lava Cake -->
        <div class="col-xl-4 col-lg-4 col-md-6 reveal">
          <div class="ce-card home-recipe-card" data-category="dessert">
            <div class="ce-card-img">
              <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=400&h=300&fit=crop" alt="Lava Cake" loading="lazy">
              <span class="card-badge">Dessert</span>
              <span class="card-time"><i class="bi bi-clock"></i> 30 min</span>
            </div>
            <div class="ce-card-body">
              <h5>Chocolate Lava Cake</h5>
              <p>Decadent molten chocolate cakes with a warm, flowing centre — pure indulgence.</p>
              <div class="ce-card-footer">
                <span class="card-difficulty"><i class="bi bi-bar-chart-fill"></i> Medium</span>
                <button class="btn-view" data-bs-toggle="modal" data-bs-target="#modalLava">View Recipe <i class="bi bi-arrow-right"></i></button>
              </div>
            </div>
          </div>
        </div>

        <!-- Lassi -->
        <div class="col-xl-4 col-lg-4 col-md-6 reveal">
          <div class="ce-card home-recipe-card" data-category="drinks">
            <div class="ce-card-img">
              <img src="https://images.unsplash.com/photo-1553361371-9b22f78e8b1d?w=400&h=300&fit=crop" alt="Lassi" loading="lazy">
              <span class="card-badge">Drinks</span>
              <span class="card-time"><i class="bi bi-clock"></i> 5 min</span>
            </div>
            <div class="ce-card-body">
              <h5>Mango Lassi</h5>
              <p>A refreshing Indian yoghurt-based drink with sweet mango and a hint of cardamom.</p>
              <div class="ce-card-footer">
                <span class="card-difficulty"><i class="bi bi-bar-chart-fill"></i> Easy</span>
                <button class="btn-view" data-bs-toggle="modal" data-bs-target="#modalLassi">View Recipe <i class="bi bi-arrow-right"></i></button>
              </div>
            </div>
          </div>
        </div>

        <!-- Curry -->
        <div class="col-xl-4 col-lg-4 col-md-6 reveal">
          <div class="ce-card home-recipe-card" data-category="non-vegetarian">
            <div class="ce-card-img">
              <img src="https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=400&h=300&fit=crop" alt="Curry" loading="lazy">
              <span class="card-badge">Non-Veg</span>
              <span class="card-time"><i class="bi bi-clock"></i> 50 min</span>
            </div>
            <div class="ce-card-body">
              <h5>Chicken Curry</h5>
              <p>A warming, aromatic curry with tender chicken in a rich, spiced tomato-cream sauce.</p>
              <div class="ce-card-footer">
                <span class="card-difficulty"><i class="bi bi-bar-chart-fill"></i> Medium</span>
                <button class="btn-view" data-bs-toggle="modal" data-bs-target="#modalCurry">View Recipe <i class="bi bi-arrow-right"></i></button>
              </div>
            </div>
          </div>
        </div>

      </div><!-- /row -->

      <div class="text-center mt-5 reveal">
        <a href="recipes.php" class="btn-primary-ce">
          View All Recipes <i class="bi bi-arrow-right"></i>
        </a>
      </div>

    </div>
  </section>

  <!-- ══════════════════════════════════════
       FEATURES / HOW IT WORKS
  ══════════════════════════════════════ -->
  <section class="section-pad" id="about" style="background:#fff;">
    <div class="container">
      <div class="text-center mb-5 reveal">
        <span class="section-label">How It Works</span>
        <h2 class="section-title">Simple, Delicious, Yours</h2>
        <p class="section-subtitle mx-auto">CookEase makes it easy to find, explore, and share recipes you love.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 reveal">
          <div class="feature-card">
            <div class="feature-icon">🔍</div>
            <h5>Browse Recipes</h5>
            <p>Search through our growing collection of recipes — filter by category or keyword to find exactly what you need.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="feature-card">
            <div class="feature-icon">🗂️</div>
            <h5>Filter by Category</h5>
            <p>Whether it's a quick breakfast or an indulgent dessert, our category filters make browsing fast and fun.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="feature-card">
            <div class="feature-icon">📖</div>
            <h5>View Full Recipe</h5>
            <p>Tap any card to instantly open the full recipe — ingredients, step-by-step instructions, and timing all in one place.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="feature-card">
            <div class="feature-icon">✍️</div>
            <h5>Share Your Recipe</h5>
            <p>Got a recipe you love? Submit it using our simple form and share it with the whole CookEase community.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════
       CTA BANNER
  ══════════════════════════════════════ -->
  <section class="ce-cta">
    <div class="container text-center">
      <div class="reveal">
        <h2 class="mb-3">Have a Recipe to Share?</h2>
        <p class="mb-4">Join our community and contribute your favourite dishes for everyone to enjoy.</p>
        <a href="add-recipe.php" class="btn-cta-white">
          <i class="bi bi-pencil-square"></i> Submit a Recipe
        </a>
      </div>
    </div>
  </section>

  <!-- ══════════════════════════════════════
       FOOTER
  ══════════════════════════════════════ -->
  <footer class="ce-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="footer-brand">👨‍🍳 Cook<span>Ease</span></div>
          <p>Your go-to digital recipe book. Discover, cook, and share delicious meals with ease.</p>
        </div>
        <div class="col-lg-2 col-6">
          <p class="footer-heading">Navigate</p>
          <ul class="footer-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="recipes.php">Recipes</a></li>
            <li><a href="add-recipe.php">Add Recipe</a></li>
          </ul>
        </div>
        <div class="col-lg-2 col-6">
          <p class="footer-heading">Categories</p>
          <ul class="footer-links">
            <li><a href="recipes.php">Breakfast</a></li>
            <li><a href="recipes.php">Vegetarian</a></li>
            <li><a href="recipes.php">Desserts</a></li>
            <li><a href="recipes.php">Drinks</a></li>
          </ul>
        </div>
        <div class="col-lg-4">
          <p class="footer-heading">About CookEase</p>
          <p>A web application developed as part of the Web Technologies mini project at the Faculty of Technology.</p>
        </div>
      </div>
      <hr class="footer-divider">
      <p class="footer-copy text-center">© 2024 CookEase · W. P. S. P. Weerasinghe · ICT/2023/018</p>
    </div>
  </footer>

  <!-- Scroll to top button -->
  <button id="scrollTopBtn" title="Back to top"><i class="bi bi-arrow-up"></i></button>

  <!-- ══════════════════════════════════════
       MODALS
  ══════════════════════════════════════ -->

  <!-- Pancakes Modal -->
  <div class="modal fade ce-modal" id="modalPancakes" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Classic Fluffy Pancakes</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=700&h=300&fit=crop" alt="Pancakes" class="modal-recipe-img">
          <div class="modal-meta">
            <span class="meta-tag"><i class="bi bi-tag"></i> Breakfast</span>
            <span class="meta-tag"><i class="bi bi-clock"></i> 20 min</span>
            <span class="meta-tag"><i class="bi bi-bar-chart-fill"></i> Easy</span>
            <span class="meta-tag"><i class="bi bi-people"></i> Serves 4</span>
          </div>
          <h6 class="modal-section-title">Ingredients</h6>
          <ul class="ingredients-list">
            <li>2 cups all-purpose flour</li>
            <li>2 tbsp sugar</li>
            <li>1 tsp baking powder</li>
            <li>½ tsp baking soda</li>
            <li>½ tsp salt</li>
            <li>2 eggs</li>
            <li>1½ cups buttermilk</li>
            <li>3 tbsp melted butter</li>
            <li>1 tsp vanilla extract</li>
          </ul>
          <h6 class="modal-section-title">Instructions</h6>
          <ol class="steps-list">
            <li>Mix flour, sugar, baking powder, baking soda, and salt in a large bowl.</li>
            <li>In another bowl, whisk eggs, buttermilk, melted butter, and vanilla.</li>
            <li>Fold wet ingredients into dry ingredients until just combined — lumps are fine.</li>
            <li>Heat a non-stick pan over medium heat and lightly grease it.</li>
            <li>Pour ¼ cup batter per pancake. Cook until bubbles form on the surface, then flip.</li>
            <li>Cook another 1–2 minutes until golden. Serve warm with maple syrup.</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Pasta Modal -->
  <div class="modal fade ce-modal" id="modalPasta" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Creamy Pasta Carbonara</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="https://images.unsplash.com/photo-1611270629569-8b357cb88da9?w=700&h=300&fit=crop" alt="Pasta" class="modal-recipe-img">
          <div class="modal-meta">
            <span class="meta-tag"><i class="bi bi-tag"></i> Pasta</span>
            <span class="meta-tag"><i class="bi bi-clock"></i> 25 min</span>
            <span class="meta-tag"><i class="bi bi-bar-chart-fill"></i> Medium</span>
            <span class="meta-tag"><i class="bi bi-people"></i> Serves 4</span>
          </div>
          <h6 class="modal-section-title">Ingredients</h6>
          <ul class="ingredients-list">
            <li>400g spaghetti</li>
            <li>200g pancetta or bacon</li>
            <li>4 egg yolks</li>
            <li>100g Parmesan cheese (grated)</li>
            <li>2 cloves garlic</li>
            <li>Black pepper to taste</li>
            <li>Salt for pasta water</li>
          </ul>
          <h6 class="modal-section-title">Instructions</h6>
          <ol class="steps-list">
            <li>Cook spaghetti in salted boiling water until al dente. Reserve 1 cup pasta water before draining.</li>
            <li>Fry pancetta with garlic over medium heat until crispy.</li>
            <li>Whisk egg yolks with Parmesan and a generous amount of black pepper.</li>
            <li>Drain pasta and add to the pan with pancetta — remove from heat.</li>
            <li>Add egg mixture and toss quickly, adding pasta water gradually to create a silky sauce.</li>
            <li>Serve immediately with extra Parmesan and freshly cracked pepper.</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Salad Modal -->
  <div class="modal fade ce-modal" id="modalSalad" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Fresh Garden Salad</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=700&h=300&fit=crop" alt="Salad" class="modal-recipe-img">
          <div class="modal-meta">
            <span class="meta-tag"><i class="bi bi-tag"></i> Vegetarian</span>
            <span class="meta-tag"><i class="bi bi-clock"></i> 10 min</span>
            <span class="meta-tag"><i class="bi bi-bar-chart-fill"></i> Easy</span>
            <span class="meta-tag"><i class="bi bi-people"></i> Serves 2</span>
          </div>
          <h6 class="modal-section-title">Ingredients</h6>
          <ul class="ingredients-list">
            <li>2 cups mixed greens</li>
            <li>1 cucumber (sliced)</li>
            <li>1 cup cherry tomatoes</li>
            <li>½ red onion (thinly sliced)</li>
            <li>½ cup feta cheese</li>
            <li>¼ cup olives</li>
            <li>3 tbsp olive oil</li>
            <li>2 tbsp lemon juice</li>
            <li>Salt and pepper to taste</li>
          </ul>
          <h6 class="modal-section-title">Instructions</h6>
          <ol class="steps-list">
            <li>Wash and dry all vegetables thoroughly.</li>
            <li>Combine greens, cucumber, tomatoes, red onion, and olives in a large bowl.</li>
            <li>Crumble feta cheese over the top.</li>
            <li>Whisk together olive oil and lemon juice with salt and pepper.</li>
            <li>Drizzle the dressing over the salad just before serving.</li>
            <li>Toss gently and serve immediately.</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Lava Cake Modal -->
  <div class="modal fade ce-modal" id="modalLava" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Chocolate Lava Cake</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=700&h=300&fit=crop" alt="Lava Cake" class="modal-recipe-img">
          <div class="modal-meta">
            <span class="meta-tag"><i class="bi bi-tag"></i> Dessert</span>
            <span class="meta-tag"><i class="bi bi-clock"></i> 30 min</span>
            <span class="meta-tag"><i class="bi bi-bar-chart-fill"></i> Medium</span>
            <span class="meta-tag"><i class="bi bi-people"></i> Serves 4</span>
          </div>
          <h6 class="modal-section-title">Ingredients</h6>
          <ul class="ingredients-list">
            <li>200g dark chocolate</li>
            <li>100g butter</li>
            <li>3 whole eggs</li>
            <li>3 egg yolks</li>
            <li>100g icing sugar</li>
            <li>60g all-purpose flour</li>
            <li>Cocoa powder (for dusting)</li>
            <li>Vanilla ice cream (to serve)</li>
          </ul>
          <h6 class="modal-section-title">Instructions</h6>
          <ol class="steps-list">
            <li>Preheat oven to 200°C. Grease 4 ramekins and dust with cocoa powder.</li>
            <li>Melt chocolate and butter together in a double boiler, stirring until smooth.</li>
            <li>Beat eggs, egg yolks, and icing sugar until thick and pale.</li>
            <li>Fold the chocolate mixture into the egg mixture, then gently fold in flour.</li>
            <li>Pour batter into prepared ramekins and refrigerate for 30 minutes.</li>
            <li>Bake for 10–12 minutes until edges are set but the centre is still soft.</li>
            <li>Rest for 1 minute, run a knife around the edge, then invert onto a plate.</li>
            <li>Serve immediately with a scoop of vanilla ice cream.</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Lassi Modal -->
  <div class="modal fade ce-modal" id="modalLassi" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Mango Lassi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="https://images.unsplash.com/photo-1553361371-9b22f78e8b1d?w=700&h=300&fit=crop" alt="Lassi" class="modal-recipe-img">
          <div class="modal-meta">
            <span class="meta-tag"><i class="bi bi-tag"></i> Drinks</span>
            <span class="meta-tag"><i class="bi bi-clock"></i> 5 min</span>
            <span class="meta-tag"><i class="bi bi-bar-chart-fill"></i> Easy</span>
            <span class="meta-tag"><i class="bi bi-people"></i> Serves 2</span>
          </div>
          <h6 class="modal-section-title">Ingredients</h6>
          <ul class="ingredients-list">
            <li>2 ripe mangoes (peeled and chopped)</li>
            <li>1 cup plain yoghurt</li>
            <li>½ cup cold milk</li>
            <li>2 tbsp sugar (or to taste)</li>
            <li>¼ tsp cardamom powder</li>
            <li>Ice cubes</li>
            <li>Pinch of salt</li>
          </ul>
          <h6 class="modal-section-title">Instructions</h6>
          <ol class="steps-list">
            <li>Add mango pieces to a blender.</li>
            <li>Add yoghurt, cold milk, sugar, cardamom powder, and a pinch of salt.</li>
            <li>Blend on high until smooth and creamy.</li>
            <li>Add ice cubes and blend again briefly.</li>
            <li>Taste and adjust sweetness as needed.</li>
            <li>Pour into glasses and serve chilled.</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Curry Modal -->
  <div class="modal fade ce-modal" id="modalCurry" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Chicken Curry</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=700&h=300&fit=crop" alt="Curry" class="modal-recipe-img">
          <div class="modal-meta">
            <span class="meta-tag"><i class="bi bi-tag"></i> Non-Veg</span>
            <span class="meta-tag"><i class="bi bi-clock"></i> 50 min</span>
            <span class="meta-tag"><i class="bi bi-bar-chart-fill"></i> Medium</span>
            <span class="meta-tag"><i class="bi bi-people"></i> Serves 4</span>
          </div>
          <h6 class="modal-section-title">Ingredients</h6>
          <ul class="ingredients-list">
            <li>500g chicken (cut into pieces)</li>
            <li>2 large onions (diced)</li>
            <li>3 tomatoes (chopped)</li>
            <li>3 cloves garlic (minced)</li>
            <li>1 tsp ginger (grated)</li>
            <li>2 tbsp curry powder</li>
            <li>1 tsp cumin</li>
            <li>½ cup cream</li>
            <li>3 tbsp oil</li>
            <li>Fresh coriander (to garnish)</li>
          </ul>
          <h6 class="modal-section-title">Instructions</h6>
          <ol class="steps-list">
            <li>Heat oil in a large pan over medium heat. Fry onions until golden.</li>
            <li>Add garlic and ginger, cook for 2 minutes until fragrant.</li>
            <li>Stir in curry powder and cumin. Cook for 1 minute.</li>
            <li>Add tomatoes and cook until soft and oil begins to separate.</li>
            <li>Add chicken pieces and stir to coat with the sauce.</li>
            <li>Cover and cook on medium heat for 25–30 minutes until chicken is cooked.</li>
            <li>Stir in cream and simmer for 5 more minutes.</li>
            <li>Garnish with fresh coriander. Serve with rice or naan bread.</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom JS -->
  <script src="js/main.js"></script>
</body>
</html>
