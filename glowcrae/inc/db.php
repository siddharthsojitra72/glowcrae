<?php
require_once __DIR__ . '/init.php';

// SQLite database in project directory
$dbPath = __DIR__ . '/../data/glowcrae.sqlite';
if (!is_dir(dirname($dbPath))) {
    mkdir(dirname($dbPath), 0777, true);
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Execute full schema from schema.sql
    $schemaPath = __DIR__ . '/../sql/schema.sql';
    if (file_exists($schemaPath)) {
        $schema = file_get_contents($schemaPath);
        $pdo->exec($schema);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Database error: ' . htmlspecialchars($e->getMessage());
    exit;
}

// Helper functions for e-commerce functionality
function getAllProducts() {
    global $pdo;
    
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.is_active = 1
            ORDER BY p.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProducts($limit = null, $featured = false, $categoryId = null) {
    global $pdo;
    
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.is_active = 1";
    
    if ($featured) {
        $sql .= " AND p.is_featured = 1";
    }
    
    if ($categoryId) {
        $sql .= " AND p.category_id = :category_id";
    }
    
    $sql .= " ORDER BY p.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT :limit";
    }
    
    $stmt = $pdo->prepare($sql);
    
    if ($categoryId) {
        $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
    }
    
    if ($limit) {
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    }
    
    $stmt->execute();
    return $stmt->fetchAll();
}

function getProductBySlug($slug) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.slug = :slug AND p.is_active = 1");
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch();
}

function getCategories() {
    global $pdo;
    
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}

function addToCart($productId, $quantity = 1, $userId = null) {
    global $pdo;
    
    $sessionId = session_id();
    
    // Check if item already exists in cart
    $stmt = $pdo->prepare("SELECT * FROM cart_items WHERE product_id = :product_id AND session_id = :session_id");
    $stmt->execute([':product_id' => $productId, ':session_id' => $sessionId]);
    $existingItem = $stmt->fetch();
    
    if ($existingItem) {
        // Update quantity
        $stmt = $pdo->prepare("UPDATE cart_items SET quantity = quantity + :quantity, updated_at = datetime('now') 
                              WHERE id = :id");
        $stmt->execute([':quantity' => $quantity, ':id' => $existingItem['id']]);
    } else {
        // Insert new item
        $stmt = $pdo->prepare("INSERT INTO cart_items (session_id, user_id, product_id, quantity) 
                              VALUES (:session_id, :user_id, :product_id, :quantity)");
        $stmt->execute([
            ':session_id' => $sessionId,
            ':user_id' => $userId,
            ':product_id' => $productId,
            ':quantity' => $quantity
        ]);
    }
}

function getCartItems($userId = null) {
    global $pdo;
    
    $sessionId = session_id();
    
    $sql = "SELECT ci.*, p.name, p.price, p.image_url, p.stock_quantity 
            FROM cart_items ci 
            JOIN products p ON ci.product_id = p.id 
            WHERE ci.session_id = ?";
    
    if ($userId) {
        $sql .= " OR ci.user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$sessionId, $userId]);
    } else {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$sessionId]);
    }
    
    return $stmt->fetchAll();
}

function getCartItemCount($userId = null) {
    $items = getCartItems($userId);
    $count = 0;
    foreach ($items as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function removeFromCart($itemId) {
    global $pdo;
    
    $sessionId = session_id();
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = :id AND session_id = :session_id");
    $stmt->execute([':id' => $itemId, ':session_id' => $sessionId]);
}

function updateCartQuantity($itemId, $quantity) {
    global $pdo;
    
    $sessionId = session_id();
    if ($quantity <= 0) {
        removeFromCart($itemId);
    } else {
        $stmt = $pdo->prepare("UPDATE cart_items SET quantity = :quantity, updated_at = datetime('now') 
                              WHERE id = :id AND session_id = :session_id");
        $stmt->execute([':quantity' => $quantity, ':id' => $itemId, ':session_id' => $sessionId]);
    }
}

function clearCart($userId = null) {
    global $pdo;
    
    $sessionId = session_id();
    
    if ($userId) {
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
        $stmt->execute([$userId]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE session_id = ?");
        $stmt->execute([$sessionId]);
    }
}

function getCartTotal($userId = null) {
    global $pdo;
    
    $sessionId = session_id();
    
    $sql = "SELECT SUM(ci.quantity * p.price) as total 
            FROM cart_items ci 
            JOIN products p ON ci.product_id = p.id 
            WHERE ci.session_id = ?";
    
    if ($userId) {
        $sql .= " OR ci.user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$sessionId, $userId]);
    } else {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$sessionId]);
    }
    
    return (float)$stmt->fetchColumn();
}

// Wishlist functions
function addToWishlist($productId, $userId) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$userId, $productId]);
        return true;
    } catch (PDOException $e) {
        // Item already in wishlist (unique constraint)
        return false;
    }
}

function removeFromWishlist($productId, $userId) {
    global $pdo;
    
    $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $productId]);
    return $stmt->rowCount() > 0;
}

function isInWishlist($productId, $userId) {
    global $pdo;
    
    if (!$userId) return false;
    
    $stmt = $pdo->prepare("SELECT 1 FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $productId]);
    return $stmt->fetch() !== false;
}

function getWishlistItems($userId) {
    global $pdo;
    
    if (!$userId) return [];
    
    $stmt = $pdo->prepare("
        SELECT w.*, p.name, p.slug, p.price, p.compare_price, p.image_url, p.short_description, p.stock_quantity,
               c.name as category_name
        FROM wishlist w 
        JOIN products p ON w.product_id = p.id 
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE w.user_id = ? AND p.is_active = 1
        ORDER BY w.created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function getWishlistCount($userId) {
    global $pdo;
    
    if (!$userId) return 0;
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn();
}

?>
