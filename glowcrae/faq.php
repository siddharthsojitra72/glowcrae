<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

// FAQ data - in a real application, this could come from database
$faqData = [
    'usage' => [
        [
            'question' => 'How do I know the correct order to apply my skincare products?',
            'answer' => 'The general rule is to apply products from thinnest to thickest:<ul><li>Cleanser</li><li>Toner</li><li>Serum</li><li>Moisturizer</li><li>Sunscreen (AM)</li></ul>'
        ],
        [
            'question' => 'How do I choose the right product for my skin type?',
            'answer' => 'Each product page includes recommendations for skin types. You can also take our skin type quiz or contact support for personalized help.'
        ],
        [
            'question' => 'How often should I use face masks?',
            'answer' => 'Most face masks should be used 1-2 times per week. However, gentle hydrating masks can be used more frequently, while exfoliating masks should be limited to once a week.'
        ],
        [
            'question' => 'Can I use multiple serums together?',
            'answer' => 'Yes, but introduce them gradually. Start with one serum and add others slowly. Apply water-based serums first, followed by oil-based ones.'
        ]
    ],
    'orders' => [
        [
            'question' => 'What payment methods do you accept?',
            'answer' => 'We accept major credit and debit cards (Visa, MasterCard, AmEx), PayPal, and digital wallets like Apple Pay and Google Pay.'
        ],
        [
            'question' => 'How long does shipping take?',
            'answer' => 'Standard shipping takes 3-5 business days. Express shipping (1-2 business days) is available for an additional fee. Free shipping on orders over $50.'
        ],
        [
            'question' => 'Can I modify or cancel my order?',
            'answer' => 'Orders can be modified or cancelled within 1 hour of placement. After that, please contact customer support for assistance.'
        ],
        [
            'question' => 'What is your return policy?',
            'answer' => 'We offer a 30-day return policy for unopened products. Opened products can be returned within 14 days if you\'re not satisfied.'
        ]
    ],
    'support' => [
        [
            'question' => 'How can I contact Glowcare customer support?',
            'answer' => 'You can reach us at <a href="mailto:support@glowcare.com">support@glowcare.com</a> or <a href="tel:+18001234567">+1 (800) 123-4567</a>. Our team is available Monday–Friday, 9 AM – 6 PM EST.'
        ],
        [
            'question' => 'Do you offer virtual consultations?',
            'answer' => 'Yes! We offer free 15-minute virtual skincare consultations with our licensed estheticians. Book through your account dashboard.'
        ],
        [
            'question' => 'How do I track my order?',
            'answer' => 'You\'ll receive a tracking number via email once your order ships. You can also track orders through your account dashboard.'
        ],
        [
            'question' => 'Do you have a loyalty program?',
            'answer' => 'Yes! Our Glow Rewards program gives you points for every purchase, reviews, and referrals. Points can be redeemed for discounts on future orders.'
        ]
    ]
];

$pageTitle = 'FAQ - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Header -->
                <div class="text-center mb-5">
                    <h1 class="h3 fw-bold">Frequently Asked Questions</h1>
                    <p class="text-muted">Find answers to common questions about our products and services</p>
                </div>

                <!-- FAQ Tabs -->
                <ul class="nav nav-tabs justify-content-center mb-4" id="faqTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="usage-tab" data-bs-toggle="tab" data-bs-target="#usage" type="button" role="tab">
                            <i class="bi bi-droplet me-2"></i>Product Usage
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">
                            <i class="bi bi-bag me-2"></i>Orders & Payments
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="support-tab" data-bs-toggle="tab" data-bs-target="#support" type="button" role="tab">
                            <i class="bi bi-headset me-2"></i>Customer Support
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="faqTabContent">
                    <!-- Product Usage -->
                    <div class="tab-pane fade show active" id="usage" role="tabpanel">
                        <div class="accordion" id="usageAccordion">
                            <?php foreach ($faqData['usage'] as $index => $faq): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#usage-q<?php echo $index; ?>">
                                        <?php echo htmlspecialchars($faq['question']); ?>
                                    </button>
                                </h2>
                                <div id="usage-q<?php echo $index; ?>" class="accordion-collapse collapse" data-bs-parent="#usageAccordion">
                                    <div class="accordion-body">
                                        <?php echo $faq['answer']; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Orders & Payments -->
                    <div class="tab-pane fade" id="orders" role="tabpanel">
                        <div class="accordion" id="ordersAccordion">
                            <?php foreach ($faqData['orders'] as $index => $faq): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#orders-q<?php echo $index; ?>">
                                        <?php echo htmlspecialchars($faq['question']); ?>
                                    </button>
                                </h2>
                                <div id="orders-q<?php echo $index; ?>" class="accordion-collapse collapse" data-bs-parent="#ordersAccordion">
                                    <div class="accordion-body">
                                        <?php echo $faq['answer']; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Customer Support -->
                    <div class="tab-pane fade" id="support" role="tabpanel">
                        <div class="accordion" id="supportAccordion">
                            <?php foreach ($faqData['support'] as $index => $faq): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#support-q<?php echo $index; ?>">
                                        <?php echo htmlspecialchars($faq['question']); ?>
                                    </button>
                                </h2>
                                <div id="support-q<?php echo $index; ?>" class="accordion-collapse collapse" data-bs-parent="#supportAccordion">
                                    <div class="accordion-body">
                                        <?php echo $faq['answer']; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Contact CTA -->
                <div class="text-center mt-5">
                    <div class="info-box">
                        <h3 class="h5 mb-3">Still have questions?</h3>
                        <p class="text-muted mb-4">Our customer support team is here to help you with any questions or concerns.</p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                            <a href="contact.php" class="btn btn-brand">Contact Support</a>
                            <a href="mailto:support@glowcare.com" class="btn btn-outline-brand">Email Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
