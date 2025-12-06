# FoodExpress - Food Ordering System

A complete dynamic web application for food ordering, built with PHP, MySQL, and Bootstrap 5.

## Features

### Customer Features
- **User Authentication**: Register, login, logout with PHP sessions
- **Browse Menu**: View food items by category with search functionality
- **Shopping Cart**: Add items, update quantities, remove items
- **Checkout**: Complete orders with delivery information
- **Order Tracking**: View order history and status
- **Profile Management**: Update profile info, change password, upload profile picture

### Admin Features
- **Dashboard**: Overview of orders, revenue, and customers
- **Order Management**: View, update status, track orders
- **Menu Management**: Add, edit, delete menu items with images
- **Category Management**: Organize items by categories
- **User Management**: View users, promote to admin, delete accounts

## Technologies Used

- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Backend**: PHP 8+
- **Database**: MySQL
- **Icons**: Bootstrap Icons
- **Fonts**: Google Fonts (Poppins, Inter, Tajawal)

## Installation

### Requirements
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Web hosting with PHP & MySQL support

### Setup Steps

1. **Clone/Upload Files**
   ```bash
   git clone [repository-url]
   # or upload files to your web server
   ```

2. **Create Database**
   - Create a new MySQL database named `food_ordering_db`
   - Import the `database.sql` file:
   ```bash
   mysql -u username -p food_ordering_db < database.sql
   ```

3. **Configure Database Connection**
   - Open `config/database.php`
   - Update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'food_ordering_db');
   ```

4. **Set Permissions**
   ```bash
   chmod 755 uploads/
   chmod 755 uploads/menu/
   chmod 755 uploads/users/
   ```

5. **Access the Site**
   - Frontend: `http://your-domain.com/`
   - Admin Panel: `http://your-domain.com/admin/`

## Default Admin Account

- **Email**: admin@foodexpress.com
- **Password**: password

> ⚠️ **Important**: Change the admin password after first login!

## Project Structure

```
food_ordering_system/
├── admin/                  # Admin panel files
│   ├── dashboard.php       # Admin dashboard
│   ├── orders.php          # Order management
│   ├── menu-items.php      # Menu item management
│   ├── categories.php      # Category management
│   ├── users.php           # User management
│   └── admin.css           # Admin styles
├── ajax/                   # AJAX handlers
│   ├── add_to_cart.php
│   ├── update_cart.php
│   └── remove_from_cart.php
├── assets/
│   ├── css/
│   │   └── style.css       # Main stylesheet
│   ├── js/
│   │   └── main.js         # JavaScript functions
│   └── images/             # Static images
├── config/
│   └── database.php        # Database configuration
├── includes/
│   ├── header.php          # Common header
│   └── footer.php          # Common footer
├── uploads/
│   ├── menu/               # Menu item images
│   └── users/              # User profile images
├── index.php               # Homepage
├── menu.php                # Menu page
├── cart.php                # Shopping cart
├── checkout.php            # Checkout page
├── orders.php              # User orders
├── order-success.php       # Order confirmation
├── login.php               # Login page
├── register.php            # Registration page
├── profile.php             # User profile
├── contact.php             # Contact page
├── logout.php              # Logout handler
├── database.sql            # Database schema
└── README.md               # This file
```

## Features Implementation

### Authentication (PHP Sessions)
- Secure password hashing with `password_hash()`
- Session-based authentication
- Remember me functionality with cookies
- Role-based access control (user/admin)

### Database Operations (CRUD)
- **Create**: Add menu items, categories, orders, users
- **Read**: Fetch menu items, orders, user data
- **Update**: Edit items, update order status, profile updates
- **Delete**: Remove items, cancel orders

### File Upload
- Profile picture upload with validation
- Menu item image upload
- Supported formats: JPG, PNG, GIF, WebP
- File size limit: 2MB

### Reusable Components
- `includes/header.php` - Navigation, meta tags
- `includes/footer.php` - Footer, scripts
- `config/database.php` - Database connection, helper functions

## Security Features

- SQL injection prevention (prepared statements)
- XSS prevention (htmlspecialchars)
- CSRF protection
- Password hashing (bcrypt)
- Input validation and sanitization
- Session security

## Responsive Design

The website is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones

## Free Hosting Deployment

### InfinityFree
1. Create account at infinityfree.net
2. Create new hosting account
3. Upload files via File Manager or FTP
4. Create MySQL database
5. Import database.sql
6. Update database credentials

### 000webhost
1. Create account at 000webhost.com
2. Create new website
3. Upload files via File Manager
4. Create database in phpMyAdmin
5. Import database.sql
6. Update configuration

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify database credentials in `config/database.php`
   - Check if MySQL server is running

2. **File Upload Not Working**
   - Check folder permissions (755)
   - Verify PHP upload settings

3. **Session Not Working**
   - Check PHP session configuration
   - Ensure cookies are enabled

## Future Enhancements

- [ ] Payment gateway integration
- [ ] Email notifications
- [ ] Real-time order tracking
- [ ] Reviews and ratings
- [ ] Discount coupons
- [ ] Multi-language support
- [ ] Mobile app (React Native)

## License

This project is created for educational purposes as part of the Mini-Project Assignment for First Semester 2025/2026.

## Author

Created by Matrix Agent

---

**Happy Coding!** 🍕🍔🍟
