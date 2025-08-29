<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm = trim($_POST['confirm'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)');
            $stmt->execute([
                ':name' => $name,
                ':email' => strtolower($email),
                ':password_hash' => password_hash($password, PASSWORD_DEFAULT)
            ]);
            $userId = $pdo->lastInsertId();
            $_SESSION['user'] = [ 'id' => $userId, 'email' => strtolower($email), 'name' => $name ];
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $ex) {
            if (str_contains(strtolower($ex->getMessage()), 'unique')) {
                $error = 'An account with this email already exists.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

$pageTitle = 'Create Account - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<section class="login-section">
    <div class="container">
        <div class="login-item">
            <h1 class="h4 fw-bold text-center mb-4">Create your account</h1>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" class="info-box">
                <div class="mb-3">
                    <label class="form-label">Full name</label>
                    <input type="text" name="name" class="form-control input-filed" placeholder="Your name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control input-filed" placeholder="you@example.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control input-filed" placeholder="••••••••" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm password</label>
                    <input type="password" name="confirm" class="form-control input-filed" placeholder="••••••••" required>
                </div>
                <button type="submit" class="login-btn w-100">Create account</button>
                <div class="text-center mt-3">
                    <a class="from-link" href="<?php echo $basePath; ?>/login.php">Already have an account? Log in</a>
                </div>
            </form>
        </div>
    </div>
    <br><br>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>

