<?php
require_once 'inc/init.php';
require_once 'inc/db.php';

// Get all products
$products = getAllProducts();

include __DIR__ . '/inc/header.php';
?>

<style>
.hero-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 4rem 0 2rem;
    margin-bottom: 2rem;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 1rem;
}

.section-subtitle {
    color: #6c757d;
    font-size: 1.1rem;
    margin-bottom: 2rem;
}

.product-card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: white;
    height: 100%;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.product-image {
    height: 280px;
    object-fit: cover;
    width: 100%;
}

.product-info {
    padding: 1.5rem;
}

.product-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
    line-height: 1.3;
}

.product-description {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 1rem;
    line-height: 1.4;
}

.product-price {
    font-size: 1.2rem;
    font-weight: 700;
    color: #d4a574;
    margin-bottom: 1rem;
}

.btn-brand {
    background: linear-gradient(135deg, #d4a574 0%, #c19660 100%);
    border: none;
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    font-weight: 500;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    width: 100%;
    text-align: center;
}

.btn-brand:hover {
    background: linear-gradient(135deg, #c19660 0%, #b08850 100%);
    transform: translateY(-1px);
    color: white;
    text-decoration: none;
}

.filter-section {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 2rem;
}

.filter-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: center;
}

.filter-btn {
    padding: 0.5rem 1rem;
    border: 2px solid #e9ecef;
    background: white;
    color: #6c757d;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.filter-btn:hover,
.filter-btn.active {
    border-color: #d4a574;
    background: #d4a574;
    color: white;
}

.products-count {
    text-align: center;
    color: #6c757d;
    margin-bottom: 1rem;
}

.no-products {
    text-align: center;
    padding: 3rem;
    color: #6c757d;
}

@media (max-width: 768px) {
    .hero-section {
        padding: 2rem 0 1rem;
    }
    
    .filter-buttons {
        justify-content: flex-start;
    }
}
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="section-title display-5">Best Sellers</h1>
        <p class="section-subtitle">Discover our most loved products that have been trusted by thousands of customers</p>
    </div>
</section>

<!-- Filter Section -->
<section class="py-3">
    <div class="container">
        <div class="filter-section">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <h6 class="mb-2 mb-md-0">Filter by Category:</h6>
                </div>
                <div class="col-md-8">
                    <div class="filter-buttons">
                        <button class="filter-btn active" data-category="all">All Products</button>
                        <button class="filter-btn" data-category="cleanser">Cleansers</button>
                        <button class="filter-btn" data-category="serum">Serums</button>
                        <button class="filter-btn" data-category="moisturizer">Moisturizers</button>
                        <button class="filter-btn" data-category="mask">Masks</button>
                        <button class="filter-btn" data-category="sunscreen">Sunscreen</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="products-count">
            <span id="productCount"><?php echo count($products); ?></span> products found
        </div>
    </div>
</section>

<!-- Products Grid -->
<section class="py-4">
    <div class="container">
        <div class="row g-4" id="productsGrid">
            <?php if (empty($products)): ?>
                <div class="col-12">
                    <div class="no-products">
                        <i class="bi bi-box-seam fs-1 text-muted mb-3"></i>
                        <h4>No Products Found</h4>
                        <p>We're working on adding amazing products to our collection. Check back soon!</p>
                        <a href="<?php echo $basePath; ?>/index.php" class="btn-brand">Back to Home</a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-lg-4 product-item" data-category="<?php echo strtolower($product['category_name'] ?? 'other'); ?>">
                    <div class="product-card">
                        <img src="<?php echo $basePath; ?>/assets/<?php echo $product['image']; ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="product-image"
                             onerror="this.src='<?php echo $basePath; ?>/assets/24K-Gold-Face-Mask.webp'">
                        <div class="product-info">
                            <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="product-description">
                                <?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>
                                <?php if (strlen($product['description']) > 100): ?>...<?php endif; ?>
                            </p>
                            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                            <a href="<?php echo $basePath; ?>/product.php?id=<?php echo $product['id']; ?>" 
                               class="btn-brand">View Product</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h3 class="section-title">Stay Updated with New Products</h3>
                <p class="text-muted mb-4">Be the first to know about our latest skincare innovations and exclusive offers.</p>
            </div>
            <div class="col-lg-6">
                <form id="newsletterForm" class="d-flex gap-2">
                    <input type="email" name="email" class="form-control" placeholder="Your email address" required>
                    <button type="submit" class="btn-brand" style="width: auto; white-space: nowrap;">Subscribe</button>
                </form>
                <div id="newsletterMessage" class="mt-2" style="display: none;"></div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productItems = document.querySelectorAll('.product-item');
    const productCount = document.getElementById('productCount');
    
    // Filter functionality
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.dataset.category;
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter products
            let visibleCount = 0;
            productItems.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Update count
            productCount.textContent = visibleCount;
        });
    });
    
    // Newsletter subscription
    document.getElementById('newsletterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        const formData = new FormData(form);
        const messageDiv = document.getElementById('newsletterMessage');
        const submitBtn = form.querySelector('button[type="submit"]');
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Subscribing...';
        
        fetch('<?php echo $basePath; ?>/subscribe.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            messageDiv.style.display = 'block';
            
            if (data.success) {
                messageDiv.className = 'mt-2 text-success';
                messageDiv.textContent = 'Thank you for subscribing!';
                form.reset();
            } else {
                messageDiv.className = 'mt-2 text-danger';
                messageDiv.textContent = data.message;
            }
        })
        .catch(error => {
            messageDiv.style.display = 'block';
            messageDiv.className = 'mt-2 text-danger';
            messageDiv.textContent = 'Something went wrong. Please try again.';
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Subscribe';
        });
    });
});
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>
