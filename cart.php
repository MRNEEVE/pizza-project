<?php
include 'config/db.php';
include 'includes/header.php';

// Handle updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_quantity'])) {
        $id = $_POST['product_id'];
        $qty = (int)$_POST['quantity'];
        if ($qty > 0) {
            $_SESSION['cart'][$id] = $qty;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
    if (isset($_POST['remove_item'])) {
        $id = $_POST['product_id'];
        unset($_SESSION['cart'][$id]);
    }
}

$cart_items = [];
$total_price = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $ids = array_map('intval', $ids);
    if (!empty($ids)) {
        $in = str_repeat('?,', count($ids) - 1) . '?';
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
        $stmt->execute($ids);
        $products = $stmt->fetchAll();
        
        foreach ($products as $product) {
            $qty = $_SESSION['cart'][$product['id']];
            $subtotal = $product['price_medium'] * $qty;
            $total_price += $subtotal;
            $cart_items[] = [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $subtotal
            ];
        }
    }
}

// Image map for cart product images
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
    'Garlic Breadsticks'    => 'https://images.unsplash.com/photo-1619531040576-f9416740661b?w=500&q=80',
    'Cheesy Potato Wedges'  => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=500&q=80',
    'Chicken Wings (8pc)'   => 'https://images.unsplash.com/photo-1608039755401-742074f0548d?w=500&q=80',
    'Mozzarella Sticks'     => 'https://images.unsplash.com/photo-1531749668029-2db88e4276c7?w=500&q=80',
    'Onion Rings'           => 'https://images.unsplash.com/photo-1639024471283-03518883512d?w=500&q=80',
    'Caesar Salad'          => 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?w=500&q=80',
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

<div class="page-header">
    <h1><span class="text-gradient">Your Cart</span></h1>
    <p><?php echo count($cart_items); ?> item(s) in your cart</p>
</div>

<section class="cart-section">
    <div class="container">
        <?php if (empty($cart_items)): ?>
            <div class="text-center" style="padding: 80px 0;">
                <i class="fas fa-shopping-bag" style="font-size: 5rem; color: var(--clr-primary); opacity: 0.2;"></i>
                <h3 style="margin-top: 20px; color: #fff;">Your cart is empty</h3>
                <p style="color: var(--clr-text-muted); margin-bottom: 24px;">Looks like you haven't added any pizzas yet.</p>
                <a href="menu.php" class="btn btn-primary btn-lg"><i class="fas fa-utensils"></i> Browse Menu</a>
            </div>
        <?php else: ?>
            <div class="cart-table-wrap glass-card reveal">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="cart-product-info">
                                        <img src="<?php echo getProductImage($item['product']['name'], $image_map, $default_img); ?>" alt="" class="cart-product-img">
                                        <strong style="color: #fff;"><?php echo htmlspecialchars($item['product']['name']); ?></strong>
                                    </div>
                                </td>
                                <td>Rs.<?php echo number_format($item['product']['price_medium'], 2); ?></td>
                                <td>
                                    <form method="POST" style="display: flex; gap:8px; align-items:center;">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['qty']; ?>" min="1" class="cart-qty-input">
                                        <button type="submit" name="update_quantity" class="btn btn-secondary btn-sm">Update</button>
                                    </form>
                                </td>
                                <td><strong style="color: var(--clr-accent);">Rs.<?php echo number_format($item['subtotal'], 2); ?></strong></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                        <button type="submit" name="remove_item" style="background: none; border: none; color: var(--clr-danger); cursor: pointer; font-size: 1.1rem;">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="cart-total-bar reveal">
                <div>
                    <span style="color: var(--clr-text-muted);">Total Amount</span>
                    <div class="cart-total-amount">Rs.<?php echo number_format($total_price, 2); ?></div>
                </div>
                <a href="checkout.php" class="btn btn-primary btn-lg"><i class="fas fa-lock"></i> Proceed to Checkout</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
