# Laravel Custom eCommerce Project

A fully functional, modern eCommerce website built with Laravel 12, featuring custom authentication, a premium Bootstrap 5 gradient UI, and a complete admin panel. No starter kits (like Breeze or Jetstream) were used.

## Features Included
- **Frontend Shop**: Hero section, category filtering, search, pagination, product details.
- **Custom Authentication**: Manual login, registration, and logout logic.
- **Cart & Checkout**: Session-based cart simulation, checkout forms with order summary.
- **User Dashboard**: Order history tracking.
- **Admin Panel**: Dashboard analytics, Category/Product/Order management (CRUD) with image file uploads.
- **Database Architecture**: Users, Categories, Products, Carts, Orders, and Order Items tables.
- **Modern UI**: Custom CSS (`public/css/custom.css`) with hover states, transitions, glassmorphism elements, and gradients built on over Bootstrap 5.

## Step-by-step Setup Instructions

>**Prerequisites:** Make sure you have XAMPP (Apache & MySQL) running and Composer installed on your machine.

### 1. Database Configuration
1. Open XAMPP Control Panel and start **MySQL**.
2. Open your web browser and go to `http://localhost/phpmyadmin`.
3. Create a new database named `ecommerce`.
*(Alternatively, you can run `c:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS ecommerce;"` from terminal).*

### 2. Configure the Environment
1. The `.env` file is already configured to connect to the `ecommerce` database with user `root` and no password.
2. Ensure your `.env` file contains the correct `APP_URL` (e.g. `http://localhost/rashesh/public` or if running `artisan serve`, `http://localhost:8000`).

### 3. Run Migrations & Seeders
Run the following command in the project directory (`c:\xampp\htdocs\rashesh`) to create the database tables:
```bash
php artisan migrate
```

### 4. Link Storage for Product Images
Since the admin panel supports product image uploads, you need to link the storage directory to the public directory:
```bash
php artisan storage:link
```

### 5. Create an Admin User (Optional)
To test the admin panel, you will need a user with the `admin` role.
You can either manually change a user's role to `admin` in `phpMyAdmin` or run Laravel Tinker:
```bash
php artisan tinker
```
Then inside Tinker:
```php
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@example.com';
$user->password = Hash::make('password123');
$user->role = 'admin';
$user->save();
exit;
```

### 6. Run the Application
Finally, serve the application:
```bash
php artisan serve
```
Visit `http://localhost:8000` in your web browser.

- To access the **Storefront**, just navigate through the site.
- To access the **Admin Panel**, login with your admin account credentials and click the `Admin Panel` link in the navbar (or visit `/admin/dashboard`).

## Folder Structure Notes
- **Controllers**: `app/Http/Controllers/`
- **Models**: `app/Models/`
- **Views**: `resources/views/` (auth, layouts, admin, shop, cart, checkout, orders)
- **CSS**: `public/css/custom.css`
- **Routes**: `routes/web.php`
- **Middleware**: `app/Http/Middleware/` (AdminAuth.php, UserAuth.php)

Enjoy your fully custom Laravel eCommerce application!
