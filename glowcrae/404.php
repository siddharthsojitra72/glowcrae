<?php
require_once 'inc/init.php';
http_response_code(404);
include __DIR__ . '/inc/header.php';
?>

<style>
.error-section {
    min-height: 70vh;
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.error-content {
    text-align: center;
    padding: 3rem 0;
}

.error-number {
    font-size: 8rem;
    font-weight: 700;
    color: #d4a574;
    line-height: 1;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

.error-title {
    font-size: 2.5rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1rem;
}

.error-subtitle {
    font-size: 1.2rem;
    color: #6c757d;
    margin-bottom: 2rem;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

.btn-brand {
    background: linear-gradient(135deg, #d4a574 0%, #c19660 100%);
    border: none;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 25px;
    font-weight: 500;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    margin: 0.5rem;
}

.btn-brand:hover {
    background: linear-gradient(135deg, #c19660 0%, #b08850 100%);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 165, 116, 0.3);
    color: white;
    text-decoration: none;
}

.btn-outline-brand {
    border: 2px solid #d4a574;
    color: #d4a574;
    background: transparent;
    padding: 0.75rem 2rem;
    border-radius: 25px;
    font-weight: 500;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    margin: 0.5rem;
}

.btn-outline-brand:hover {
    background: #d4a574;
    color: white;
    text-decoration: none;
    transform: translateY(-2px);
}

.error-image {
    max-width: 300px;
    opacity: 0.8;
    margin-bottom: 2rem;
}

.quick-links {
    margin-top: 3rem;
}

.quick-links h5 {
    color: #2c3e50;
    margin-bottom: 1.5rem;
}

.quick-links .list-unstyled {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.quick-links a {
    color: #6c757d;
    text-decoration: none;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.quick-links a:hover {
    color: #d4a574;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

@media (max-width: 768px) {
    .error-number {
        font-size: 6rem;
    }
    
    .error-title {
        font-size: 2rem;
    }
    
    .error-subtitle {
        font-size: 1rem;
    }
}
</style>

<section class="error-section">
    <div class="container">
        <div class="error-content">
            <div class="error-number">404</div>
            <h1 class="error-title">Oops! Page Not Found</h1>
            <p class="error-subtitle">
                The page you're looking for seems to have vanished like a perfect skincare routine! 
                Don't worry, we'll help you find your way back to glowing skin.
            </p>
            
            <img src="<?php echo $basePath; ?>/assets/24K-Gold-Face-Mask.webp" alt="Glowcare Product" class="error-image img-fluid rounded">
            
            <div class="mt-4">
                <a href="<?php echo $basePath; ?>/index.php" class="btn-brand">
                    <i class="bi bi-house-fill me-2"></i>Back to Home
                </a>
                <a href="<?php echo $basePath; ?>/shop-by-concern.php" class="btn-outline-brand">
                    <i class="bi bi-search me-2"></i>Shop by Concern
                </a>
            </div>
            
            <div class="quick-links">
                <h5>Popular Pages</h5>
                <ul class="list-unstyled">
                    <li><a href="<?php echo $basePath; ?>/index.php"><i class="bi bi-house me-1"></i> Home</a></li>
                    <li><a href="<?php echo $basePath; ?>/shop-by-concern.php"><i class="bi bi-grid me-1"></i> Shop by Concern</a></li>
                    <li><a href="<?php echo $basePath; ?>/learn.php"><i class="bi bi-book me-1"></i> Learn</a></li>
                    <li><a href="<?php echo $basePath; ?>/contact.php"><i class="bi bi-envelope me-1"></i> Contact Us</a></li>
                    <li><a href="<?php echo $basePath; ?>/faq.php"><i class="bi bi-question-circle me-1"></i> FAQ</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Help Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3">Need Help Finding Something?</h3>
                <p class="text-muted mb-4">
                    Our skincare experts are here to help you find the perfect products for your skin type and concerns.
                </p>
                <a href="<?php echo $basePath; ?>/contact.php" class="btn-brand">
                    <i class="bi bi-chat-dots me-2"></i>Contact Support
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <i class="bi bi-truck fs-2 text-brand mb-2"></i>
                            <h6>Free Shipping</h6>
                            <small class="text-muted">On orders over $50</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <i class="bi bi-shield-check fs-2 text-brand mb-2"></i>
                            <h6>Secure Payment</h6>
                            <small class="text-muted">100% protected</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Add some interactive elements
document.addEventListener('DOMContentLoaded', function() {
    // Add a subtle animation to the error number
    const errorNumber = document.querySelector('.error-number');
    if (errorNumber) {
        errorNumber.style.opacity = '0';
        errorNumber.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            errorNumber.style.transition = 'all 0.8s ease';
            errorNumber.style.opacity = '1';
            errorNumber.style.transform = 'translateY(0)';
        }, 300);
    }
    
    // Track 404 errors (you can integrate with analytics)
    console.log('404 Error - Page not found:', window.location.href);
});
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>
