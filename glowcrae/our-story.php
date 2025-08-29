<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

$pageTitle = 'Our Story - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<section class="py-5">
    <div class="container">
        <!-- Hero Section -->
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold mb-4">Our Story</h1>
                <p class="lead text-muted mb-4">
                    Born from a passion for clean, effective skincare, GLOWCARE was founded on the belief that everyone deserves to feel confident in their own skin.
                </p>
                <p class="text-muted">
                    What started as a personal journey to find gentle yet powerful skincare solutions has grown into a mission to help people worldwide achieve their healthiest, most radiant skin.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="ratio ratio-4x3">
                    <img src="assets/24K-Gold-Face-Mask.webp" alt="Our Story" class="rounded-3 object-fit-cover">
                </div>
            </div>
        </div>

        <!-- Mission & Values -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="info-box text-center h-100">
                    <i class="bi bi-heart display-4 text-brand mb-3"></i>
                    <h3 class="h5 fw-bold mb-3">Our Mission</h3>
                    <p class="text-muted">
                        To deliver clean, science-backed skincare products that nourish your skin and reveal its natural glow, while being kind to both you and the planet.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box text-center h-100">
                    <i class="bi bi-leaf display-4 text-brand mb-3"></i>
                    <h3 class="h5 fw-bold mb-3">Our Values</h3>
                    <p class="text-muted">
                        We believe in transparency, sustainability, and inclusivity. Every product is formulated with carefully selected ingredients and tested for safety and efficacy.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box text-center h-100">
                    <i class="bi bi-star display-4 text-brand mb-3"></i>
                    <h3 class="h5 fw-bold mb-3">Our Promise</h3>
                    <p class="text-muted">
                        We're committed to creating products that work for all skin types and tones, backed by science and made with love for your skin's unique needs.
                    </p>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8">
                <h2 class="h3 fw-bold text-center mb-5">Our Journey</h2>
                
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-brand"></div>
                        <div class="timeline-content">
                            <h4 class="h6 fw-bold">2020 - The Beginning</h4>
                            <p class="text-muted">Founded with a simple mission: create effective, clean skincare that works for everyone. Started with our signature Gold Face Mask.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker bg-brand"></div>
                        <div class="timeline-content">
                            <h4 class="h6 fw-bold">2021 - Product Expansion</h4>
                            <p class="text-muted">Launched our complete skincare line including serums, moisturizers, and eye creams, all formulated with premium ingredients.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker bg-brand"></div>
                        <div class="timeline-content">
                            <h4 class="h6 fw-bold">2022 - Community Growth</h4>
                            <p class="text-muted">Reached 10,000+ happy customers and launched our educational platform to help people understand their skin better.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker bg-brand"></div>
                        <div class="timeline-content">
                            <h4 class="h6 fw-bold">2023 - Sustainability Focus</h4>
                            <p class="text-muted">Introduced eco-friendly packaging and partnered with sustainable ingredient suppliers to reduce our environmental impact.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker bg-brand"></div>
                        <div class="timeline-content">
                            <h4 class="h6 fw-bold">2024 - Innovation Continues</h4>
                            <p class="text-muted">Launching new advanced formulations and expanding our reach to help even more people achieve their skincare goals.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="row mb-5">
            <div class="col-12 text-center mb-4">
                <h2 class="h3 fw-bold">Meet Our Team</h2>
                <p class="text-muted">The passionate people behind GLOWCARE</p>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="info-box text-center">
                    <div class="ratio ratio-1x1 mb-3">
                        <img src="assets/Skin1.svg" alt="Team Member" class="rounded-circle object-fit-cover">
                    </div>
                    <h4 class="h6 fw-bold">Dr. Sarah Johnson</h4>
                    <p class="text-muted small">Founder & Chief Formulator</p>
                    <p class="small">Dermatologist with 15+ years of experience in skincare research and development.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="info-box text-center">
                    <div class="ratio ratio-1x1 mb-3">
                        <img src="assets/Bright-Eye-Cream.webp" alt="Team Member" class="rounded-circle object-fit-cover">
                    </div>
                    <h4 class="h6 fw-bold">Michael Chen</h4>
                    <p class="text-muted small">Head of Product Development</p>
                    <p class="small">Cosmetic chemist specializing in natural and sustainable ingredient formulations.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="info-box text-center">
                    <div class="ratio ratio-1x1 mb-3">
                        <img src="assets/24K-Gold-Face-Mask.webp" alt="Team Member" class="rounded-circle object-fit-cover">
                    </div>
                    <h4 class="h6 fw-bold">Emma Rodriguez</h4>
                    <p class="text-muted small">Customer Experience Lead</p>
                    <p class="small">Dedicated to ensuring every customer has an exceptional experience with our products.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="info-box text-center">
                    <div class="ratio ratio-1x1 mb-3">
                        <img src="assets/Skin1.svg" alt="Team Member" class="rounded-circle object-fit-cover">
                    </div>
                    <h4 class="h6 fw-bold">James Wilson</h4>
                    <p class="text-muted small">Sustainability Director</p>
                    <p class="small">Environmental scientist focused on creating eco-friendly packaging and sourcing practices.</p>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="row g-4 mb-5">
            <div class="col-6 col-md-3 text-center">
                <div class="info-box">
                    <div class="display-6 fw-bold text-brand">50K+</div>
                    <p class="text-muted mb-0">Happy Customers</p>
                </div>
            </div>
            <div class="col-6 col-md-3 text-center">
                <div class="info-box">
                    <div class="display-6 fw-bold text-brand">25+</div>
                    <p class="text-muted mb-0">Premium Products</p>
                </div>
            </div>
            <div class="col-6 col-md-3 text-center">
                <div class="info-box">
                    <div class="display-6 fw-bold text-brand">4.8</div>
                    <p class="text-muted mb-0">Average Rating</p>
                </div>
            </div>
            <div class="col-6 col-md-3 text-center">
                <div class="info-box">
                    <div class="display-6 fw-bold text-brand">100%</div>
                    <p class="text-muted mb-0">Cruelty-Free</p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center">
            <div class="info-box bg-light">
                <h3 class="h4 fw-bold mb-3">Join Our Journey</h3>
                <p class="text-muted mb-4">
                    Ready to discover what clean, effective skincare can do for you? 
                    Explore our products and become part of the GLOWCARE family.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="index.php" class="btn btn-brand">Shop Now</a>
                    <a href="contact.php" class="btn btn-outline-brand">Get in Touch</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 0.75rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: var(--bs-border-color);
}

.timeline-item {
    position: relative;
    margin-bottom: 2rem;
}

.timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0.25rem;
    width: 1rem;
    height: 1rem;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 0 0 2px var(--bs-border-color);
}

.timeline-content {
    padding-left: 1rem;
}

@media (max-width: 768px) {
    .timeline {
        padding-left: 1.5rem;
    }
    
    .timeline-marker {
        left: -1.5rem;
    }
}
</style>

<?php include __DIR__ . '/inc/footer.php'; ?>
