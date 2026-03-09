<?php
include 'config/db.php';
session_start();
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $error = "Email already registered.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $password, $phone, $address])) {
            $success = "🎉 Registration successful! You can now login.";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<section class="form-section">
    <div class="container">
        <div class="form-wrapper glass-card">
            <div class="form-visual">
                <div class="form-emoji">🚀</div>
                <h2>Join PizzaVerse!</h2>
                <p>Create an account to unlock exclusive deals, track orders, and save your favorites.</p>
            </div>
            <div class="form-content">
                <h2>Register</h2>
                <p class="form-subtitle">Create your free account</p>

                <?php if ($error): ?>
                    <div class="msg-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="msg-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" name="name" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" name="email" placeholder="your@email.com" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Phone</label>
                        <input type="text" name="phone" placeholder="+1 234 567 890" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Delivery Address</label>
                        <textarea name="address" placeholder="Your full address..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Password</label>
                        <input type="password" name="password" placeholder="Create strong password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%; justify-content:center;">Create Account</button>
                    <p style="margin-top: 20px; text-align: center; color: var(--clr-text-muted);">
                        Already have an account? <a href="login.php" class="form-link">Login here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
