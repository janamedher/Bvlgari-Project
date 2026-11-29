# Bvlgari Perfumes

Online perfume store inspired by Bvlgari, built with PHP, MySQL, JavaScript and Bootstrap 5.

Academic project, not affiliated with Bulgari S.p.A.

## Features

- Home page with video hero, featured perfumes and the Roman heritage timeline
- Shop with search, category filter (Women / Men / Unisex) and sorting
- Product page with fragrance notes, stock status and related products
- Cart saved in the browser, with prices and stock re-checked from the server
- Checkout (guest or logged in), cash on delivery, order confirmation page
- Customer account: order history, profile and password change
- Contact form saved to the database
- Admin panel: dashboard, products (add / edit / hide / delete with image upload), orders and status, customers, messages

## Security

- Order totals are calculated on the server, prices sent from the browser are ignored
- Stock is updated inside a transaction so products can't be oversold
- CSRF tokens on all forms and API requests
- Prepared statements (PDO) and escaped output
- Hashed passwords, session regeneration on login, login attempt limit

## Structure

```
HashPlus/
├── index.php, shop.php, product.php, checkout.php, order-success.php
├── login.php, register.php, logout.php, contact.php, page.php
├── account/     customer pages
├── admin/       admin panel
├── api/         JSON endpoints
├── includes/    config loading, database, helpers, auth, products, orders
├── partials/    shared layout parts
├── config/      settings
├── database/    schema, installer, demo data
└── assets/      css, js, images, video
```

## Run locally

**XAMPP (MySQL)**

1. Put the `HashPlus` folder in `htdocs`
2. Start Apache and MySQL
3. Run `php database/install.php` (creates the database, tables, admin account and products)
4. Open http://localhost/HashPlus/

**SQLite (no database server needed)**

```bash
cd HashPlus
DB_DRIVER=sqlite php database/install.php
cd ..
DB_DRIVER=sqlite php -S localhost:8000
```

Then open http://localhost:8000/HashPlus/

Admin login: `admin` / `Admin@12345` (change it after the first login).

Custom database settings: copy `config/config.local.example.php` to `config/config.local.php`.
