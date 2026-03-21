# 👨‍🍳 CookEase — Interactive Digital Recipe Book

## Student Details
| # | Name | Registration Number |
|---|---|---|
| 1 | W. P. S. P. Weerasinghe | ICT/2023/018 |
| 2 | M. M. F. Thahoora Mirzan | ICT/2023/019 |

| Field | Details |
|---|---|
| **Subject** | ICT 2204 – Web Technologies |
| **Project** | Mini Project — Phase 02 & 03 |
| **University** | Rajarata University of Sri Lanka |
| **Department** | Department of Computing |

---

## 📖 Project Description

CookEase is a modern, interactive Digital Recipe Book web application built using HTML, CSS, Bootstrap 5, JavaScript, PHP, and MySQL. The application allows users to browse recipes, filter them by category, search by name, submit their own recipes, register and log in to an account, and send messages through a contact form.

The theme was selected to provide a practical and engaging platform that demonstrates front-end and back-end web development skills as required by the ICT 2204 Web Technologies module.

---

## 🚀 How to Run the Project (Phase 03 — XAMPP)

1. Download and install **XAMPP** from [apachefriends.org](https://www.apachefriends.org)
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**
3. Copy the project folder into:
   ```
   C:\xampp\htdocs\cookease
   ```
4. Open your browser and go to:
   ```
   http://localhost/phpmyadmin
   ```
5. Create a new database named **`cookease_db`**
6. Click the **Import** tab, choose `database.sql` from the project folder, and click **Go**
7. Open the project in your browser:
   ```
   http://localhost/cookease/index.php
   ```

---

## 🗄️ How to Import the Database

1. Open `http://localhost/phpmyadmin`
2. Click **"New"** on the left sidebar
3. Enter database name: `cookease_db` and click **Create**
4. Click on `cookease_db` in the left sidebar
5. Click the **Import** tab at the top
6. Click **"Choose File"** and select `database.sql` from the project folder
7. Click **Go**
8. You should see a success message — all tables are now created

---

## 📄 Pages & Features

### Phase 02 — Front-End
| Page | File | Features |
|---|---|---|
| Home | `index.php` | Carousel, category filtering, animated counters, scroll reveal |
| Recipes | `recipes.php` | Live search, category filter, recipe modals |
| Add Recipe | `add-recipe.php` | Form with full JS validation, saves to database |

### Phase 03 — Back-End
| Page | File | Features |
|---|---|---|
| Register | `auth/register.php` | User registration with hashed password |
| Login | `auth/login.php` | Session-based user login |
| Logout | `auth/logout.php` | Destroys session and redirects |
| Dashboard | `dashboard.php` | Shows user info and their submitted recipes |
| Contact | `contact.php` | Contact form that saves messages to database |

---

## ⚙️ JavaScript Features (Phase 02)

| Feature | Description |
|---|---|
| **Dynamic Content Updates** | Live search and category filtering on Recipes page — updates instantly without page reload |
| **Interactive Image Slider** | Bootstrap Carousel on Home page with 4 auto-playing slides |
| **Form Validation** | Full custom validation — required fields, email regex, min/max length, real-time character counter |
| **Smooth Scrolling** | Navbar anchor links scroll smoothly with correct offset for fixed navbar |
| **Event Handling** | Category pill clicks, filter buttons, hover effects, scroll-to-top button, animated counters |

---

## 🗃️ Database Tables (Phase 03)

### `users`
| Column | Type | Description |
|---|---|---|
| id | INT AUTO_INCREMENT | Primary key |
| username | VARCHAR(50) | Unique username |
| email | VARCHAR(100) | Unique email address |
| password | VARCHAR(255) | Hashed password (password_hash) |
| created_at | TIMESTAMP | Registration date |

### `recipes`
| Column | Type | Description |
|---|---|---|
| id | INT AUTO_INCREMENT | Primary key |
| title | VARCHAR(150) | Recipe name |
| category | VARCHAR(50) | Recipe category |
| cook_time | VARCHAR(50) | Cooking time |
| servings | VARCHAR(50) | Number of servings |
| description | TEXT | Short description |
| ingredients | TEXT | Ingredients list |
| steps | TEXT | Cooking instructions |
| author_name | VARCHAR(100) | Submitter's name |
| author_email | VARCHAR(100) | Submitter's email |
| user_id | INT | Foreign key to users table |
| created_at | TIMESTAMP | Submission date |

### `messages`
| Column | Type | Description |
|---|---|---|
| id | INT AUTO_INCREMENT | Primary key |
| name | VARCHAR(100) | Sender's name |
| email | VARCHAR(100) | Sender's email |
| subject | VARCHAR(200) | Message subject |
| message | TEXT | Message content |
| created_at | TIMESTAMP | Sent date |

---

## 📁 File Structure

```
cookease/
├── index.php               → Home page
├── recipes.php             → Recipe listing page
├── add-recipe.php          → Add recipe form
├── contact.php             → Contact form
├── dashboard.php           → User dashboard
├── database.sql            → MySQL database export
├── README.md               → Project documentation
├── auth/
│   ├── login.php           → User login
│   ├── register.php        → User registration
│   └── logout.php          → Logout and session destroy
├── includes/
│   ├── db.php              → Database connection
│   └── functions.php       → Helper functions
├── css/
│   └── style.css           → All custom styles and animations
├── js/
│   ├── main.js             → Shared JS (navbar, scroll, counters, filtering)
│   ├── recipes.js          → Recipes page (live search, filtering, modals)
│   └── add-recipe.js       → Form validation and submission
└── images/                 → Image assets
```

---

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Page structure and content |
| CSS3 | Custom styling, animations, responsive layout |
| Bootstrap 5.3.2 | Responsive grid, navbar, modals, carousel |
| Bootstrap Icons 1.11.3 | Icon library |
| JavaScript (Vanilla) | Interactivity and dynamic content |
| PHP | Server-side scripting and backend logic |
| MySQL | Database management |
| Google Fonts | Playfair Display + Nunito typography |
| XAMPP | Local development server |
| GitHub | Version control and hosting |

---

© 2024 CookEase · ICT 2204 Web Technologies · Rajarata University of Sri Lanka
