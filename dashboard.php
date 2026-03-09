<?php
include 'config/db.php';
include 'includes/auth_session.php';
include 'includes/header.php';

checkLogin();
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>Welcome, <span class="text-gradient"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span></h1>
    <p>Track and manage your pizza orders</p>
</div>

<section style="padding: 0 0 80px;">
    <div class="container">
        <?php if (empty($orders)): ?>
            <div class="text-center" style="padding: 80px 0;">
                <i class="fas fa-receipt" style="font-size: 5rem; color: var(--clr-primary); opacity: 0.2;"></i>
                <h3 style="margin-top: 20px; color: #fff;">No orders yet</h3>
                <p style="color: var(--clr-text-muted); margin-bottom: 24px;">You haven't placed any orders. Time to get some pizza!</p>
                <a href="menu.php" class="btn btn-primary btn-lg"><i class="fas fa-utensils"></i> Order Now</a>
            </div>
        <?php else: ?>
            <div class="glass-card reveal" style="overflow: hidden;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td style="color: #fff; font-weight: 600;">#<?php echo $order['id']; ?></td>
                                <td><?php echo date('M d, Y – h:ia', strtotime($order['created_at'])); ?></td>
                                <td style="color: var(--clr-accent); font-weight: 700;">Rs.<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo strtoupper($order['payment_method']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
