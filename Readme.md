# 📦 Asset Management System
### College Mini Project — PHP + MySQL

A simple, clean, and fully functional web-based Asset Management System built with **PHP**, **MySQL**, and **vanilla CSS/JS**. Designed as a college mini project — minimal architecture, easy to understand, and easy to run locally.

---

## 🖥️ Tech Stack

| Layer      | Technology              |
|------------|-------------------------|
| Backend    | PHP 7.4+ (procedural)   |
| Database   | MySQL / MariaDB         |
| Frontend   | HTML5, CSS3, JavaScript |
| Server     | Apache (via XAMPP/WAMP) |
| Fonts      | DM Sans, JetBrains Mono |

---

## ✨ Features

- 🔐 **Login System** — Hardcoded session-based login (admin / admin123)
- 📊 **Dashboard** — Live stats: Total, Available, and In-Use asset counts
- 📦 **Asset Management** — Add and delete assets with status tracking
- 📤 **Assign Assets** — Assign available assets to users/students by name
- 📥 **Return Assets** — Mark assigned assets as returned in one click
- 📜 **Transaction History** — Full log of all assignments and returns
- 🛡️ **Security** — Input sanitization, SQL injection prevention, session guards
- 📱 **Responsive UI** — Mobile-friendly dark dashboard with hamburger menu

---

## 📁 File Structure

```
asset-manager/
│
├── db.php              ← Database connection (edit credentials here)
├── index.php           ← Login page + logout handler
├── dashboard.php       ← Stats overview + recent transactions
│
├── assets.php          ← View / add / delete assets
├── actions.php         ← All POST action handlers (backend logic)
│
├── assign.php          ← Assign asset to user / return asset
├── navbar.php          ← Shared navigation bar (included by all pages)
│
├── style.css           ← All styles (dark theme, responsive)
├── script.js           ← Hamburger menu, animations, confirmations
│
└── asset_manager.sql   ← Database schema + sample data
```

---

## 🗄️ Database Schema

### Table: `assets`

| Column | Type         | Description                        |
|--------|--------------|------------------------------------|
| id     | INT (PK, AI) | Auto-incremented primary key       |
| name   | VARCHAR(100) | Name of the asset                  |
| status | VARCHAR(20)  | `Available` or `In Use`            |

### Table: `transactions`

| Column        | Type         | Description                          |
|---------------|--------------|--------------------------------------|
| id            | INT (PK, AI) | Auto-incremented primary key         |
| asset_id      | INT (FK)     | References `assets.id`               |
| user_name     | VARCHAR(100) | Name of the person assigned          |
| assigned_date | DATE         | Date the asset was assigned          |
| return_date   | DATE / NULL  | Date returned; `NULL` if still in use |

> `asset_id` uses `ON DELETE CASCADE` — deleting an asset removes its transaction records automatically.

---

## 🚀 How to Run Locally

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) or [WAMP](https://www.wampserver.com/) installed
- PHP 7.4 or higher
- MySQL 5.7 or higher

---

### Step 1 — Place the project files

Copy the entire `asset-manager/` folder into your server's web root:

| Server | Web Root Path                    |
|--------|----------------------------------|
| XAMPP  | `C:\xampp\htdocs\asset-manager\` |
| WAMP   | `C:\wamp64\www\asset-manager\`   |
| Linux  | `/var/www/html/asset-manager/`   |

---

### Step 2 — Import the database

1. Start **Apache** and **MySQL** from XAMPP/WAMP control panel
2. Open your browser → go to `http://localhost/phpmyadmin`
3. Click **New** in the left sidebar → enter database name: `asset_manager` → click **Create**
4. Click the **Import** tab → click **Choose File** → select `asset_manager.sql`
5. Click **Go** — tables and sample data will be created

---

### Step 3 — Configure database credentials

Open `db.php` and update if needed:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // your MySQL username
define('DB_PASS', '');        // your MySQL password (blank for XAMPP default)
define('DB_NAME', 'asset_manager');
```

> XAMPP default: username `root`, password empty. WAMP may differ.

---

### Step 4 — Open in browser

```
http://localhost/asset-manager/
```

Login with:
```
Username: admin
Password: admin123
```

---

## 🔄 Application Flow

```
Login (index.php)
    │
    ▼
Dashboard (dashboard.php)
    ├── Total Assets
    ├── Available Assets
    ├── In Use Assets
    └── Recent Transactions
    │
    ├──► Asset Management (assets.php)
    │       ├── View all assets
    │       ├── Add new asset  ──► actions.php (add_asset)
    │       └── Delete asset   ──► actions.php (delete_asset)
    │
    └──► Assign / Return (assign.php)
            ├── Assign asset to user  ──► actions.php (assign_asset)
            │       └── status → "In Use"
            ├── Return asset          ──► actions.php (return_asset)
            │       └── status → "Available"
            └── View return history
```

---

## ⚙️ Backend Logic (actions.php)

All form submissions go to `actions.php` via `POST`. The `action` hidden field determines what runs:

| Action         | What it does                                                         |
|----------------|----------------------------------------------------------------------|
| `add_asset`    | Inserts new asset with status `Available`                            |
| `delete_asset` | Deletes asset only if status is `Available` (blocks In Use deletion) |
| `assign_asset` | Creates transaction record + sets asset status to `In Use`          |
| `return_asset` | Sets `return_date` on transaction + sets asset status to `Available` |

Both `assign_asset` and `return_asset` use **MySQL transactions** (`BEGIN` / `COMMIT` / `ROLLBACK`) to ensure both queries succeed or both fail together.

---

## 🔒 Security Notes

- All user inputs are sanitized using `mysqli::real_escape_string()`
- Input integers are cast with `intval()` to prevent injection
- Session guards on every page redirect unauthenticated users to login
- Assets in use cannot be deleted — enforced both in PHP and via logic checks
- Logout uses both `session_unset()` and `session_destroy()` for complete cleanup

> **Note:** This is a college mini project. For production use, switch to prepared statements (PDO), use password hashing (bcrypt), add CSRF tokens, and enforce HTTPS.

---

## 📸 Pages Overview

| Page           | URL                              | Description                          |
|----------------|----------------------------------|--------------------------------------|
| Login          | `index.php`                      | Session login form                   |
| Dashboard      | `dashboard.php`                  | Stats + recent transaction log       |
| Assets         | `assets.php`                     | Add/view/delete assets               |
| Assign/Return  | `assign.php`                     | Assign to user, return, view history |

---

## 👤 Default Credentials

| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `admin123` |

---

## 📝 License

Free to use for educational purposes. Built as a college mini project.