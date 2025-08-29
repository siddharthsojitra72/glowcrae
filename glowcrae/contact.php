<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

$success = false;
$error = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);
    
    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            // Add contact_messages table if it doesn't exist
            $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL,
                phone TEXT,
                message TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )");
            
            // Insert contact message
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $message]);
            
            $success = true;
            
            // Clear form data on success
            $_POST = array();
            
        } catch (Exception $e) {
            $error = 'There was an error sending your message. Please try again.';
        }
    }
}

$pageTitle = 'Contact Us - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<section class="contact-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Heading -->
                <div class="mb-5 text-center">
                    <h1 class="h3 fw-bold text-uppercase text-brand">Contact Us</h1>
                    <p class="text-muted mt-3" style="max-width: 500px; margin: 0 auto;">
                        Have questions or feedback? Fill out the form below and we'll get back to you soon.
                    </p>
                </div>

                <?php if ($success): ?>
                <!-- Success Alert -->
                <div class="alert alert-success" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    Your message has been sent successfully! We'll get back to you within 24 hours.
                </div>
                <?php endif; ?>

                <?php if ($error): ?>
                <!-- Error Alert -->
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <!-- Contact Form -->
                <div class="info-box">
                    <form method="post">
                        <div class="row g-4">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="form-label">Name *</label>
                                <input type="text" name="name" class="form-control" 
                                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                                       required>
                            </div>
                            
                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                       required>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="mt-4">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>

                        <!-- Message -->
                        <div class="mt-4">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="6" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-4">
                            <button type="submit" name="send_message" class="btn btn-brand w-100">
                                <i class="bi bi-send me-2"></i>Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="row g-4 mt-5">
            <div class="col-md-4 text-center">
                <div class="info-box h-100">
                    <i class="bi bi-envelope display-6 text-brand mb-3"></i>
                    <h3 class="h5 fw-bold">Email Us</h3>
                    <p class="text-muted">support@glowcare.com</p>
                    <p class="small">We typically respond within 24 hours</p>
                </div>
            </div>
            
            <div class="col-md-4 text-center">
                <div class="info-box h-100">
                    <i class="bi bi-telephone display-6 text-brand mb-3"></i>
                    <h3 class="h5 fw-bold">Call Us</h3>
                    <p class="text-muted">+1 (800) 123-4567</p>
                    <p class="small">Mon-Fri 9AM-6PM EST</p>
                </div>
            </div>
            
            <div class="col-md-4 text-center">
                <div class="info-box h-100">
                    <i class="bi bi-geo-alt display-6 text-brand mb-3"></i>
                    <h3 class="h5 fw-bold">Visit Us</h3>
                    <p class="text-muted">123 Glowcare Lane<br>Beauty City, GJ 395010<br>India</p>
                </div>
            </div>
        </div>

        <!-- FAQ Link -->
        <div class="text-center mt-5">
            <p class="text-muted">Looking for quick answers? Check out our <a href="faq.php" class="from-link">FAQ section</a></p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
