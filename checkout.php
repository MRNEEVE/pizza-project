<?php
include 'config/db.php';
include 'includes/auth_session.php';
include 'includes/header.php';

checkLogin();

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

$total_amount = 0;
$ids = array_keys($cart_items);
$in = str_repeat('?,', count($ids) - 1) . '?';
$stmt = $pdo->prepare("SELECT id, price_medium FROM products WHERE id IN ($in)");
$stmt->execute(array_values($ids));
$products = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

foreach ($cart_items as $pid => $qty) {
    if (isset($products[$pid])) {
        $total_amount += $products[$pid] * $qty;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = $_POST['address'];
    $payment = $_POST['payment'];
    
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, subtotal, total_amount, delivery_address, payment_method) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $total_amount, $total_amount, $address, $payment]);
    $order_id = $pdo->lastInsertId();
    
    $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
    foreach ($cart_items as $pid => $qty) {
        if (isset($products[$pid])) {
            $stmt_item->execute([$order_id, $pid, $qty, $products[$pid]]);
        }
    }
    
    unset($_SESSION['cart']);
    echo "<script>alert('🎉 Order placed successfully! Order #$order_id'); window.location.href='dashboard.php';</script>";
}
?>

<div class="page-header">
    <h1><span class="text-gradient">Checkout</span></h1>
    <p>Secure order placement</p>
</div>

<section style="padding: 0 0 80px;">
    <div class="container">
        <div class="form-wrapper glass-card reveal" style="max-width: 600px; margin: 0 auto;">
            <div class="form-content" style="width: 100%;">
                <div style="text-align: center; margin-bottom: 30px;">
                    <div style="font-size: 3rem; margin-bottom: 8px;">🛒</div>
                    <h2 style="color: #fff;">Order Summary</h2>
                    <p style="color: var(--clr-accent); font-size: 1.8rem; font-weight: 800; margin-top: 8px;">Rs.<?php echo number_format($total_amount, 2); ?></p>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Name</label>
                        <input type="text" value="<?php echo htmlspecialchars($user['name']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Delivery Address</label>
                        <textarea name="address" required placeholder="Enter your full delivery address..."><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-credit-card"></i> Payment Method</label>
                        <select name="payment" required>
                            <option value="cod">💵 Cash on Delivery</option>
                            <option value="card">💳 Credit/Debit Card</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center;">
                        <i class="fas fa-lock"></i> Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
