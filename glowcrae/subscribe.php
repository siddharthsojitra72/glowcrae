<?php
require_once 'inc/init.php';
require_once 'inc/db.php';

header('Content-Type: application/json');

// Enable CORS for local development
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Debug: Log the request
error_log("Subscribe.php called with method: " . $_SERVER['REQUEST_METHOD']);
error_log("POST data: " . print_r($_POST, true));

$email = trim($_POST['email'] ?? '');

if (empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Email is required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
    exit;
}

try {
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM newsletter_subscribers WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'This email is already subscribed']);
        exit;
    }
    
    // Add new subscriber
    $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (?, datetime('now'))");
    $stmt->execute([$email]);
    
    echo json_encode(['success' => true, 'message' => 'Thank you for subscribing! You\'ll receive our latest updates.']);
    
} catch (PDOException $e) {
    // Log the actual error for debugging
    error_log("Newsletter subscription error: " . $e->getMessage());
    
    // Check if it's a duplicate email error
    if (strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
        echo json_encode(['success' => false, 'message' => 'This email is already subscribed to our newsletter.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again later.']);
    }
}
?>
