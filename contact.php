<?php include 'includes/header.php'; ?>

<div class="page-header">
    <h1><span class="text-gradient">Contact Us</span></h1>
    <p>We'd love to hear from you</p>
</div>

<section style="padding: 0 0 100px;">
    <div class="container">
        <div class="form-wrapper glass-card" style="max-width: 900px; margin: 0 auto;">
            <div class="form-visual">
                <div class="form-emoji">📞</div>
                <h2>Get In Touch</h2>
                <p>Have a question, feedback, or just want to say hello? We're all ears!</p>
                <div style="margin-top: 30px; text-align: left;">
                    <p style="margin-bottom: 12px;"><i class="fas fa-map-marker-alt" style="color: var(--clr-accent); margin-right: 10px;"></i> 123 Pizza Street, Food City</p>
                    <p style="margin-bottom: 12px;"><i class="fas fa-phone" style="color: var(--clr-accent); margin-right: 10px;"></i> +1 (555) 123-4567</p>
                    <p><i class="fas fa-envelope" style="color: var(--clr-accent); margin-right: 10px;"></i> hello@pizzaverse.com</p>
                </div>
            </div>
            <div class="form-content">
                <h2>Send Message</h2>
                <p class="form-subtitle">We'll get back to you within 24 hours</p>
                <form>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Name</label>
                        <input type="text" placeholder="Your name" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" placeholder="your@email.com" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-comment-dots"></i> Message</label>
                        <textarea rows="5" placeholder="Tell us what's on your mind..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%; justify-content:center;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
