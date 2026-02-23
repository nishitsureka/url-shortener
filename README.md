# URL Shortener Service

## 🛠 Tech Stack

- PHP 8.1+
- Laravel 10+
- MySQL
- Laravel Breeze (for authentication)

---

## 📦 Installation Guide (Local Setup)

Follow these steps to run the project locally:

---

### 1️⃣ Clone Repository

```bash
git clone {repository url}
cd YOUR_REPOSITORY
```

---

### 2️⃣ Install Dependencies

```bash
composer install
npm install
npm run build

---

### 4️⃣ Configure Database

Update `.env` file:

For MySQL:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=url_shortener
DB_USERNAME=root
DB_PASSWORD=

---

### 5️⃣ Run Migrations & Seeders

```bash
php artisan migrate --seed
```

This will:
- Create all database tables
- Create SuperAdmin account

---

### 🔐 Default SuperAdmin Credentials

```
Email: superadmin@sembark.com
Password: password
```

(You can change these inside DatabaseSeeder)

---

### 6️⃣ Start Development Server

```bash
php artisan serve
```

Open:

```
http://127.0.0.1:8000
```

---

## 👥 Roles & Permissions

### SuperAdmin
- Can see all short URLs
- Cannot create short URLs
- Can invite Admins to new companies

### Admin
- Can create short URLs
- Can see all URLs within their company
- Can invite Admins & Members in their company

### Member
- Can create short URLs
- Can only see URLs created by themselves

---

## 🔗 Public Short URLs

All short URLs are publicly resolvable via:

```
/s/{code}
```

Example:

```
http://127.0.0.1:8000/s/ABC123
```

No authentication required.

---

## 🧪 Running Tests

Run all tests:

```bash
php artisan test
```

Run only feature tests:

```bash
 php artisan test --filter=ShortUrlTest
```

