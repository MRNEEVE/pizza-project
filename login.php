<?php
include 'config/db.php';
session_start();
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        
        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<?php include 'includes/header.php'; ?>

<section class="form-section">
    <div class="container">
        <div class="form-wrapper glass-card">
            <div class="form-visual">
                <div class="form-emoji">🍕</div>
                <h2>Welcome Back!</h2>
                <p>Login to order your favorite pizzas and track your deliveries.</p>
            </div>
            <div class="form-content">
                <h2>Login</h2>
                <p class="form-subtitle">Enter your credentials to continue</p>

                <?php if ($error): ?>
                    <div class="msg-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email" placeholder="your@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock"></i> Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%; justify-content:center;">Login</button>
                    <p style="margin-top: 20px; text-align: center; color: var(--clr-text-muted);">
                        Don't have an account? <a href="register.php" class="form-link">Register here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
