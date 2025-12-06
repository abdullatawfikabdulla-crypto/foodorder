-- =============================================
-- Food Ordering System Database
-- =============================================

CREATE DATABASE IF NOT EXISTS food_ordering_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE food_ordering_db;

-- =============================================
-- Users Table
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    profile_image VARCHAR(255) DEFAULT 'default.png',
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- Categories Table
-- =============================================
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    name_ar VARCHAR(100),
    description TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- Menu Items Table
-- =============================================
CREATE TABLE IF NOT EXISTS menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    name_ar VARCHAR(150),
    description TEXT,
    description_ar TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- =============================================
-- Orders Table
-- =============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'delivered', 'cancelled') DEFAULT 'pending',
    delivery_address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- Order Items Table
-- =============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

-- =============================================
-- Cart Table (Session-based, optional for logged users)
-- =============================================
CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    session_id VARCHAR(255),
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

-- =============================================
-- Insert Default Admin User
-- Password: admin123
-- =============================================
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@foodexpress.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- =============================================
-- Insert Sample Categories
-- =============================================
INSERT INTO categories (name, name_ar, description, image) VALUES 
('Burgers', 'برجر', 'Delicious beef and chicken burgers', 'burgers.jpg'),
('Pizza', 'بيتزا', 'Fresh Italian pizzas', 'pizza.jpg'),
('Chicken', 'دجاج', 'Crispy fried chicken', 'chicken.jpg'),
('Drinks', 'مشروبات', 'Fresh beverages', 'drinks.jpg'),
('Desserts', 'حلويات', 'Sweet treats', 'desserts.jpg'),
('Salads', 'سلطات', 'Fresh healthy salads', 'salads.jpg');

-- =============================================
-- Insert Sample Menu Items
-- =============================================
INSERT INTO menu_items (category_id, name, name_ar, description, description_ar, price, image, is_featured) VALUES 
(1, 'Classic Burger', 'برجر كلاسيك', 'Juicy beef patty with fresh vegetables', 'قطعة لحم بقري مع خضروات طازجة', 8.99 رس, 'classic-burger.jpg', TRUE),
(1, 'Cheese Burger', 'تشيز برجر', 'Beef patty with melted cheddar cheese', 'لحم بقري مع جبنة شيدر ذائبة', 9.99رس, 'cheese-burger.jpg', TRUE),
(1, 'Chicken Burger', 'برجر دجاج', 'Crispy chicken fillet burger', 'برجر فيليه دجاج مقرمش', 8.49 رس, 'chicken-burger.jpg', FALSE),
(2, 'Margherita Pizza', 'بيتزا مارغريتا', 'Classic tomato and mozzarella', 'طماطم وموزاريلا كلاسيكية', 12.99, 'margherita.jpg', TRUE),
(2, 'Pepperoni Pizza', 'بيتزا بيبروني', 'Loaded with pepperoni slices', 'محملة بشرائح البيبروني', 14.99, 'pepperoni.jpg', TRUE),
(2, 'BBQ Chicken Pizza', 'بيتزا دجاج باربكيو', 'BBQ sauce with grilled chicken', 'صوص باربكيو مع دجاج مشوي', 15.99, 'bbq-pizza.jpg', FALSE),
(3, 'Fried Chicken (4 pcs)', 'دجاج مقلي (4 قطع)', 'Crispy fried chicken pieces', 'قطع دجاج مقلية مقرمشة', 10.99, 'fried-chicken.jpg', TRUE),
(3, 'Chicken Wings', 'أجنحة الدجاج', 'Spicy buffalo wings', 'أجنحة بافلو حارة', 8.99, 'wings.jpg', FALSE),
(4, 'Fresh Lemonade', 'ليموناضة طازجة', 'Freshly squeezed lemonade', 'ليموناضة معصورة طازجة', 3.99, 'lemonade.jpg', FALSE),
(4, 'Coca Cola', 'كوكا كولا', 'Classic Coca Cola', 'كوكا كولا كلاسيك', 2.49, 'cola.jpg', FALSE),
(5, 'Chocolate Cake', 'كيكة شوكولاتة', 'Rich chocolate layer cake', 'كيكة شوكولاتة غنية', 5.99, 'chocolate-cake.jpg', TRUE),
(5, 'Ice Cream', 'آيس كريم', 'Vanilla ice cream scoop', 'مغرفة آيس كريم فانيلا', 3.49, 'ice-cream.jpg', FALSE),
(6, 'Caesar Salad', 'سلطة سيزر', 'Fresh romaine with caesar dressing', 'خس روماني طازج مع صوص سيزر', 7.99, 'caesar-salad.jpg', FALSE),
(6, 'Greek Salad', 'سلطة يونانية', 'Mediterranean fresh salad', 'سلطة متوسطية طازجة', 6.99, 'greek-salad.jpg', FALSE);
