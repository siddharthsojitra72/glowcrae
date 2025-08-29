# 🌟 GLOWCARE - E-commerce Skincare Platform

A complete PHP-based e-commerce platform for skincare products with modern UI, user management, shopping cart, and order processing.

## 📋 Table of Contents
- [Features](#features)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Project Structure](#project-structure)
- [User Flow](#user-flow)
- [Admin Features](#admin-features)
- [API Endpoints](#api-endpoints)
- [Troubleshooting](#troubleshooting)

## ✨ Features

### 🛍️ E-commerce Core
- **Product Catalog**: Dynamic product display with categories
- **Shopping Cart**: Session-based cart with AJAX updates
- **Checkout System**: Complete order processing with user details
- **Order Management**: Order history and tracking
- **Wishlist**: Save favorite products for later

### 👤 User Management
- **Registration & Login**: Secure user authentication
- **User Dashboard**: Profile management and order history
- **Profile Updates**: Edit personal information and address
- **Account Security**: Password change and account deletion

### 🎨 Modern UI/UX
- **Responsive Design**: Bootstrap-based mobile-friendly interface
- **Interactive Elements**: AJAX cart updates, modals, toast notifications
- **Hero Carousel**: Dynamic product showcases
- **Filter System**: Browse products by categories
- **Modern Styling**: Clean, professional skincare brand aesthetic

### 🔧 Admin Panel
- **Product Management**: Add, edit, delete products
- **Category Management**: Organize product categories
- **Order Monitoring**: View and manage customer orders
- **User Overview**: Monitor registered users

## 🔧 Prerequisites

- **XAMPP/WAMP/LAMP** (Apache + PHP + SQLite)
- **PHP 7.4+**
- **SQLite 3**
- **Modern Web Browser**

## 🚀 Installation

### 1. Download & Setup
```bash
# Clone or download the project
git clone <repository-url>
# OR download ZIP and extract

# Move to web root (examples below)
```

#### Windows (XAMPP)
1. Extract the folder to `C:\xampp\htdocs\glowcrae`
2. Ensure the folder name is exactly `glowcrae`
3. If you use WAMP, place it in `C:\wamp64\www\glowcrae`

#### macOS
- Using XAMPP (VM or Native): `/Applications/XAMPP/xamppfiles/htdocs/glowcrae`
- Using built-in Apache: `/Library/WebServer/Documents/glowcrae` (then configure a vhost)

#### Linux
- LAMP default root: `/var/www/html/glowcrae`
- Or for XAMPP on Linux: `/opt/lampp/htdocs/glowcrae`

### 2. Start Web Server
- Start Apache from XAMPP/WAMP/MAMP control panel
- PHP SQLite is bundled with PHP (no DB service to start)

### 3. Access the Application
```
http://localhost/glowcrae
```

### 4. Quick Verification
- Visit `http://localhost/glowcrae` and ensure the homepage loads
- If you see errors, check permissions for the `data/` folder (see Troubleshooting)

## 🗄️ Database Setup

### Automatic Setup
The database will be created automatically when you first access the site.

### Manual Setup (if needed)
```bash
# Navigate to project directory
cd /xampp/htdocs/glowcrae

# Create database (if not exists)
php -r "
$db = new PDO('sqlite:data/glowcrae.sqlite');
$sql = file_get_contents('sql/schema.sql');
$db->exec($sql);
echo 'Database created successfully!';
"
```

### Database Schema
- **users**: User accounts and profiles
- **categories**: Product categories
- **products**: Product catalog
- **cart_items**: Shopping cart contents
- **orders**: Order information
- **order_items**: Order line items
- **reviews**: Product reviews
- **wishlist**: User wishlists
- **newsletter_subscribers**: Email subscriptions

For full details, open `sql/schema.sql`. Typical columns include primary keys, foreign keys, timestamps, and status fields suitable for e-commerce flows.

#### Inspect schema quickly
```bash
sqlite3 data/glowcrae.sqlite ".schema"
```

#### Seed data (optional)
If `schema.sql` includes inserts, they are applied automatically on first run. Otherwise, you can manually insert sample products via the Admin panel (see Admin Guide) or by executing SQL in SQLite.

## 📁 Project Structure

```
glowcrae/
├── assets/                 # Images and static assets
│   ├── *.jpg, *.png       # Product and hero images
│   └── *.svg              # Logo and icons
├── data/                  # Database storage
│   └── glowcrae.sqlite    # SQLite database
├── inc/                   # PHP includes
│   ├── db.php            # Database functions
│   ├── header.php        # Common header
│   ├── footer.php        # Common footer
│   └── init.php          # Initialization
├── js/                    # JavaScript files
│   └── theme.js          # Custom JS functionality
├── sql/                   # Database schema
│   └── schema.sql        # Database structure
├── *.php                 # Main application files
├── style.css             # Custom styles
├── bootstrap.min.css     # Bootstrap framework
└── bootstrap.bundle.min.js # Bootstrap JS
```

## ⚙️ Configuration

### PHP Requirements
- PHP 7.4+ with PDO SQLite enabled (default in most builds)
- Recommended `php.ini` settings:
  - `display_errors = On` for local development, Off in production
  - `session.save_path` writable by Apache/PHP
  - `file_uploads = On` if you plan to upload images via admin

### File & Directory Permissions
- `data/` must be writable by the web server
- On Windows, run Apache as a user with write access to `data/`
- On Linux/macOS:
```bash
chmod -R 755 /xampp/htdocs/glowcrae
chmod -R 775 /xampp/htdocs/glowcrae/data
```

### Base URL
The app assumes it is served from `/glowcrae`. If deploying under a different subdirectory or domain, ensure links and redirects are updated accordingly (via `.htaccess` or your vhost configuration).

## 🔄 User Flow

### 1. **Homepage Experience**
```
index.php → Hero carousel → Featured products → Newsletter signup
```

### 2. **Product Discovery**
```
best-sellers.php → Filter by category → View products → Product details
shop-by-concern.php → Browse by skin concerns
```

### 3. **Product Details**
```
product.php?id=X → View details → Add to cart → Continue shopping
```

### 4. **Shopping Process**
```
Add to Cart → cart.php → Update quantities → checkout.php → Order success
```

### 5. **User Account Journey**
```
register.php → Login → dashboard.php → Manage profile/orders
```

### 6. **Complete Purchase Flow**
```
Browse → Add to Cart → Login/Register → Checkout → Payment → Confirmation
```

## 🛡️ Admin Features

### Access Admin Panel
```
http://localhost/glowcrae/admin.php
```

### Admin Capabilities
- **Product Management**: CRUD operations for products
- **Category Management**: Add/edit product categories  
- **Order Overview**: Monitor customer orders
- **User Management**: View registered users

### Admin Guide
- Access: `http://localhost/glowcrae/admin.php`
- Initial admin user: Create a regular account, then promote it to admin via the database if required.

Promote a user to admin (replace `user@example.com` with your email):
```sql
-- Run inside sqlite3 shell
UPDATE users SET role = 'admin' WHERE email = 'user@example.com';
```

Common admin tasks:
- Add categories, then add products and assign categories
- Upload or reference product images under `assets/`
- Review orders and update order statuses as needed

## 🔌 API Endpoints

### AJAX Endpoints
- `add-to-cart.php` - Add products to cart
- `update-cart-quantity.php` - Update cart item quantities
- `toggle-wishlist.php` - Add/remove wishlist items
- `get-order-details.php` - Fetch order information
- `update-profile.php` - Update user profile
- `subscribe.php` - Newsletter subscription

### Authentication
- `login.php` - User login
- `register.php` - User registration
- `logout.php` - User logout
- `check-user.php` - Session validation

### Request/Response Examples

#### Add to Cart
Request:
```http
POST /glowcrae/add-to-cart.php
Content-Type: application/x-www-form-urlencoded

product_id=123&quantity=2
```
Response (JSON):
```json
{ "success": true, "cart_count": 3 }
```

#### Update Cart Quantity
```http
POST /glowcrae/update-cart-quantity.php

item_id=45&quantity=1
```
Response:
```json
{ "success": true, "item_total": 19.99, "cart_total": 54.97 }
```

#### Toggle Wishlist
```http
POST /glowcrae/toggle-wishlist.php

product_id=123
```
Response:
```json
{ "success": true, "in_wishlist": true }
```

#### Subscribe to Newsletter
```http
POST /glowcrae/subscribe.php

email=user@example.com
```
Response:
```json
{ "success": true }
```

Notes:
- Endpoints expect authenticated users where applicable (cart persistence, wishlist)
- Responses are JSON; handle errors by checking `success` and optional `message`

## 🎯 Key Features Walkthrough

### 🛒 Shopping Cart
1. **Add to Cart**: AJAX-powered, no page reload
2. **Cart Management**: Update quantities, remove items
3. **Persistent Cart**: Saved to database for logged-in users
4. **Cart Counter**: Real-time header updates

### 👤 User Dashboard
1. **Profile Management**: Edit personal information
2. **Order History**: View past purchases
3. **Address Management**: Update shipping details
4. **Account Security**: Change password, delete account

### 📱 Responsive Design
- **Mobile-First**: Optimized for all screen sizes
- **Touch-Friendly**: Large buttons and easy navigation
- **Fast Loading**: Optimized images and minimal JS

## 🔧 Troubleshooting

### Common Issues

**Database Connection Error**
```php
// Check if data/ directory exists and is writable
chmod 755 data/
chmod 664 data/glowcrae.sqlite
```

**Images Not Loading**
```
- Ensure assets/ folder has proper permissions
- Check image file names match database entries
- Verify XAMPP is serving static files correctly
```

**Session Issues**
```php
// Check PHP session configuration
session_start(); // Should be at top of each page
```

**AJAX Not Working**
```
- Check browser console for JavaScript errors
- Verify jQuery is loaded
- Ensure proper file paths in AJAX calls
```

### File Permissions
```bash
# Set proper permissions (Linux/Mac)
chmod -R 755 /xampp/htdocs/glowcrae
chmod -R 664 /xampp/htdocs/glowcrae/data/
```

### Windows-specific tips
- If you get a 403 Forbidden, ensure the folder is inside `htdocs` and inherited permissions allow read/execute for the Apache service user
- If sessions do not persist, verify antivirus is not blocking PHP temp/session files

### macOS/Linux SELinux/AppArmor
- On hardened systems, ensure Apache/PHP can write to `data/` (adjust SELinux/AppArmor profiles as needed)

### Enabling error logs
- In development, enable errors in `php.ini` or prepend in `inc/init.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 🚀 Deployment

### For Production
1. **Update Database Path**: Change SQLite path for production
2. **Security Headers**: Add proper security headers
3. **SSL Certificate**: Enable HTTPS
4. **Error Handling**: Set proper error reporting levels
5. **File Permissions**: Secure file and directory permissions

### Environment Configuration
```php
// In inc/init.php - add environment detection
$isProduction = ($_SERVER['SERVER_NAME'] !== 'localhost');
if ($isProduction) {
    error_reporting(0);
    ini_set('display_errors', 0);
}
```

### Apache Virtual Host (example)
```apache
<VirtualHost *:80>
    ServerName glowcrae.local
    DocumentRoot "/xampp/htdocs/glowcrae"
    <Directory "/xampp/htdocs/glowcrae">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Security Hardening
- Set correct file permissions and ownership
- Add security headers via `.htaccess` or Apache config (CSP, HSTS, X-Frame-Options)
- Keep PHP and Apache up to date
- Disable directory listing

### Performance
- Enable gzip/deflate
- Use caching headers for static assets in `assets/`
- Optimize images and minify CSS/JS

## 🧑‍💻 Development & Contributing

### Local development
- Place the project under your web root as described above
- Make changes and refresh the browser; PHP is interpreted at runtime

### Code style
- Prefer clear, readable PHP and minimal inline JS
- Keep shared layout in `inc/header.php` and `inc/footer.php`

### Contributing
1. Fork the repository
2. Create a feature branch
3. Commit with clear messages
4. Open a Pull Request describing changes and testing steps

## ✅ Testing & QA

Manual test checklist:
- Registration, login, logout flows
- Add to cart, update quantities, remove items
- Checkout flow up to order confirmation
- Wishlist toggle and persistence
- Profile updates and password change
- Admin: create/edit/delete products and categories

Browser support: test latest Chrome, Firefox, Edge, Safari

## 💾 Backup & Restore

### Backup
- Copy `data/glowcrae.sqlite`
- Copy `assets/` for product images

### Restore
- Place the files back in the same paths and ensure permissions are correct

## ❓ FAQ

**Q: Where is the database stored?**  
A: `data/glowcrae.sqlite` (SQLite file on disk).

**Q: How do I reset my admin password?**  
A: Update the user record in SQLite or implement a password reset endpoint; ensure hashing matches current implementation.

**Q: Can I use MySQL instead of SQLite?**  
A: The app targets SQLite by default. Porting to MySQL would require updating `inc/db.php` and schema.

**Q: How do I change the site name/logo?**  
A: Replace images in `assets/` and update branding in `inc/header.php` and `style.css`.

## 📞 Support

For issues or questions:
1. Check the troubleshooting section
2. Verify XAMPP is running properly
3. Check browser console for errors
4. Ensure proper file permissions

## 🎉 Getting Started

1. **Install XAMPP** and start Apache
2. **Extract project** to `/xampp/htdocs/glowcrae`
3. **Visit** `http://localhost/glowcrae`
4. **Register** a new account or browse as guest
5. **Explore** the admin panel at `/admin.php`

The platform is ready to use with sample products and full e-commerce functionality!
