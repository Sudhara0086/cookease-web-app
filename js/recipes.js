/*
   CookEase — recipes.js
   JS Features:
   - Dynamic Content Updates (live search)
   - Category Filtering (no page reload)
   - Results count update
   - Event Handling (filter buttons, search)
*/

document.addEventListener('DOMContentLoaded', () => {

  /* Recipe Data */
  const recipes = [
    {
      id: 1,
      name: 'Classic Fluffy Pancakes',
      category: 'breakfast',
      categoryLabel: 'Breakfast',
      time: '20 min',
      difficulty: 'Easy',
      description: 'Golden, fluffy pancakes perfect for lazy mornings. Light, airy, and topped with maple syrup.',
      image: 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400&h=300&fit=crop',
      ingredients: ['2 cups all-purpose flour','2 tbsp sugar','1 tsp baking powder','½ tsp baking soda','½ tsp salt','2 eggs','1½ cups buttermilk','3 tbsp melted butter','1 tsp vanilla extract'],
      steps: ['Mix flour, sugar, baking powder, baking soda, and salt in a bowl.','In another bowl, whisk eggs, buttermilk, melted butter, and vanilla.','Fold wet ingredients into dry until just combined (lumps are fine).','Heat a non-stick pan over medium heat and lightly grease it.','Pour ¼ cup batter per pancake. Cook until bubbles form, then flip.','Cook another 1–2 minutes until golden. Serve with maple syrup.']
    },
    {
      id: 2,
      name: 'Creamy Pasta Carbonara',
      category: 'pasta',
      categoryLabel: 'Pasta',
      time: '25 min',
      difficulty: 'Medium',
      description: 'A rich Italian classic with eggs, cheese, and crispy bacon — no cream needed.',
      image: 'https://images.unsplash.com/photo-1611270629569-8b357cb88da9?w=400&h=300&fit=crop',
      ingredients: ['400g spaghetti','200g pancetta or bacon','4 egg yolks','100g Parmesan cheese (grated)','2 cloves garlic','Black pepper to taste','Salt for pasta water'],
      steps: ['Cook spaghetti in salted boiling water until al dente. Reserve 1 cup pasta water.','Fry pancetta with garlic until crispy.','Whisk egg yolks with Parmesan and black pepper.','Drain pasta and add to pan with pancetta (off the heat).','Add egg mixture, tossing quickly and adding pasta water to loosen.','Serve immediately with extra Parmesan and black pepper.']
    },
    {
      id: 3,
      name: 'Fresh Garden Salad',
      category: 'vegetarian',
      categoryLabel: 'Vegetarian',
      time: '10 min',
      difficulty: 'Easy',
      description: 'A crisp, colourful salad loaded with garden vegetables and a tangy lemon dressing.',
      image: 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400&h=300&fit=crop',
      ingredients: ['2 cups mixed greens','1 cucumber (sliced)','1 cup cherry tomatoes','½ red onion (thinly sliced)','½ cup feta cheese','¼ cup olives','3 tbsp olive oil','2 tbsp lemon juice','Salt and pepper'],
      steps: ['Wash and dry all vegetables thoroughly.','Combine greens, cucumber, tomatoes, onion, and olives in a bowl.','Crumble feta cheese over the top.','Whisk olive oil and lemon juice with salt and pepper.','Drizzle dressing over salad just before serving.','Toss gently and serve immediately.']
    },
    {
      id: 4,
      name: 'Chocolate Lava Cake',
      category: 'dessert',
      categoryLabel: 'Dessert',
      time: '30 min',
      difficulty: 'Medium',
      description: 'Decadent molten chocolate cakes with a warm, flowing centre. Pure indulgence.',
      image: 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=400&h=300&fit=crop',
      ingredients: ['200g dark chocolate','100g butter','3 eggs','3 egg yolks','100g icing sugar','60g all-purpose flour','Cocoa powder (for dusting)','Vanilla ice cream (to serve)'],
      steps: ['Preheat oven to 200°C. Grease 4 ramekins and dust with cocoa powder.','Melt chocolate and butter together in a double boiler.','Beat eggs, egg yolks, and sugar until thick and pale.','Fold chocolate mixture into egg mixture, then fold in flour.','Pour into prepared ramekins and refrigerate for 30 minutes.','Bake for 10–12 minutes until edges are set but centre is soft.','Rest 1 minute, run a knife around the edge, and invert onto a plate.','Serve immediately with ice cream.']
    },
    {
      id: 5,
      name: 'Mango Lassi',
      category: 'drinks',
      categoryLabel: 'Drinks',
      time: '5 min',
      difficulty: 'Easy',
      description: 'A refreshing Indian yoghurt-based drink with sweet mango and a hint of cardamom.',
      image: 'https://images.unsplash.com/photo-1553361371-9b22f78e8b1d?w=400&h=300&fit=crop',
      ingredients: ['2 ripe mangoes (peeled and chopped)','1 cup plain yoghurt','½ cup cold milk','2 tbsp sugar (or to taste)','¼ tsp cardamom powder','Ice cubes','Pinch of salt'],
      steps: ['Add mango pieces to a blender.','Add yoghurt, milk, sugar, cardamom, and salt.','Blend until smooth and creamy.','Add ice cubes and blend again briefly.','Taste and adjust sweetness.','Pour into glasses and serve chilled.']
    },
    {
      id: 6,
      name: 'Chicken Curry',
      category: 'non-vegetarian',
      categoryLabel: 'Non-Veg',
      time: '50 min',
      difficulty: 'Medium',
      description: 'A warming, aromatic curry with tender chicken in a rich, spiced tomato-cream sauce.',
      image: 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=400&h=300&fit=crop',
      ingredients: ['500g chicken (cut into pieces)','2 large onions (diced)','3 tomatoes (chopped)','3 cloves garlic (minced)','1 tsp ginger (grated)','2 tbsp curry powder','1 tsp cumin','1 tsp coriander','½ cup cream','3 tbsp oil','Salt to taste','Fresh coriander (to garnish)'],
      steps: ['Heat oil in a large pan. Fry onions until golden.','Add garlic and ginger, cook for 2 minutes.','Stir in curry powder, cumin, and coriander. Cook 1 minute.','Add tomatoes and cook until soft and oil separates.','Add chicken and stir to coat with the sauce.','Cover and cook on medium heat for 25–30 minutes.','Stir in cream and simmer for 5 more minutes.','Garnish with fresh coriander. Serve with rice or naan.']
    },
    {
      id: 7,
      name: 'Avocado Toast',
      category: 'vegetarian',
      categoryLabel: 'Vegetarian',
      time: '10 min',
      difficulty: 'Easy',
      description: 'Creamy avocado on crusty toasted bread with chilli flakes and a squeeze of lemon.',
      image: 'https://images.unsplash.com/photo-1541519227354-08fa5d50c820?w=400&h=300&fit=crop',
      ingredients: ['2 slices sourdough bread','1 ripe avocado','1 tbsp lemon juice','Salt and pepper','Chilli flakes','2 eggs (optional, poached)','Cherry tomatoes (to serve)'],
      steps: ['Toast the bread until golden and crispy.','Scoop avocado into a bowl and mash with lemon juice, salt, and pepper.','Spread the avocado mixture generously onto the toast.','Sprinkle with chilli flakes.','Top with poached eggs if using.','Serve with cherry tomatoes on the side.']
    },
    {
      id: 8,
      name: 'Honey Sriracha Wings',
      category: 'non-vegetarian',
      categoryLabel: 'Non-Veg',
      time: '45 min',
      difficulty: 'Medium',
      description: 'Crispy baked chicken wings tossed in a sweet, sticky, and spicy honey sriracha glaze.',
      image: 'https://images.unsplash.com/photo-1527477396000-e27163b481c2?w=400&h=300&fit=crop',
      ingredients: ['1kg chicken wings','2 tbsp olive oil','1 tsp garlic powder','Salt and pepper','3 tbsp honey','2 tbsp sriracha sauce','1 tbsp soy sauce','1 tbsp butter','Sesame seeds (to garnish)'],
      steps: ['Preheat oven to 220°C. Line a baking tray with foil.','Toss wings in olive oil, garlic powder, salt, and pepper.','Bake for 40–45 minutes, flipping halfway through.','Meanwhile, mix honey, sriracha, soy sauce, and butter in a small pan.','Simmer sauce over low heat for 3–4 minutes until slightly thickened.','Toss baked wings in the sauce until fully coated.','Garnish with sesame seeds and serve immediately.']
    },
    {
      id: 9,
      name: 'Shakshuka',
      category: 'breakfast',
      categoryLabel: 'Breakfast',
      time: '30 min',
      difficulty: 'Easy',
      description: 'Eggs poached in a spiced tomato and pepper sauce — a bold and satisfying one-pan dish.',
      image: 'https://images.unsplash.com/photo-1590412200988-a436970781fa?w=400&h=300&fit=crop',
      ingredients: ['6 large eggs','2 cans crushed tomatoes','1 red pepper (diced)','1 onion (diced)','4 cloves garlic','2 tsp cumin','2 tsp paprika','1 tsp chilli flakes','3 tbsp olive oil','Fresh parsley','Feta cheese (optional)'],
      steps: ['Heat olive oil in a large skillet over medium heat.','Sauté onion and red pepper until softened (about 5 minutes).','Add garlic, cumin, paprika, and chilli flakes. Cook 1 minute.','Pour in crushed tomatoes. Season with salt and pepper.','Simmer for 10 minutes until sauce thickens.','Make wells in the sauce and crack eggs into them.','Cover and cook on low for 8 minutes until whites are set.','Garnish with parsley and feta. Serve with crusty bread.']
    },
    {
      id: 10,
      name: 'Classic Tiramisu',
      category: 'dessert',
      categoryLabel: 'Dessert',
      time: '4 hrs',
      difficulty: 'Hard',
      description: 'The iconic Italian dessert — espresso-soaked ladyfingers layered with mascarpone cream.',
      image: 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400&h=300&fit=crop',
      ingredients: ['300g ladyfinger biscuits','500g mascarpone cheese','4 egg yolks','100g caster sugar','300ml strong espresso (cooled)','3 tbsp coffee liqueur (optional)','200ml heavy cream','Cocoa powder (for dusting)'],
      steps: ['Whisk egg yolks and sugar until pale and thick.','Fold mascarpone into egg mixture until smooth.','Whip cream to soft peaks and fold into mascarpone mixture.','Mix espresso with liqueur (if using) in a shallow dish.','Quickly dip ladyfingers into coffee mixture and arrange in a dish.','Spread half the mascarpone cream over the biscuits.','Repeat with another layer of dipped biscuits and cream.','Dust generously with cocoa powder and refrigerate 4+ hours before serving.']
    }
  ];

  /* DOM references */
  const grid        = document.getElementById('recipesGrid');
  const noResults   = document.getElementById('noResults');
  const resultsInfo = document.getElementById('resultsInfo');
  const searchInput = document.getElementById('recipeSearch');
  const filterBtns  = document.querySelectorAll('.filter-btn');

  if (!grid) return; // only run on recipes page

  let currentFilter = 'all';
  let currentSearch = '';

  /* Render all cards initially */
  renderRecipes(recipes);

  /* Search (live as user types) */
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      currentSearch = this.value.trim().toLowerCase();
      applyFilters();
    });
  }

  /* Category filter buttons */
  filterBtns.forEach(btn => {
    btn.addEventListener('click', function () {
      filterBtns.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      currentFilter = this.dataset.filter;
      applyFilters();
    });
  });

  /* Apply both search + filter */
  function applyFilters() {
    const filtered = recipes.filter(r => {
      const matchesCategory = currentFilter === 'all' || r.category === currentFilter;
      const matchesSearch   = r.name.toLowerCase().includes(currentSearch) ||
                              r.description.toLowerCase().includes(currentSearch) ||
                              r.categoryLabel.toLowerCase().includes(currentSearch);
      return matchesCategory && matchesSearch;
    });
    renderRecipes(filtered);
  }

  /* Render recipes to grid */
  function renderRecipes(list) {
    grid.innerHTML = '';

    if (list.length === 0) {
      noResults.classList.add('visible');
      resultsInfo.innerHTML = 'Showing <span>0</span> recipes';
      return;
    }

    noResults.classList.remove('visible');
    resultsInfo.innerHTML = `Showing <span>${list.length}</span> recipe${list.length !== 1 ? 's' : ''}`;

    list.forEach((recipe, index) => {
      const col = document.createElement('div');
      col.className = 'col-xl-3 col-lg-4 col-md-6 reveal';
      col.style.animationDelay = `${index * 0.05}s`;
      col.innerHTML = buildCardHTML(recipe);
      grid.appendChild(col);

      // Trigger reveal with slight delay for animation
      setTimeout(() => col.classList.add('visible'), 50 + index * 60);

      // Attach modal trigger
      col.querySelector('.btn-view').addEventListener('click', () => openModal(recipe));
    });
  }

  /* Build card HTML */
  function buildCardHTML(r) {
    return `
      <div class="ce-card home-recipe-card" data-category="${r.category}">
        <div class="ce-card-img">
          <img src="${r.image}" alt="${r.name}" loading="lazy">
          <span class="card-badge">${r.categoryLabel}</span>
          <span class="card-time"><i class="bi bi-clock"></i> ${r.time}</span>
        </div>
        <div class="ce-card-body">
          <h5>${r.name}</h5>
          <p>${r.description}</p>
          <div class="ce-card-footer">
            <span class="card-difficulty"><i class="bi bi-bar-chart-fill"></i> ${r.difficulty}</span>
            <button class="btn-view">View Recipe <i class="bi bi-arrow-right"></i></button>
          </div>
        </div>
      </div>`;
  }

  /* Modal */
  const modalEl        = document.getElementById('recipeModal');
  const modalTitle     = document.getElementById('modalTitle');
  const modalImg       = document.getElementById('modalImg');
  const modalCategory  = document.getElementById('modalCategory');
  const modalTime      = document.getElementById('modalTime');
  const modalDiff      = document.getElementById('modalDiff');
  const modalIngList   = document.getElementById('modalIngredients');
  const modalStepsList = document.getElementById('modalSteps');

  function openModal(recipe) {
    modalTitle.textContent     = recipe.name;
    modalImg.src               = recipe.image;
    modalImg.alt               = recipe.name;
    modalCategory.textContent  = recipe.categoryLabel;
    modalTime.textContent      = recipe.time;
    modalDiff.textContent      = recipe.difficulty;

    modalIngList.innerHTML = recipe.ingredients.map(i => `<li>${i}</li>`).join('');
    modalStepsList.innerHTML = recipe.steps.map(s => `<li>${s}</li>`).join('');

    const bsModal = new bootstrap.Modal(modalEl);
    bsModal.show();
  }

});
