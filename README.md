# NeHaStrore

A lightweight PHP 8.1+ / MySQL e-commerce starter for women's clothing and plastic kitchen/home products. Built for affordable Apache shared hosting; no framework or build step required.

## Features
- Responsive storefront, category filters, search, product details
- Session cart, quantity updates, COD checkout
- Customer registration/login and order history
- Admin login, product/category CRUD, order status updates
- PDO prepared statements, CSRF protection, password hashing
- SQL schema and deterministic demo seed data

## Setup
1. Create a MySQL database and import `database/schema.sql`.
2. Import `database/seeders/NeHaStrore_seed.sql`.
3. Copy `config/config.example.php` to `config/config.php` and set DB credentials.
4. Point Apache document root to this folder (or place it under `public_html`).
5. Ensure `uploads/products/` is writable by PHP.
6. Open `http://localhost/NeHaStrore/`.

Demo admin: `admin@nehastrore.local` / `Admin@12345`
Demo customer: `customer@nehastrore.local` / `Customer@12345`

Change demo passwords before deployment. Set `APP_ENV=production`, `APP_DEBUG=false`, use HTTPS, and keep `config/config.php` out of version control.

## Shared hosting
Works with PHP 8.1+, MySQL 5.7+/8.0+, Apache with mod_rewrite (optional). Bootstrap is loaded from jsDelivr CDN; download it locally if you need an offline deployment.

## Project structure
- `index.php`, `products.php`, `product.php`: storefront
- `cart.php`, `checkout.php`, `orders.php`: shopping flow
- `admin/`: protected admin screens
- `includes/`: shared layout and helpers
- `config/`: database and app configuration
- `database/`: schema and demo seeder