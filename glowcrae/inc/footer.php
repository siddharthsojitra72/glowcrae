    <footer class="footer pt-5 pb-3">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-3 menu-link">
                    <div class="footer-logo mb-3">
                        <a href="/"><img src="<?php echo $basePath; ?>/assets/GLOWCARE.svg" alt="Glowcare Logo"></a>
                    </div>
                    <p class="small">GLOWCARE delivers clean, science-backed skincare to nourish your skin and reveal its natural glow.</p>
                    <ul class="list-unstyled small">
                        <li><strong>Email:</strong> <a href="mailto:support@glowcare.com">support@glowcare.com</a></li>
                        <li><strong>Phone:</strong> <a href="tel:+18001234567">+1 (800) 123-4567</a></li>
                        <li><strong>Address:</strong> 123 Glowcare Lane, Beauty City, GJ 395010, India</li>
                    </ul>
                </div>
                <div class="col-6 col-md-6 col-lg-3 menu-link">
                    <h5 class="fw-semibold mb-3">Explore Glowcare</h5>
                    <ul class="list-unstyled small">
                        <li><a href="<?php echo $basePath; ?>/index.php">Home</a></li>
                        <li><a href="#">Shop</a></li>
                        <li><a href="<?php echo $basePath; ?>/shop-by-concern.php">Shop by Concern</a></li>
                        <li><a href="<?php echo $basePath; ?>/learn.php">Learn</a></li>
                        <li><a href="<?php echo $basePath; ?>/contact.php">Contact Us</a></li>
                        <li><a href="<?php echo $basePath; ?>/faq.php">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-6 col-lg-3 menu-link">
                    <h5 class="fw-semibold mb-3">Help & Support</h5>
                    <ul class="list-unstyled small">
                        <li><a href="#">Shipping & Returns</a></li>
                        <li><a href="#">Track Your Order</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                        <li><a href="#">Wholesale Inquiries</a></li>
                    </ul>
                </div>
                <div class="col-12 col-md-6 col-lg-3 menu-link">
                    <h5 class="fw-semibold mb-3">Join the Glowcare Community</h5>
                    <form id="footerNewsletterForm" class="position-relative mb-3">
                        <input type="email" name="email" class="form-control newsletter-input" placeholder="Your email address" required>
                        <button type="submit" class="btn-arrow" aria-label="Submit Email">➜</button>
                        <div id="footerNewsletterMsg" class="small mt-2"></div>
                    </form>
                    <p class="small">Share your details to get store info, updates, and brand news.</p>
                    <h6 class="small fw-medium mt-4">Follow Us</h6>
                    <div class="d-flex gap-3 small">
                        <a href="https://facebook.com" target="_blank">Facebook</a>
                        <a href="https://instagram.com" target="_blank">Instagram</a>
                        <a href="https://twitter.com" target="_blank">Twitter</a>
                        <a href="https://pinterest.com" target="_blank">Pinterest</a>
                    </div>
                </div>
            </div>
            <div class="text-center small mt-4 pt-3 border-top">&copy; <span id="year"></span> GLOWCARE. All rights reserved.</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script src="<?php echo $basePath; ?>/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
        
        // Footer newsletter subscription functionality
        document.getElementById('footerNewsletterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            const messageDiv = document.getElementById('footerNewsletterMsg');
            const submitBtn = form.querySelector('button[type="submit"]');
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.textContent = '...';
            
            fetch('<?php echo $basePath; ?>/subscribe.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                messageDiv.style.display = 'block';
                
                if (data.success) {
                    messageDiv.className = 'small mt-2 text-success';
                    messageDiv.textContent = 'Thank you for subscribing!';
                    form.reset();
                } else {
                    messageDiv.className = 'small mt-2 text-danger';
                    messageDiv.textContent = data.message;
                }
            })
            .catch(error => {
                messageDiv.style.display = 'block';
                messageDiv.className = 'small mt-2 text-danger';
                messageDiv.textContent = 'Something went wrong. Please try again.';
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = '➜';
            });
        });
    </script>
</body>

</html>

