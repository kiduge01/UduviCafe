# 🍽️ UduviCafe — Online Food Ordering System

A complete PHP-only food ordering system with shared login page, client dashboard (3 pages), and admin dashboard.

---

## 📁 File Structure

```
uduvicafe/
├── index.php              ← Shared Login / Register page
├── logout.php
├── db.php                 ← Database config + auto-setup
├── session.php            ← Auth helpers
│
├── client/
│   ├── _nav.php           ← Shared client navbar
│   ├── menu.php           ← Page 1: Browse menu, add to cart
│   ├── cart.php           ← Page 2: Cart, checkout
│   └── orders.php         ← Page 3: My orders + status tracker
│
└── admin/
    ├── _nav.php            ← Shared admin sidebar
    ├── dashboard.php       ← Stats, recent orders, popular items
    ├── orders.php          ← All orders, status updates
    ├── menu.php            ← Add/Edit/Delete menu items
    ├── categories.php      ← Manage food categories
    └── customers.php       ← View registered customers
```

---

## ⚙️ Setup

### Requirements
- PHP 7.4+
- MySQL 5.7+ / MariaDB
- Apache or Nginx (XAMPP / WAMP / MAMP / Laragon)

### Steps
1. Copy the `uduvicafe/` folder into your web root (e.g. `htdocs/` for XAMPP)
2. Create a MySQL database named `uduvicafe` **or** let `db.php` auto-create it
3. Edit `db.php` if your MySQL credentials differ from defaults:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');       // change if needed
   define('DB_NAME', 'uduvicafe');
   ```
4. Open `http://localhost/uduvicafe/` in your browser
5. The database, tables, and sample data are created automatically on first load

---

## 🔑 Login Credentials

| Role   | Email                    | Password   |
|--------|--------------------------|------------|
| Admin  | admin@uduvicafe.com      | admin123   |
| Client | Register a new account   | your choice|

---

## ✨ Features

### Client Dashboard (3 Pages)
| Page        | Features |
|-------------|----------|
| **Menu**    | Browse all items, category filter, search, add to cart with quantity |
| **Cart**    | Update quantities, remove items, delivery address, special notes, checkout |
| **Orders**  | View all past orders, live status timeline, order details |

### Admin Dashboard
| Page           | Features |
|----------------|----------|
| **Dashboard**  | KPI stats (orders, revenue, customers), recent orders table, popular items |
| **Orders**     | Full order list, filter by status, view order details, one-click status advance |
| **Menu Items** | Add/edit/delete items, toggle availability, image URL support |
| **Categories** | Add/delete categories with emoji icons |
| **Customers**  | View all registered customers, order count & spend |

---

## 🎨 Design
- **Font**: Playfair Display (headings) + DM Sans (body)
- **Palette**: Espresso brown, amber gold, warm cream
- **Icons**: Font Awesome 6
- **Images**: Unsplash (no API key needed)
- Fully responsive on mobile & desktop
