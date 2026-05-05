# 🛒 GroceryCompare — Laravel + SQLite (XAMPP-Ready)

Price comparison and reservation system for Bangladesh's supermarkets (Chaldal, Shwapno, Meena Bazar).

---

## 📦 Simple steps to run on XAMPP (Windows)

1. **Install XAMPP** (PHP 8.2+) — if not installed → https://www.apachefriends.org/
2. Copy the entire `grocery-laravel` folder into XAMPP's `htdocs` folder.
   - Example: `C:\xampp\htdocs\grocery-laravel\`
3. Start **Apache** in the XAMPP Control Panel (MySQL is not needed, I used SQLite).
4. Open CMD/PowerShell and run the following commands:
   ```bash
   cd C:\xampp\htdocs\grocery-laravel
   C:\xampp\php\php.exe artisan migrate:fresh --seed
   C:\xampp\php\php.exe artisan serve
   ```
5. Go to browser: **http://localhost:8000**

> 💡 **One-click run:** Double-clicking the `START_SERVER.bat` file will also start the server.

---

## 🔑 Demo Accounts

| Role | Email | Password |
|---|---|---|
| **Super Admin** (sees all shops) | `admin@test.com` | `admin123` |
| **Shop Admin – Meena Bazar** | `meena@shop.com` | `@123456` |
| **Shop Admin – Shwapno** | `shwapno@shop.com` | `@123456` |
| **Shop Admin – Chaldal** | `chaldal@shop.com` | `@123456` |
| **Customer (access to all shops)** | `user@test.com` | `user123` |

---

## ✨ Main Features

### 1️⃣ Guest Access
- All products and prices can be viewed without login
- Clicking "Reserve Now" brings up the login/register modal

### 2️⃣ Multi-Shop Admin System
- Each shop has a separate admin
- Shop Admin can only view and manage their own shop's data, prices, and reservations
- Super Admin manages all shops + products + users

### 3️⃣ Universal Customer Access
- Compare prices and make reservations across all shops with one account

### 4️⃣ Forgot Password (OTP via Gmail SMTP)
- Login page → click "Forgot password?" → 6-digit OTP sent to email
- Verify OTP and set new password
- After login, change password anytime from the "Change Password" page

### 5️⃣ Reservation Cancellation with Reason
- Admin must select a reason when cancelling:
  - Out of stock
  - Product problem
  - Price Problem
  - Others issues
- User can see the reason on their Reservation History page

---

## 📧 Email (SMTP) Configuration

SMTP config is already set up in the `.env` file (using Gmail App Password).
To use your own Gmail, modify this section:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD="your-app-password"
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="GroceryCompare"
```

> To get a Gmail App Password: https://myaccount.google.com/apppasswords

---

## 🛠️ Tech Stack

- **Laravel 12** (PHP 8.2+)
- **SQLite** (database/database.sqlite)
- **Blade Templates** + **Tailwind CSS** (CDN)
- **FontAwesome** (CDN)

## 📁 Project Structure

```
grocery-laravel/
├── app/
│   ├── Http/Controllers/    (Auth, Dashboard, Admin)
│   ├── Mail/                (OtpMail.php)
│   ├── Models/              (User, Supermarket, Product, Price, Reservation)
│   └── Http/Middleware/     (AdminMiddleware)
├── database/
│   ├── migrations/          (SQLite schema)
│   ├── seeders/             (DatabaseSeeder.php)
│   └── database.sqlite      (SQLite DB)
├── resources/views/
│   ├── auth/                (login, register, forgot-password, verify-otp, reset-password, change-password)
│   ├── admin/               (dashboard with cancel-reason modal)
│   ├── emails/              (otp.blade.php)
│   ├── dashboard.blade.php  (guest + user dashboard)
│   └── reservations.blade.php
└── routes/web.php
```

---

## 🐛 Troubleshooting

- **`php` not found**: Use the path → `C:\xampp\php\php.exe artisan ...`
- **SQLite extension error**: Uncomment `extension=pdo_sqlite` and `extension=sqlite3` in php.ini
- **Port 8000 already in use**: `php artisan serve --port=8080`
- **Database empty**: Run `php artisan migrate:fresh --seed`

---

© 2026 GroceryCompare — Made for Bangladesh.
