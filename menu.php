<?php
include 'config/db.php';
include 'includes/header.php';

// Fetch Categories
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();

// Fetch Products
$category_filter = isset($_GET['category']) ? $_GET['category'] : null;
$sql = "SELECT * FROM products";
if ($category_filter) {
    $sql .= " WHERE category_id = :category_id";
}
$stmt = $pdo->prepare($sql);
if ($category_filter) {
    $stmt->execute(['category_id' => $category_filter]);
} else {
    $stmt->execute();
}
$products = $stmt->fetchAll();

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += 1;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    echo "<script>window.location.href='menu.php" . ($category_filter ? "?category=$category_filter" : "") . "';</script>";
}

// Image map – real food photos for every product
$image_map = [
    'Classic Margherita'    => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=500&q=80',
    'Pepperoni Feast'       => 'https://images.unsplash.com/photo-1628840042765-356cda07504e?w=500&q=80',
    'Veggie Supreme'        => 'https://images.unsplash.com/photo-1571407970349-bc81e7e96d47?w=500&q=80',
    'BBQ Chicken'           => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=500&q=80',
    'Hawaiian Paradise'     => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=500&q=80',
    'Meat Lovers'           => 'https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?w=500&q=80',
    'Mushroom Truffle'      => 'https://images.unsplash.com/photo-1592417817098-8fd3d9eb14a5?w=500&q=80',
    'Spicy Jalapeño'        => 'https://images.unsplash.com/photo-1593560708920-61dd98c46a4e?w=500&q=80',
    'Four Cheese'           => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=500&q=80',
    'Buffalo Chicken'       => 'https://images.unsplash.com/photo-1558030006-450675393462?w=500&q=80',
    'Mediterranean'         => 'https://images.unsplash.com/photo-1595854341625-f33ee10dbf94?w=500&q=80',
    'Chicken Tikka'         => 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?w=500&q=80',
    'Pesto Veggie'          => 'https://images.unsplash.com/photo-1571997478779-2adcbbe9ab2f?w=500&q=80',
    'Philly Cheesesteak'    => 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?w=500&q=80',
    'Tandoori Paneer'       => 'https://images.unsplash.com/photo-1594007654729-407eedc4be65?w=500&q=80',
    'Bacon Ranch'           => 'https://images.unsplash.com/photo-1588315029754-2dd12228efb7?w=500&q=80',
    'Spinach & Artichoke'   => 'https://images.unsplash.com/photo-1600028068383-ea11a7a101f3?w=500&q=80',
    'Diavola'               => 'https://images.unsplash.com/photo-1458642849426-cfb724f15ef7?w=500&q=80',
    'Garlic Prawn'          => 'https://images.unsplash.com/photo-1585238342024-78d387f4a707?w=500&q=80',
    'Supreme Deluxe'        => 'https://images.unsplash.com/photo-1534308983496-4fabb1a015ee?w=500&q=80',
    // Sides
    'Garlic Breadsticks'    => 'https://images.unsplash.com/photo-1619531040576-f9416740661b?w=500&q=80',
    'Cheesy Potato Wedges'  => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=500&q=80',
    'Chicken Wings (8pc)'   => 'https://images.unsplash.com/photo-1608039755401-742074f0548d?w=500&q=80',
    'Mozzarella Sticks'     => 'https://images.unsplash.com/photo-1531749668029-2db88e4276c7?w=500&q=80',
    'Onion Rings'           => 'https://images.unsplash.com/photo-1639024471283-03518883512d?w=500&q=80',
    'Caesar Salad'          => 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?w=500&q=80',
    // Beverages
    'Coca-Cola'             => 'https://images.unsplash.com/photo-1629203851122-3726ecdf080e?w=500&q=80',
    'Fresh Lemonade'        => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=500&q=80',
    'Chocolate Milkshake'   => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=500&q=80',
    'Pepsi'                 => 'https://images.unsplash.com/photo-1553456558-aff63285bdd1?w=500&q=80',
    'Sprite'                => 'https://images.unsplash.com/photo-1625772299848-391b6a87d7b3?w=500&q=80',
    'Mango Smoothie'        => 'https://images.unsplash.com/photo-1623065422902-30a2d299bbe4?w=500&q=80',
    'Strawberry Shake'      => 'https://images.unsplash.com/photo-1579954115545-a95591f28bfc?w=500&q=80',
    'Iced Coffee'           => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=500&q=80',
    'Orange Juice'          => 'https://images.unsplash.com/photo-1613478223719-2ab802602423?w=500&q=80',
    'Mojito (Non-Alcoholic)'=> 'https://images.unsplash.com/photo-1551538827-9c037cb4f32a?w=500&q=80',
    // Desserts
    'Choco Lava Cake'       => 'https://images.unsplash.com/photo-1624353365286-3f8d62daad51?w=500&q=80',
    'Cinnamon Sticks'       => 'https://images.unsplash.com/photo-1558326567-98ae2405596b?w=500&q=80',
    'Tiramisu'              => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=500&q=80',
    'New York Cheesecake'   => 'https://images.unsplash.com/photo-1524351199678-941a58a3df50?w=500&q=80',
];
$default_img = 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=500&q=80';

function getProductImage($name, $map, $default) {
    return isset($map[$name]) ? $map[$name] : $default;
}
?>

<!-- Page Header -->
<div class="page-header">
    <h1><span class="text-gradient">Our Menu</span></h1>
    <p>Explore our handcrafted pizzas, sides, and beverages</p>
</div>

<section class="products-section">
    <div class="container">

        <!-- Filter Tabs -->
        <div class="filter-tabs reveal">
            <a href="menu.php" class="filter-tab <?php echo !$category_filter ? 'active' : ''; ?>">All Items</a>
            <?php foreach ($categories as $cat): ?>
                <a href="menu.php?category=<?php echo $cat['id']; ?>" 
                   class="filter-tab <?php echo $category_filter == $cat['id'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Product Grid -->
        <div class="product-grid">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card glass-card reveal">
                        <div class="product-image-wrap">
                            <img src="<?php echo getProductImage($product['name'], $image_map, $default_img); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <span class="product-badge <?php echo $product['is_veg'] ? '' : 'non-veg'; ?>">
                                <?php echo $product['is_veg'] ? 'Veg' : 'Non-Veg'; ?>
                            </span>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-desc"><?php echo htmlspecialchars($product['description']); ?></p>
                            <div class="product-footer">
                                <span class="price">Rs.<?php echo number_format($product['price_medium'], 2); ?></span>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> Add
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 0;">
                    <i class="fas fa-pizza-slice" style="font-size: 4rem; color: var(--clr-primary); opacity: 0.3;"></i>
                    <p style="margin-top: 16px; color: var(--clr-text-muted);">No products found. <a href="menu.php" class="form-link">View all items</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

