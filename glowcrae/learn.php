<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

// Educational content data
$learningContent = [
    [
        'title' => 'Understanding Your Skin Type',
        'excerpt' => 'Learn how to identify your skin type and choose the right products for optimal results.',
        'content' => 'Your skin type is determined by genetics, but can be influenced by factors like age, hormones, and environment. The main skin types are normal, dry, oily, combination, and sensitive. Understanding your skin type is crucial for building an effective skincare routine.',
        'category' => 'Basics',
        'read_time' => '5 min read',
        'image' => 'assets/Skin1.svg'
    ],
    [
        'title' => 'The Science of Anti-Aging',
        'excerpt' => 'Discover the key ingredients that fight signs of aging and how they work at the cellular level.',
        'content' => 'Anti-aging skincare focuses on preventing and reversing signs of aging through ingredients like retinoids, peptides, antioxidants, and alpha hydroxy acids. These ingredients work by stimulating collagen production, accelerating cell turnover, and protecting against environmental damage.',
        'category' => 'Advanced',
        'read_time' => '8 min read',
        'image' => 'assets/24K-Gold-Face-Mask.webp'
    ],
    [
        'title' => 'Building Your Perfect Routine',
        'excerpt' => 'Step-by-step guide to creating a personalized skincare routine that works for you.',
        'content' => 'A good skincare routine should be consistent, suitable for your skin type, and address your specific concerns. Start with the basics: cleanser, moisturizer, and sunscreen. Then gradually add targeted treatments like serums and masks.',
        'category' => 'Routines',
        'read_time' => '6 min read',
        'image' => 'assets/Bright-Eye-Cream.webp'
    ],
    [
        'title' => 'Ingredient Spotlight: Hyaluronic Acid',
        'excerpt' => 'Everything you need to know about this powerful hydrating ingredient.',
        'content' => 'Hyaluronic acid is a humectant that can hold up to 1000 times its weight in water. It helps maintain skin hydration, plumpness, and elasticity. Suitable for all skin types, it can be found in serums, moisturizers, and masks.',
        'category' => 'Ingredients',
        'read_time' => '4 min read',
        'image' => 'assets/24K-Gold-Face-Mask.webp'
    ]
];

$pageTitle = 'Learn - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<section class="py-5">
    <div class="container">
        <!-- Header -->
        <div class="text-center mb-5">
            <h1 class="h3 fw-bold">Skincare Education</h1>
            <p class="text-muted">Discover the science behind beautiful skin with our expert guides and tips</p>
        </div>

        <!-- Featured Article -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="info-box overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <img src="<?php echo $learningContent[0]['image']; ?>" alt="<?php echo htmlspecialchars($learningContent[0]['title']); ?>" class="img-fluid h-100 object-fit-cover">
                        </div>
                        <div class="col-md-6 p-4 d-flex flex-column justify-content-center">
                            <span class="badge bg-brand mb-2 align-self-start">Featured</span>
                            <h2 class="h4 fw-bold mb-3"><?php echo htmlspecialchars($learningContent[0]['title']); ?></h2>
                            <p class="text-muted mb-3"><?php echo htmlspecialchars($learningContent[0]['excerpt']); ?></p>
                            <div class="d-flex align-items-center justify-content-between">
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i><?php echo $learningContent[0]['read_time']; ?>
                                </small>
                                <button class="btn btn-brand" onclick="readArticle(0)">Read More</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Filter -->
        <div class="text-center mb-4">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-brand active" onclick="filterCategory('all')">All Topics</button>
                <button type="button" class="btn btn-outline-brand" onclick="filterCategory('Basics')">Basics</button>
                <button type="button" class="btn btn-outline-brand" onclick="filterCategory('Advanced')">Advanced</button>
                <button type="button" class="btn btn-outline-brand" onclick="filterCategory('Routines')">Routines</button>
                <button type="button" class="btn btn-outline-brand" onclick="filterCategory('Ingredients')">Ingredients</button>
            </div>
        </div>

        <!-- Articles Grid -->
        <div class="row g-4" id="articlesGrid">
            <?php foreach (array_slice($learningContent, 1) as $index => $article): ?>
            <div class="col-md-6 col-lg-4 article-card" data-category="<?php echo $article['category']; ?>">
                <div class="info-box h-100">
                    <div class="ratio ratio-16x9 mb-3">
                        <img src="<?php echo $article['image']; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="rounded object-fit-cover">
                    </div>
                    <div class="p-3">
                        <span class="badge bg-light text-dark mb-2"><?php echo $article['category']; ?></span>
                        <h3 class="h6 fw-bold mb-2"><?php echo htmlspecialchars($article['title']); ?></h3>
                        <p class="text-muted small mb-3"><?php echo htmlspecialchars($article['excerpt']); ?></p>
                        <div class="d-flex align-items-center justify-content-between">
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i><?php echo $article['read_time']; ?>
                            </small>
                            <button class="btn btn-sm btn-outline-brand" onclick="readArticle(<?php echo $index + 1; ?>)">Read</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Newsletter Signup -->
        <div class="text-center mt-5">
            <div class="info-box bg-light">
                <h3 class="h5 fw-bold mb-3">Stay Updated</h3>
                <p class="text-muted mb-4">Get the latest skincare tips and product updates delivered to your inbox</p>
                <form class="row g-2 justify-content-center" id="newsletterForm">
                    <div class="col-auto">
                        <input type="email" class="form-control" name="email" placeholder="Your email address" required>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-brand">Subscribe</button>
                    </div>
                </form>
                <div id="subscriptionMessage" class="mt-3" style="display: none;"></div>
            </div>
        </div>
    </div>
</section>

<!-- Article Modal -->
<div class="modal fade" id="articleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="articleTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="articleContent">
                <!-- Article content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-brand">Save to Favorites</button>
            </div>
        </div>
    </div>
</div>

<script>
const articles = <?php echo json_encode($learningContent); ?>;

function readArticle(index) {
    const article = articles[index];
    document.getElementById('articleTitle').textContent = article.title;
    document.getElementById('articleContent').innerHTML = `
        <div class="mb-3">
            <img src="${article.image}" alt="${article.title}" class="img-fluid rounded mb-3">
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="badge bg-brand">${article.category}</span>
                <small class="text-muted"><i class="bi bi-clock me-1"></i>${article.read_time}</small>
            </div>
        </div>
        <p class="lead">${article.excerpt}</p>
        <p>${article.content}</p>
        <div class="alert alert-info">
            <i class="bi bi-lightbulb me-2"></i>
            <strong>Pro Tip:</strong> Always patch test new products before incorporating them into your routine.
        </div>
    `;
    
    const modal = new bootstrap.Modal(document.getElementById('articleModal'));
    modal.show();
}

function filterCategory(category) {
    const cards = document.querySelectorAll('.article-card');
    const buttons = document.querySelectorAll('.btn-group .btn');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Filter cards
    cards.forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Newsletter subscription functionality
document.getElementById('newsletterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const formData = new FormData(form);
    const messageDiv = document.getElementById('subscriptionMessage');
    const submitBtn = form.querySelector('button[type="submit"]');
    
    // Show loading state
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
            messageDiv.className = 'mt-3 alert alert-success';
            messageDiv.textContent = data.message;
            form.reset();
        } else {
            messageDiv.className = 'mt-3 alert alert-danger';
            messageDiv.textContent = data.message;
        }
    })
    .catch(error => {
        messageDiv.style.display = 'block';
        messageDiv.className = 'mt-3 alert alert-danger';
        messageDiv.textContent = 'Something went wrong. Please try again.';
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Subscribe';
    });
});
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>
