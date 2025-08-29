<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

$pageTitle = 'Reset Password - GLOWCARE';
$token = $_GET['token'] ?? '';
$error = '';
$message = '';

// Validate token
$userId = null;
if ($token !== '') {
    $stmt = $pdo->prepare('SELECT user_id, expires_at FROM password_resets WHERE token = :token LIMIT 1');
    $stmt->execute([':token' => $token]);
    $row = $stmt->fetch();
    if ($row) {
        if (strtotime($row['expires_at']) > time()) {
            $userId = (int)$row['user_id'];
        } else {
            $error = 'This reset link has expired. Please request a new one.';
        }
    } else {
        $error = 'Invalid reset link.';
    }
} else {
    $error = 'Missing reset token.';
}

if ($userId && (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST')) {
    $password = trim($_POST['password'] ?? '');
    $confirm = trim($_POST['confirm'] ?? '');
    if (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$hash, $userId]);
        $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$userId]);
        $message = 'Your password has been reset. You can now log in.';
    }
}

include __DIR__ . '/inc/header.php';
?>

<section class="login-section">
    <div class="container">
        <div class="login-item">
            <h1 class="h4 fw-bold text-center mb-4">Set a new password</h1>
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                <div class="text-center mt-2"><a class="from-link" href="<?php echo $basePath; ?>/login.php">Go to login</a></div>
            <?php else: ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($userId): ?>
                    <form method="post" class="info-box">
                        <div class="mb-3">
                            <label class="form-label">New password</label>
                            <input type="password" name="password" class="form-control input-filed" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm password</label>
                            <input type="password" name="confirm" class="form-control input-filed" required>
                        </div>
                        <button type="submit" class="login-btn w-100">Update password</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <br><br>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>


