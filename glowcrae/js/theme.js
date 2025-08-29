const heroSwiper = new Swiper(".hero-swiper", {
    effect: "fade",
    autoplay: {
        delay: 4000,
        disableOnInteraction: false
    },
    speed: 800,
    thumbs: {
        swiper: null
    },
    on: {
        slideChange: function () {
            document.getElementById("slideCounter").innerText = (this.activeIndex + 1) + " / " +
                this.slides.length;
            updateProgress(this.activeIndex);
            updateThumbs(this.activeIndex);
        }
    }
});

const thumbSwiper = new Swiper(".thumb-swiper", {
    slidesPerView: 3,
    spaceBetween: 10,
});

// Make thumbs clickable
thumbSwiper.slides.forEach((slide, index) => {
    slide.querySelector("button").addEventListener("click", () => {
        heroSwiper.slideTo(index);
    });
});

// Progress indicators
const progressContainer = document.getElementById("progressIndicators");
heroSwiper.slides.forEach((_, index) => {
    const btn = document.createElement("div");
    btn.style.height = "6px";
    btn.style.borderRadius = "4px";
    btn.style.transition = "all 0.3s ease";
    btn.style.width = index === 0 ? "50px" : "30px";
    btn.style.backgroundColor = index === 0 ? "#AB8872" : "#ddd";
    btn.addEventListener("click", () => heroSwiper.slideTo(index));
    progressContainer.appendChild(btn);
});

function updateProgress(activeIndex) {
    [...progressContainer.children].forEach((el, i) => {
        el.style.width = i === activeIndex ? "50px" : "30px";
        el.style.backgroundColor = i === activeIndex ? "#AB8872" : "#ddd";
    });
}

function updateThumbs(activeIndex) {
    thumbSwiper.slides.forEach((slide, i) => {
        slide.querySelector("button").classList.toggle("active", i === activeIndex);
    });
}

updateProgress(0);
updateThumbs(0);


var swiper = new Swiper(".mySwiper", {
    spaceBetween: 20,
    slidesPerView: 1,
    loop: true,
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    autoplay: {
        delay: 4500,
        disableOnInteraction: false,
    },
    breakpoints: {
        640: {
            slidesPerView: 1,
            spaceBetween: 20
        },
        768: {
            slidesPerView: 2,
            spaceBetween: 20
        },
        1200: {
            slidesPerView: 3,
            spaceBetween: 30
        }
    }
});

document.getElementById("newsletterForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const emailInput = document.getElementById("newsletterEmail");
    const msg = document.getElementById("newsletterMsg");
    const email = emailInput.value.trim();
    const isValidEmail = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/.test(email);

    if (!email) {
        msg.textContent = "Please enter your email address.";
        msg.className = "small text-danger";
        return;
    }
    if (!isValidEmail) {
        msg.textContent = "Please enter a valid email address.";
        msg.className = "small text-danger";
        return;
    }

    msg.textContent = "Thanks for subscribing! Check your email for confirmation.";
    msg.className = "small text-success";
    emailInput.value = "";
    setTimeout(() => {
        msg.textContent = "";
    }, 5000);
});

// Dynamic Year
document.getElementById("year").textContent = new Date().getFullYear();

// AJAX Add to Cart functionality
function addToCart(productId, quantity, productSlug) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('product_slug', productSlug);

    // Show loading state
    const addToCartBtn = document.querySelector('button[name="add_to_cart"]');
    const originalText = addToCartBtn.innerHTML;
    addToCartBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Adding...';
    addToCartBtn.disabled = true;

    fetch('add-to-cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count in header
            updateCartCount(data.cart_count);
            
            // Show success notification
            showNotification(data.message, 'success');
            
            // Optional: Update button text temporarily
            addToCartBtn.innerHTML = '<i class="bi bi-check-circle"></i> Added!';
            setTimeout(() => {
                addToCartBtn.innerHTML = originalText;
                addToCartBtn.disabled = false;
            }, 2000);
        } else {
            showNotification(data.message, 'error');
            addToCartBtn.innerHTML = originalText;
            addToCartBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to add item to cart', 'error');
        addToCartBtn.innerHTML = originalText;
        addToCartBtn.disabled = false;
    });
}

// Quick Add to Cart functionality for homepage buttons
function addToCartQuick(productId, quantity, productSlug, button, originalText) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('product_slug', productSlug);

    fetch('add-to-cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count in header
            updateCartCount(data.cart_count);
            
            // Show success notification
            showNotification(data.message, 'success');
            
            // Update button text temporarily
            button.innerHTML = '<i class="bi bi-check-circle"></i>';
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 2000);
        } else {
            showNotification(data.message, 'error');
            button.innerHTML = originalText;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to add item to cart', 'error');
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

// Update cart count in header
function updateCartCount(count) {
    const cartCountElements = document.querySelectorAll('.cart-count, #cart-count');
    cartCountElements.forEach(element => {
        element.textContent = count;
        if (count > 0) {
            element.style.display = 'inline';
        }
    });
}

// Show notification
function showNotification(message, type = 'success') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.cart-notification');
    existingNotifications.forEach(notification => notification.remove());

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `cart-notification alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    notification.style.cssText = `
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border: none;
        border-radius: 8px;
    `;
    
    notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'} me-2"></i>
            <span>${message}</span>
            <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `;

    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Initialize add to cart functionality when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Handle add to cart form submission
    const addToCartForm = document.querySelector('form[method="post"]');
    if (addToCartForm && addToCartForm.querySelector('button[name="add_to_cart"]')) {
        addToCartForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const productId = this.querySelector('input[name="product_id"]').value;
            const quantity = this.querySelector('input[name="quantity"]').value;
            const productSlug = new URLSearchParams(window.location.search).get('slug');
            
            addToCart(productId, quantity, productSlug);
        });
    }

    // Handle quick add to cart buttons (for homepage/category pages)
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('quick-add-to-cart') || e.target.closest('.quick-add-to-cart')) {
            e.preventDefault();
            const button = e.target.classList.contains('quick-add-to-cart') ? e.target : e.target.closest('.quick-add-to-cart');
            const productId = button.dataset.productId;
            const productSlug = button.dataset.productSlug;
            
            // Show loading state on the specific button
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="bi bi-hourglass-split"></i>';
            button.disabled = true;
            
            // Call addToCart with button reference for proper feedback
            addToCartQuick(productId, 1, productSlug, button, originalText);
        }
        
        // Handle wishlist toggle buttons
        if (e.target.classList.contains('wishlist-btn') || e.target.closest('.wishlist-btn')) {
            e.preventDefault();
            const button = e.target.classList.contains('wishlist-btn') ? e.target : e.target.closest('.wishlist-btn');
            const productId = button.dataset.productId;
            const heartIcon = button.querySelector('i');
            
            // Show loading state
            const originalIcon = heartIcon.className;
            heartIcon.className = 'bi bi-hourglass-split';
            button.disabled = true;
            
            fetch('toggle-wishlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&action=toggle`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.action === 'added') {
                        heartIcon.className = 'bi bi-heart-fill text-danger';
                        showNotification('Added to wishlist', 'success');
                    } else {
                        heartIcon.className = 'bi bi-heart';
                        showNotification('Removed from wishlist', 'success');
                    }
                } else {
                    heartIcon.className = originalIcon;
                    showNotification(data.message || 'Error updating wishlist', 'error');
                }
            })
            .catch(error => {
                heartIcon.className = originalIcon;
                showNotification('Error updating wishlist', 'error');
            })
            .finally(() => {
                button.disabled = false;
            });
        }
    });
});


