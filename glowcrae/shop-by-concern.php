<?php
require_once 'inc/init.php';
require_once 'inc/db.php';

// Get all products for filtering
$products = getAllProducts();

// Define skin concerns with descriptions and icons
$concerns = [
    'acne' => [
        'title' => 'Acne & Blemishes',
        'description' => 'Target breakouts and prevent future blemishes with our acne-fighting formulas.',
        'icon' => 'bi-droplet',
        'color' => '#e74c3c'
    ],
    'aging' => [
        'title' => 'Anti-Aging',
        'description' => 'Reduce fine lines and wrinkles while boosting skin firmness and elasticity.',
        'icon' => 'bi-clock',
        'color' => '#9b59b6'
    ],
    'dryness' => [
        'title' => 'Dryness & Dehydration',
        'description' => 'Restore moisture and maintain healthy skin barrier function.',
        'icon' => 'bi-moisture',
        'color' => '#3498db'
    ],
    'sensitivity' => [
        'title' => 'Sensitive Skin',
        'description' => 'Gentle, soothing formulas designed for reactive and sensitive skin types.',
        'icon' => 'bi-heart',
        'color' => '#f39c12'
    ],
    'pigmentation' => [
        'title' => 'Dark Spots & Pigmentation',
        'description' => 'Even skin tone and reduce the appearance of dark spots and discoloration.',
        'icon' => 'bi-sun',
        'color' => '#e67e22'
    ],
    'pores' => [
        'title' => 'Large Pores',
        'description' => 'Minimize pore appearance and refine skin texture for a smoother complexion.',
        'icon' => 'bi-circle',
        'color' => '#1abc9c'
    ]
];

include __DIR__ . '/inc/header.php';
?>

<style>
.concern-card {
    border: 2px solid transparent;
    transition: all 0.3s ease;
    cursor: pointer;
    background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
}

.concern-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.concern-card.active {
    border-color: #d4a574;
    background: linear-gradient(135deg, #fff9f0 0%, #fef7ed 100%);
}

.concern-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.5rem;
    color: white;
}

.product-grid {
    display: none;
}

.product-grid.active {
    display: block;
}

.product-card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: white;
}

.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.product-image {
    height: 250px;
    object-fit: cover;
    width: 100%;
}

.btn-brand {
    background: linear-gradient(135deg, #d4a574 0%, #c19660 100%);
    border: none;
    color: white;
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-brand:hover {
    background: linear-gradient(135deg, #c19660 0%, #b08850 100%);
    transform: translateY(-1px);
    color: white;
}

.hero-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 4rem 0;
    margin-bottom: 3rem;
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
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="section-title display-5">Shop by Concern</h1>
        <p class="section-subtitle">Find the perfect skincare solutions tailored to your specific skin needs</p>
    </div>
</section>

<!-- Concerns Grid -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 mb-5">
            <?php foreach ($concerns as $key => $concern): ?>
            <div class="col-md-6 col-lg-4">
                <div class="concern-card card h-100 p-4 text-center" data-concern="<?php echo $key; ?>">
                    <div class="concern-icon" style="background-color: <?php echo $concern['color']; ?>;">
                        <i class="<?php echo $concern['icon']; ?>"></i>
                    </div>
                    <h5 class="card-title mb-3"><?php echo $concern['title']; ?></h5>
                    <p class="card-text text-muted"><?php echo $concern['description']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Products Section -->
        <div id="productsSection" style="display: none;">
            <div class="text-center mb-4">
                <h3 id="selectedConcernTitle" class="section-title"></h3>
                <p id="selectedConcernDesc" class="text-muted"></p>
            </div>

            <!-- Product Grids for each concern -->
            <?php foreach ($concerns as $key => $concern): ?>
            <div class="product-grid" id="products-<?php echo $key; ?>">
                <div class="row g-4">
                    <?php 
                    // Filter products by concern (for demo, we'll show all products for each concern)
                    $concernProducts = array_slice($products, 0, 6); // Show first 6 products
                    foreach ($concernProducts as $product): 
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="product-card">
                            <img src="<?php echo $basePath; ?>/assets/<?php echo $product['image']; ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 class="product-image">
                            <div class="card-body p-3">
                                <h6 class="card-title mb-2"><?php echo htmlspecialchars($product['name']); ?></h6>
                                <p class="card-text text-muted small mb-3"><?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-brand">$<?php echo number_format($product['price'], 2); ?></span>
                                    <a href="<?php echo $basePath; ?>/product.php?id=<?php echo $product['id']; ?>" 
                                       class="btn btn-brand btn-sm">View Product</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (count($concernProducts) >= 6): ?>
                <div class="text-center mt-4">
                    <a href="#" class="btn btn-outline-secondary">View All <?php echo $concern['title']; ?> Products</a>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Additional Info Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h3 class="section-title">Not Sure About Your Skin Concerns?</h3>
                <p class="text-muted mb-4">Take our personalized skin quiz to discover the perfect products for your unique skin type and concerns.</p>
                <a href="#" class="btn btn-brand me-3">Take Skin Quiz</a>
                <a href="<?php echo $basePath; ?>/contact.php" class="btn btn-outline-secondary">Consult an Expert</a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?php echo $basePath; ?>/assets/24K-Gold-Face-Mask.webp" alt="Skincare Consultation" class="img-fluid rounded" style="max-width: 300px;">
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const concernCards = document.querySelectorAll('.concern-card');
    const productsSection = document.getElementById('productsSection');
    const selectedTitle = document.getElementById('selectedConcernTitle');
    const selectedDesc = document.getElementById('selectedConcernDesc');
    
    const concerns = <?php echo json_encode($concerns); ?>;
    
    concernCards.forEach(card => {
        card.addEventListener('click', function() {
            const concern = this.dataset.concern;
            
            // Remove active class from all cards
            concernCards.forEach(c => c.classList.remove('active'));
            
            // Add active class to clicked card
            this.classList.add('active');
            
            // Hide all product grids
            document.querySelectorAll('.product-grid').forEach(grid => {
                grid.classList.remove('active');
            });
            
            // Show selected concern products
            const selectedGrid = document.getElementById('products-' + concern);
            if (selectedGrid) {
                selectedGrid.classList.add('active');
            }
            
            // Update section title and description
            selectedTitle.textContent = concerns[concern].title;
            selectedDesc.textContent = concerns[concern].description;
            
            // Show products section
            productsSection.style.display = 'block';
            
            // Smooth scroll to products
            productsSection.scrollIntoView({ behavior: 'smooth' });
        });
    });
});
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>
