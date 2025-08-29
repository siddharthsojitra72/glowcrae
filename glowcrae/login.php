<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = [ 'email' => $user['email'], 'name' => $user['name'], 'id' => $user['id'] ];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<section class="login-section">
    <div class="container">
        <div class="login-item">
            <h1 class="h4 fw-bold text-center mb-4">Welcome back</h1>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" class="info-box">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control input-filed" placeholder="you@example.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control input-filed" placeholder="••••••••" required>
                </div>
                <button type="submit" class="login-btn w-100">Log in</button>
                <div class="text-center mt-3">
                    <a class="from-link" href="<?php echo $basePath; ?>/forgot-password.php">Forgot your password?</a>
                </div>
                <div class="text-center mt-2">
                    <a class="from-link" href="<?php echo $basePath; ?>/register.php">Create account</a>
                </div>
            </form>
        </div>
    </div>
    <br><br>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>

