CREATE DATABASE IF NOT EXISTS pizza_db;
USE pizza_db;

-- ══════════════════════════════════════
--  USERS
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ══════════════════════════════════════
--  CATEGORIES
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255)
);

-- ══════════════════════════════════════
--  PRODUCTS (Pizzas, Sides, Beverages)
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    ingredients TEXT,
    price_small DECIMAL(10,2) DEFAULT 0,
    price_medium DECIMAL(10,2) NOT NULL,
    price_large DECIMAL(10,2) DEFAULT 0,
    image VARCHAR(255),
    is_veg TINYINT(1) DEFAULT 0,
    popularity INT DEFAULT 0,
    rating_avg DECIMAL(3,2) DEFAULT 0,
    rating_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ══════════════════════════════════════
--  TOPPINGS
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS toppings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    is_veg TINYINT(1) DEFAULT 1,
    category ENUM('topping','crust','sauce','extra') DEFAULT 'topping'
);

-- ══════════════════════════════════════
--  COUPONS
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_type ENUM('percent','fixed') DEFAULT 'percent',
    discount_value DECIMAL(10,2) NOT NULL,
    min_order DECIMAL(10,2) DEFAULT 0,
    max_uses INT DEFAULT 100,
    used_count INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    expires_at DATE,
    description TEXT
);

-- ══════════════════════════════════════
--  OFFERS / PROMOTIONS
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS offers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    offer_type ENUM('bogo','combo','discount','free_delivery') DEFAULT 'discount',
    badge VARCHAR(50),
    is_active TINYINT(1) DEFAULT 1,
    expires_at DATE
);

-- ══════════════════════════════════════
--  ORDERS
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    guest_name VARCHAR(100),
    guest_email VARCHAR(100),
    guest_phone VARCHAR(20),
    subtotal DECIMAL(10,2) NOT NULL,
    tax DECIMAL(10,2) DEFAULT 0,
    discount DECIMAL(10,2) DEFAULT 0,
    delivery_fee DECIMAL(10,2) DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,
    coupon_code VARCHAR(50),
    status ENUM('pending','confirmed','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'cod',
    delivery_address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ══════════════════════════════════════
--  ORDER ITEMS (with customizations)
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    size ENUM('small','medium','large') DEFAULT 'medium',
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    customizations TEXT,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ══════════════════════════════════════
--  FAVORITES
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fav (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ══════════════════════════════════════
--  FEEDBACK / REVIEWS
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ══════════════════════════════════════
--  NEWSLETTER SUBSCRIBERS
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ══════════════════════════════════════
--  CONTACT MESSAGES
-- ══════════════════════════════════════
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    subject VARCHAR(200),
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ══════════════════════════════════════════════════════════
--  SEED DATA
-- ══════════════════════════════════════════════════════════

-- Admin user (password: password)
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@pizzaverse.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Categories
INSERT INTO categories (name, description, image) VALUES 
('Pizza', 'Hand-tossed artisan pizzas', 'pizza_cat.jpg'),
('Sides', 'Garlic bread, wedges & more', 'sides_cat.jpg'),
('Beverages', 'Soft drinks, juices & shakes', 'beverages_cat.jpg'),
('Desserts', 'Sweet treats to finish your meal', 'desserts_cat.jpg');

-- ═══════════════════════════════════════
--  20 PIZZAS
-- ═══════════════════════════════════════
INSERT INTO products (category_id, name, description, ingredients, price_small, price_medium, price_large, image, is_veg, popularity) VALUES
(1, 'Classic Margherita',        'The timeless classic with fresh mozzarella and aromatic basil leaves',                     'Mozzarella, Tomato Sauce, Fresh Basil, Olive Oil',                            7.99, 10.99, 14.99, 'margherita.jpg',       1, 98),
(1, 'Pepperoni Feast',           'Loaded with double pepperoni, extra mozzarella, and our signature tomato sauce',           'Pepperoni, Mozzarella, Tomato Sauce, Oregano',                                8.99, 12.99, 16.99, 'pepperoni.jpg',        0, 99),
(1, 'Veggie Supreme',            'A rainbow of garden-fresh vegetables on a bed of melted cheese',                           'Bell Peppers, Mushrooms, Olives, Onions, Corn, Mozzarella',                   8.49, 11.99, 15.99, 'veggie.jpg',           1, 88),
(1, 'BBQ Chicken',               'Smoky BBQ chicken with caramelized red onions and cilantro',                               'Grilled Chicken, BBQ Sauce, Red Onions, Cilantro, Mozzarella',                9.49, 13.99, 17.99, 'bbq_chicken.jpg',      0, 92),
(1, 'Hawaiian Paradise',         'Sweet tropical pineapple meets savory ham on a cheesy base',                               'Ham, Pineapple, Mozzarella, Tomato Sauce',                                    8.49, 12.49, 16.49, 'hawaiian.jpg',         0, 75),
(1, 'Meat Lovers',               'For the ultimate carnivore – loaded with 4 premium types of meat',                         'Pepperoni, Sausage, Bacon, Ham, Mozzarella, Tomato Sauce',                    9.99, 14.99, 18.99, 'meat_lovers.jpg',      0, 94),
(1, 'Mushroom Truffle',          'Earthy wild mushrooms with a luxurious truffle oil drizzle',                               'Mixed Mushrooms, Truffle Oil, Mozzarella, Garlic, Parsley',                   9.49, 13.49, 17.49, 'mushroom.jpg',         1, 82),
(1, 'Spicy Jalapeño',            'Bold and fiery with sliced jalapeños and tangy hot sauce',                                 'Jalapeños, Hot Sauce, Pepperoni, Onions, Mozzarella',                         8.99, 12.99, 16.99, 'jalapeno.jpg',         0, 78),
(1, 'Four Cheese',               'A gourmet blend of mozzarella, parmesan, gorgonzola, and cheddar',                         'Mozzarella, Parmesan, Gorgonzola, Cheddar, Cream Sauce',                      9.99, 13.99, 17.99, 'four_cheese.jpg',      1, 90),
(1, 'Buffalo Chicken',           'Spicy buffalo chicken with cool ranch drizzle and celery',                                 'Buffalo Chicken, Ranch Sauce, Celery, Mozzarella',                            9.49, 13.49, 17.49, 'buffalo_chicken.jpg',  0, 86),
(1, 'Mediterranean',             'Sun-dried tomatoes, feta, olives, and spinach on pesto base',                              'Sun-dried Tomatoes, Feta, Olives, Spinach, Pesto',                            9.49, 13.99, 17.99, 'mediterranean.jpg',    1, 80),
(1, 'Chicken Tikka',             'Tandoori-spiced chicken tikka with onion and green chutney',                               'Chicken Tikka, Onions, Green Chutney, Mozzarella, Capsicum',                  9.99, 14.49, 18.49, 'chicken_tikka.jpg',    0, 91),
(1, 'Pesto Veggie',              'Fresh basil pesto with roasted veggies and goat cheese',                                   'Pesto, Zucchini, Roasted Peppers, Goat Cheese, Artichokes',                   8.99, 12.99, 16.99, 'pesto_veggie.jpg',     1, 77),
(1, 'Philly Cheesesteak',        'Shaved steak, sautéed peppers, onions and provolone cheese',                               'Shaved Steak, Bell Peppers, Onions, Provolone, Mushrooms',                    10.49, 14.99, 19.49, 'philly.jpg',          0, 85),
(1, 'Tandoori Paneer',           'Spiced paneer cubes with bell peppers and tandoori sauce',                                 'Paneer, Tandoori Sauce, Bell Peppers, Onions, Cilantro',                      8.99, 12.99, 16.99, 'tandoori_paneer.jpg',  1, 83),
(1, 'Bacon Ranch',               'Crispy bacon strips with creamy ranch and fresh tomatoes',                                 'Bacon, Ranch Sauce, Tomatoes, Mozzarella, Chives',                            9.49, 13.49, 17.49, 'bacon_ranch.jpg',      0, 87),
(1, 'Spinach & Artichoke',       'Creamy spinach artichoke dip on a golden pizza crust',                                     'Spinach, Artichoke Hearts, Cream Sauce, Parmesan, Garlic',                    8.99, 12.49, 16.49, 'spinach_artichoke.jpg',1, 74),
(1, 'Diavola',                   'Italian-style spicy salami with chili flakes and fresh basil',                             'Spicy Salami, Chili Flakes, Mozzarella, Tomato Sauce, Basil',                 9.49, 13.49, 17.49, 'diavola.jpg',          0, 81),
(1, 'Garlic Prawn',              'Succulent garlic prawns with lemon butter and rocket leaves',                              'Prawns, Garlic Butter, Lemon, Rocket, Mozzarella, Chili',                     10.99, 15.49, 19.99, 'garlic_prawn.jpg',    0, 79),
(1, 'Supreme Deluxe',            'The ultimate loaded pizza with meats, veggies, and triple cheese',                         'Pepperoni, Sausage, Mushrooms, Peppers, Onions, Olives, Triple Cheese',       10.99, 15.99, 20.99, 'supreme_deluxe.jpg',  0, 96);

-- ═══════════════════════════════════════
--  SIDES
-- ═══════════════════════════════════════
INSERT INTO products (category_id, name, description, ingredients, price_small, price_medium, price_large, image, is_veg, popularity) VALUES
(2, 'Garlic Breadsticks',        'Warm garlic bread with herb butter and parmesan',                                          'Bread, Garlic Butter, Herbs, Parmesan',                                       3.99, 5.99, 7.99,  'garlic_bread.jpg',     1, 85),
(2, 'Cheesy Potato Wedges',      'Crispy wedges smothered in melty cheese sauce',                                            'Potatoes, Cheddar Sauce, Herbs, Sour Cream',                                  4.49, 6.49, 8.49,  'wedges.jpg',           1, 80),
(2, 'Chicken Wings (8pc)',       'Crispy buffalo wings with ranch dipping sauce',                                             'Chicken Wings, Buffalo Sauce, Ranch',                                         6.99, 9.99, 12.99, 'wings.jpg',            0, 88),
(2, 'Mozzarella Sticks',         'Golden fried mozzarella sticks with marinara dip',                                         'Mozzarella, Breadcrumbs, Marinara Sauce',                                     4.99, 6.99, 9.49,  'mozz_sticks.jpg',      1, 84),
(2, 'Onion Rings',               'Crispy beer-battered onion rings with chipotle mayo',                                      'Onions, Batter, Chipotle Mayo',                                               3.99, 5.49, 7.49,  'onion_rings.jpg',      1, 76),
(2, 'Caesar Salad',              'Fresh romaine with creamy Caesar dressing and croutons',                                    'Romaine, Caesar Dressing, Croutons, Parmesan',                                4.99, 6.99, 8.99,  'caesar_salad.jpg',     1, 72);

-- ═══════════════════════════════════════
--  BEVERAGES (10 items)
-- ═══════════════════════════════════════
INSERT INTO products (category_id, name, description, ingredients, price_small, price_medium, price_large, image, is_veg, popularity) VALUES
(3, 'Coca-Cola',                  'Ice-cold classic Coca-Cola',                                                               'Carbonated Water, Sugar, Natural Flavors',                                    1.99, 2.49, 3.49,  'coca_cola.jpg',        1, 95),
(3, 'Fresh Lemonade',             'Hand-squeezed lemonade with fresh mint leaves',                                            'Lemon, Sugar, Mint, Sparkling Water',                                         2.49, 3.49, 4.49,  'lemonade.jpg',         1, 82),
(3, 'Chocolate Milkshake',        'Thick and creamy Belgian chocolate milkshake',                                             'Milk, Belgian Chocolate, Whipped Cream, Vanilla',                             3.99, 4.99, 5.99,  'milkshake.jpg',        1, 88),
(3, 'Pepsi',                      'Refreshing ice-cold Pepsi',                                                                'Carbonated Water, Sugar, Natural Flavors',                                    1.99, 2.49, 3.49,  'pepsi.jpg',            1, 90),
(3, 'Sprite',                     'Crisp, clear, and lemon-lime refreshing',                                                  'Carbonated Water, Sugar, Lemon-Lime Flavors',                                 1.99, 2.49, 3.49,  'sprite.jpg',           1, 85),
(3, 'Mango Smoothie',             'Tropical mango blended with yogurt and honey',                                             'Mango, Yogurt, Honey, Ice',                                                   3.49, 4.49, 5.49,  'mango_smoothie.jpg',   1, 80),
(3, 'Strawberry Shake',           'Fresh strawberry milkshake with whipped cream',                                            'Strawberries, Milk, Vanilla Ice Cream, Whipped Cream',                        3.99, 4.99, 5.99,  'strawberry_shake.jpg', 1, 83),
(3, 'Iced Coffee',                'Cold-brewed coffee served over ice with cream',                                            'Coffee, Ice, Cream, Sugar',                                                   2.99, 3.99, 4.99,  'iced_coffee.jpg',      1, 86),
(3, 'Orange Juice',               'Freshly squeezed orange juice – no sugar added',                                           'Fresh Oranges',                                                               2.49, 3.49, 4.49,  'orange_juice.jpg',     1, 78),
(3, 'Mojito (Non-Alcoholic)',     'Refreshing virgin mojito with lime and mint',                                              'Lime, Mint, Sugar, Soda Water, Ice',                                          2.99, 3.99, 4.99,  'mojito.jpg',           1, 81);

-- ═══════════════════════════════════════
--  DESSERTS
-- ═══════════════════════════════════════
INSERT INTO products (category_id, name, description, ingredients, price_small, price_medium, price_large, image, is_veg, popularity) VALUES
(4, 'Choco Lava Cake',            'Warm chocolate cake with a gooey molten center',                                           'Dark Chocolate, Butter, Eggs, Flour, Sugar',                                  4.99, 6.99, 8.99,  'lava_cake.jpg',        1, 92),
(4, 'Cinnamon Sticks',            'Sweet cinnamon sugar sticks with vanilla icing dip',                                       'Dough, Cinnamon, Sugar, Vanilla Icing',                                       3.49, 4.99, 6.99,  'cinnamon.jpg',         1, 76),
(4, 'Tiramisu',                   'Classic Italian tiramisu with espresso and mascarpone',                                     'Mascarpone, Espresso, Ladyfingers, Cocoa Powder',                             5.49, 7.49, 9.99,  'tiramisu.jpg',         1, 88),
(4, 'New York Cheesecake',        'Rich and creamy New York-style cheesecake slice',                                           'Cream Cheese, Graham Cracker, Vanilla, Butter',                               4.99, 6.99, 8.99,  'cheesecake.jpg',       1, 84);

-- Toppings & Customizations
INSERT INTO toppings (name, price, is_veg, category) VALUES
('Extra Cheese',        1.50, 1, 'extra'),
('Mozzarella',          1.00, 1, 'topping'),
('Pepperoni',           1.50, 0, 'topping'),
('Mushrooms',           1.00, 1, 'topping'),
('Bell Peppers',        0.75, 1, 'topping'),
('Onions',              0.75, 1, 'topping'),
('Olives',              1.00, 1, 'topping'),
('Jalapeños',           0.75, 1, 'topping'),
('Grilled Chicken',     2.00, 0, 'topping'),
('Bacon',               2.00, 0, 'topping'),
('Corn',                0.75, 1, 'topping'),
('Pineapple',           1.00, 1, 'topping'),
('Thin Crust',          0.00, 1, 'crust'),
('Classic Hand-Tossed', 0.00, 1, 'crust'),
('Stuffed Crust',       2.00, 1, 'crust'),
('Cheese Burst',        2.50, 1, 'crust'),
('Marinara Sauce',      0.00, 1, 'sauce'),
('BBQ Sauce',           0.50, 1, 'sauce'),
('Ranch Sauce',         0.50, 1, 'sauce'),
('Pesto Sauce',         0.75, 1, 'sauce'),
('Hot Sauce',           0.50, 1, 'sauce');

-- Coupons
INSERT INTO coupons (code, discount_type, discount_value, min_order, description, expires_at) VALUES
('WELCOME20',  'percent', 20, 15.00,   '20% off on your first order!',         '2026-12-31'),
('FLAT50',     'fixed',   5,  25.00,   '$5 off on orders above $25',            '2026-12-31'),
('PIZZA10',    'percent', 10, 10.00,   '10% off on all pizzas',                 '2026-06-30'),
('FREEDELIVERY','fixed',  3,  20.00,   'Free delivery on orders above $20',     '2026-12-31');

-- Offers
INSERT INTO offers (title, description, offer_type, badge, is_active, expires_at) VALUES
('Buy 1 Get 1 Free!',            'Order any large pizza and get a medium one absolutely FREE!',          'bogo',          '🔥 HOT',       1, '2026-12-31'),
('Family Combo – $29.99',        '2 Large Pizzas + 1 Garlic Bread + 2 Coke. Save $12!',                 'combo',         '👨‍👩‍👧‍👦 FAMILY',  1, '2026-12-31'),
('20% Off First Order',          'Use code WELCOME20 at checkout. Valid for new customers only.',        'discount',      '🆕 NEW',       1, '2026-12-31'),
('Free Delivery Weekend',        'Every Saturday & Sunday – free delivery on orders above $20!',         'free_delivery', '🚗 FREE',      1, '2026-12-31'),
('Student Special – 15% Off',    'Show your student ID and get 15% off. Use code STUDENT15.',            'discount',      '🎓 STUDENT',   1, '2026-06-30'),
('Late Night Deal',              'Order between 10PM-2AM and get 25% off any pizza!',                    'discount',      '🌙 NIGHT',     1, '2026-12-31');
