<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/mail.php';

$pageTitle = 'Forgot Password - GLOWCARE';
$message = '';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    if ($email === '') {
        $error = 'Please enter your email.';
    } else {
        $stmt = $pdo->prepare('SELECT id, email, name FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        // Always show generic message for privacy
        $message = 'If an account exists for ' . htmlspecialchars($email) . ', a reset link has been sent.';

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expiresAt = date('c', time() + 3600); // 1 hour

            $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$user['id']]);
            $pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)')
                ->execute([$user['id'], $token, $expiresAt]);

            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
            if ($base === '' || $base === '.') { $base = ''; }
            $resetLink = $scheme . '://' . $host . $base . '/reset-password.php?token=' . urlencode($token);

            $html = '<p>Hello ' . htmlspecialchars($user['name']) . ',</p>' .
                    '<p>Click the link below to reset your password. This link expires in 1 hour.</p>' .
                    '<p><a href="' . htmlspecialchars($resetLink) . '">Reset your password</a></p>' .
                    '<p>If you did not request this, you can ignore this email.</p>';

            sendAppMail($user['email'], 'Reset your GLOWCARE password', $html);

            // Also display the link during local dev for convenience
            $message .= '<br><small>Dev link: <a href="' . htmlspecialchars($resetLink) . '">' . htmlspecialchars($resetLink) . '</a></small>';
        }
    }
}

include __DIR__ . '/inc/header.php';
?>

<section class="login-section">
    <div class="container">
        <div class="login-item">
            <h1 class="h4 fw-bold text-center mb-4">Reset your password</h1>
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" class="info-box">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control input-filed" placeholder="you@example.com" required>
                </div>
                <button type="submit" class="login-btn w-100">Send reset link</button>
                <div class="text-center mt-3">
                    <a class="from-link" href="<?php echo $basePath; ?>/login.php">Back to login</a>
                </div>
            </form>
        </div>
    </div>
    <br><br>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>


