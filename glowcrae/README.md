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

# Move to XAMPP htdocs
mv glowcrae /xampp/htdocs/
```

### 2. Start XAMPP
- Open XAMPP Control Panel
- Start **Apache** service
- SQLite is built into PHP (no separate service needed)

### 3. Access the Application
```
http://localhost/glowcrae
```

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
