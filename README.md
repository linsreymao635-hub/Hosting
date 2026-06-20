# Full Stack E-Commerce System
### Laravel + Vue.js | By Teacher YEN YON

---

## 📁 Project Structure

```
ecommerce/
├── backend/                        # Laravel API + Admin Panel
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Admin/
│   │   │   │   │   └── all_admin_controllers.php   ← Dashboard, Category, Product, Order
│   │   │   │   └── Api/
│   │   │   │       └── all_api_controllers.php     ← Auth, Product, Wishlist, Cart, Order, Review
│   │   │   └── Middleware/
│   │   │       └── AdminMiddleware.php              ← Admin guard
│   │   └── Models/
│   │       └── all_models.php                      ← All Eloquent models
│   ├── database/migrations/
│   │   └── all_migrations.php                      ← All DB tables
│   ├── resources/views/
│   │   └── admin_views.blade.php                   ← All Blade admin views
│   └── routes/
│       └── all_routes.php                          ← API + Web routes
│
└── frontend/                       # Vue.js Customer Website
    ├── src/
    │   ├── main.js + router/index.js               ← App entry + routes
    │   ├── store/index.js                          ← Vuex (auth, cart)
    │   ├── style.css                               ← Global styles
    │   ├── App.vue                                 ← Root component
    │   ├── components/
    │   │   └── all_components.vue                  ← Navbar, Footer, ProductCard
    │   └── views/
    │       ├── main_views.vue                      ← Home, Products, ProductDetail, Login, Register
    │       └── auth_views.vue                      ← Cart, Wishlist, Checkout, Orders, Profile
    ├── package.json
    └── vite.config.js
```

---

## 🛠️ SETUP INSTRUCTIONS

### STEP 1 — Create Laravel Project

```bash
composer create-project laravel/laravel ecommerce-backend
cd ecommerce-backend
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### STEP 2 — Configure `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_db
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost:3000
SESSION_DOMAIN=localhost
```

### STEP 3 — Copy Migration Files

Copy each migration from `all_migrations.php` into separate files:
- `2024_01_01_000001_create_categories_table.php`
- `2024_01_01_000002_create_products_table.php`
- `2024_01_01_000003_create_wishlists_table.php`
- `2024_01_01_000004_create_carts_table.php`
- `2024_01_01_000005_create_orders_table.php`
- `2024_01_01_000006_create_reviews_table.php`

Also add `is_admin` column to users migration:
```php
$table->boolean('is_admin')->default(false);
```

Run migrations:
```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
php artisan storage:link
```

### STEP 4 — Copy Models

Create these files from `all_models.php`:
- `app/Models/Category.php`
- `app/Models/Product.php`
- `app/Models/Wishlist.php`
- `app/Models/Cart.php`
- `app/Models/Order.php`
- `app/Models/OrderItem.php`
- `app/Models/Review.php`
- Add `HasApiTokens` + relations to existing `User.php`

### STEP 5 — Copy Controllers

**API Controllers** (`app/Http/Controllers/Api/`):
- `AuthController.php`
- `ProductController.php`
- `WishlistController.php`
- `CartController.php`
- `OrderController.php`
- `ReviewController.php`

**Admin Controllers** (`app/Http/Controllers/Admin/`):
- `AdminAuthController.php`
- `DashboardController.php`
- `CategoryController.php`
- `ProductController.php`
- `OrderController.php`

### STEP 6 — Set Up Routes

Replace `routes/api.php` and `routes/web.php` with content from `all_routes.php`.

### STEP 7 — Register Admin Middleware

**Laravel 11** — in `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias(['admin' => \App\Http\Middleware\AdminMiddleware::class]);
})
```

**Laravel 10** — in `app/Http/Kernel.php`:
```php
'admin' => \App\Http\Middleware\AdminMiddleware::class,
```

### STEP 8 — Add Sanctum to API middleware

In `bootstrap/app.php` (Laravel 11):
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->statefulApi();
})
```

### STEP 9 — Copy Blade Views

Copy the views from `admin_views.blade.php` into:
```
resources/views/admin/
├── layout.blade.php
├── login.blade.php
├── dashboard.blade.php
├── categories/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
├── products/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
└── orders/
    ├── index.blade.php
    └── show.blade.php
```

### STEP 10 — Start Laravel

```bash
php artisan serve
# Running at http://localhost:8000
```

---

## 🖥️ FRONTEND SETUP

### STEP 11 — Create Vue Project

```bash
npm create vite@latest ecommerce-frontend -- --template vue
cd ecommerce-frontend
npm install axios vue-router@4 vuex@4
```

### STEP 12 — Copy Vue Files

Copy each section from the Vue files:
- `src/main.js` → entry point + axios config
- `src/router/index.js` → routes
- `src/store/index.js` → Vuex store
- `src/style.css` → global styles
- `src/App.vue` → root
- `src/components/Navbar.vue`, `Footer.vue`, `ProductCard.vue`
- `src/views/` → all page components

### STEP 13 — Start Vue Dev Server

```bash
npm run dev
# Running at http://localhost:3000
```

---

## 🔑 Default Admin Login

```
URL:      http://localhost:8000/admin/login
Email:    admin@admin.com
Password: password
```

---

## 📡 API Endpoints Summary

### Public (no token needed)
| Method | URL | Description |
|--------|-----|-------------|
| GET | /api/categories | List all categories |
| GET | /api/products | List/search products |
| GET | /api/products/{id} | Product details |
| GET | /api/products/{id}/reviews | Product reviews |
| POST | /api/register | Register user |
| POST | /api/login | Login user |

### Protected (Bearer token required)
| Method | URL | Description |
|--------|-----|-------------|
| POST | /api/logout | Logout |
| GET | /api/profile | Get profile |
| PUT | /api/profile | Update profile |
| PUT | /api/change-password | Change password |
| GET/POST/DELETE | /api/wishlist | Wishlist CRUD |
| GET/POST/PUT/DELETE | /api/cart | Cart CRUD |
| POST | /api/checkout | Place order |
| GET | /api/orders | Order history |
| GET | /api/orders/{id} | Order details |
| POST | /api/products/{id}/reviews | Add review |

---

## ✅ Features Checklist

### Admin Panel
- [x] Admin login (protected)
- [x] Dashboard with stats
- [x] Category CRUD
- [x] Product CRUD (with image upload)
- [x] Order list + detail + status update
- [x] Pagination

### API
- [x] JWT-style auth via Sanctum
- [x] Public product & category APIs
- [x] Protected wishlist, cart, checkout, orders, profile
- [x] Search, filter by category, price range

### Vue Frontend
- [x] Home page with hero + categories + featured products
- [x] Product listing with filters
- [x] Product detail + image
- [x] Login / Register
- [x] Wishlist (add/remove)
- [x] Cart (add/update qty/remove)
- [x] Checkout with address
- [x] Order history + detail
- [x] Profile (edit info + change password)
- [x] Route guards (auth/guest)
- [x] Token stored in localStorage
- [x] Axios with auto Bearer token

### Bonus Features
- [x] Product search + category filter + price range filter
- [x] Pagination
- [x] Order status tracking (pending/processing/completed/cancelled)
- [x] Product reviews with star rating

---

## 📝 Test with Postman

1. POST `/api/register` → get token
2. Add `Authorization: Bearer {token}` header
3. POST `/api/cart` with `{"product_id": 1, "quantity": 2}`
4. POST `/api/checkout` with `{"shipping_address": "123 Street"}`
5. GET `/api/orders` → see order history
