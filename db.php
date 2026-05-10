<?php
// ─── UduviCafe Database Configuration ────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'uduvicafe');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
$conn->select_db(DB_NAME);

// ── Users table ──────────────────────────────────────────────────
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('client','admin') DEFAULT 'client',
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// ── Categories table ─────────────────────────────────────────────
$conn->query("CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// ── Menu items table ─────────────────────────────────────────────
$conn->query("CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(500),
    available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
)");

// ── Orders table ─────────────────────────────────────────────────
$conn->query("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','preparing','ready','delivered','cancelled') DEFAULT 'pending',
    delivery_address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)");

// ── Order items table ────────────────────────────────────────────
$conn->query("CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
)");

// ── Seed default admin ───────────────────────────────────────────
$check = $conn->query("SELECT id FROM users WHERE role='admin' LIMIT 1");
if ($check->num_rows === 0) {
    $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (name, email, password, role) VALUES ('Admin', 'admin@uduvicafe.com', '$adminPass', 'admin')");
}

// ── Seed categories ──────────────────────────────────────────────
$catCheck = $conn->query("SELECT id FROM categories LIMIT 1");
if ($catCheck->num_rows === 0) {
    $conn->query("INSERT INTO categories (name, icon) VALUES
        ('Burgers', '🍔'),
        ('Pizza', '🍕'),
        ('Drinks', '🥤'),
        ('Desserts', '🍰'),
        ('Salads', '🥗'),
        ('Pasta', '🍝')
    ");

    // ── Seed menu items ──────────────────────────────────────────
    $conn->query("INSERT INTO menu_items (category_id, name, description, price, image_url) VALUES
        (1, 'Classic Beef Burger', 'Juicy beef patty with lettuce, tomato, cheese & secret sauce', 12.99, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80'),
        (1, 'Crispy Chicken Burger', 'Golden fried chicken with coleslaw and sriracha mayo', 11.99, 'https://images.unsplash.com/photo-1606755962773-d324e0a13086?w=400&q=80'),
        (1, 'Double Smash Burger', 'Double smashed patties, American cheese, pickles & mustard', 15.99, 'https://images.unsplash.com/photo-1553979459-d2229ba7433b?w=400&q=80'),
        (2, 'Margherita Pizza', 'San Marzano tomatoes, fresh mozzarella, basil', 13.99, 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=400&q=80'),
        (2, 'Pepperoni Feast', 'Loaded with pepperoni, mozzarella, oregano', 15.99, 'https://images.unsplash.com/photo-1628840042765-356cda07504e?w=400&q=80'),
        (2, 'BBQ Chicken Pizza', 'Smoky BBQ sauce, grilled chicken, red onion, cilantro', 16.99, 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&q=80'),
        (3, 'Mango Lassi', 'Thick blended mango with yogurt and cardamom', 4.99, 'https://images.unsplash.com/photo-1553361371-9b22f78e8b1d?w=400&q=80'),
        (3, 'Fresh Lemonade', 'Hand-squeezed lemon with mint and sparkling water', 3.99, 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400&q=80'),
        (3, 'Iced Mocha', 'Espresso, chocolate syrup, milk over ice', 5.49, 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&q=80'),
        (4, 'Chocolate Lava Cake', 'Warm chocolate cake with a molten center', 6.99, 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=400&q=80'),
        (4, 'Tiramisu', 'Classic Italian espresso-soaked ladyfingers with mascarpone', 7.49, 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400&q=80'),
        (5, 'Caesar Salad', 'Romaine, croutons, parmesan, Caesar dressing', 9.99, 'https://images.unsplash.com/photo-1546793665-c74683f339c1?w=400&q=80'),
        (5, 'Greek Salad', 'Cucumber, tomato, feta, olives, red onion', 8.99, 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400&q=80'),
        (6, 'Spaghetti Carbonara', 'Egg, pecorino, guanciale, black pepper', 14.99, 'https://images.unsplash.com/photo-1612874742237-6526221588e3?w=400&q=80'),
        (6, 'Penne Arrabbiata', 'Spicy tomato sauce, garlic, chili, fresh basil', 12.99, 'https://images.unsplash.com/photo-1621996346565-e3dbc353d2e5?w=400&q=80')
    ");
}
?>
