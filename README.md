# 🚀 Laravel API Backend

Backend API built with Laravel.

---

# 📦 Tech Stack

- PHP >= 8.1
- Laravel 11
- MySQL / PostgreSQL
- Laravel Sanctum (API Authentication)
- Spatie Laravel Activitylog
- Spatie Permission (optional, if used)

---

# 📦 Installed Packages

Below are the main packages used in this project:

## 🔐 Authentication
- laravel/sanctum 

## 📜 Activity Logging
- spatie/laravel-activitylog

## 🔑 Role & Permission (Optional)
- spatie/laravel-permission

---

# ⚙️ System Requirements

Make sure your system has:

- PHP >= 8.1
- Composer
- MySQL or PostgreSQL
- Node.js

---

# 🚀 Installation Guide

Follow these steps after cloning the repository.

---

## 1️⃣ Clone Repository

```bash
git clone https://github.com/your-username/your-repository.git
cd your-repository
```

---

## 2️⃣ Install PHP Dependencies

```bash
composer install
```

---

## 3️⃣ Copy Environment File

```bash
cp .env.example .env
```

If using Windows:

```bash
copy .env.example .env
```

---

## 4️⃣ Generate Application Key 🔐

```bash
php artisan key:generate
```

---

## 5️⃣ Configure Database

Edit `.env` file:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=
```

---

## 6️⃣ Run Database Migration

```bash
php artisan migrate
```

If using seeders:

```bash
php artisan db:seed
```

---

## 7️⃣ Create Storage Link (For File Upload)

```bash
php artisan storage:link
```

---

## 8️⃣ Clear Cache & Optimize

```bash
php artisan optimize:clear
composer dump-autoload
```

---

## 9️⃣ Run Development Server

```bash
php artisan serve
```

Application will run at:

```
http://127.0.0.1:8000
```

---

# 📜 Sanctum Setup (If Needed)

If Sanctum is not published yet:

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

# Install Breeze
composer require laravel/breeze --dev

# Install Breeze dengan API stack (Sanctum)
php artisan breeze:install api

# Install dependencies
npm install
npm run build

# Jalankan migration
php artisan migrate

---

# 📜 Activity Log Setup

This project uses:

spatie/laravel-activitylog

If reinstalling manually:

```bash
composer require spatie/laravel-activitylog
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider"
php artisan migrate
```

---

# 🔑 Permission Setup (If Used)

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

---

# 🛠️ Useful Commands

Clear cache:

```bash
php artisan optimize:clear
```

Regenerate autoload:

```bash
composer dump-autoload
```

Run queue worker:

```bash
php artisan queue:work
```

Create new controller:

```bash
php artisan make:controller ExampleController
```

Create new model with migration:

```bash
php artisan make:model Example -m
```

---

# 🔒 Production Setup

Before deploying:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

# 👨‍💻 Author

Arya Pratama
