<?php
$plans = [
    [
        'name'     => 'Basic',
        'price'    => '19',
        'tagline'  => 'For small shops getting started.',
        'features' => ['1 register', 'Up to 500 products', 'Daily sales reports', 'Email support'],
        'featured' => false,
        'cta'      => 'Choose Basic',
    ],
    [
        'name'     => 'Pro',
        'price'    => '49',
        'tagline'  => 'For growing businesses.',
        'features' => ['Up to 5 registers', 'Unlimited products', 'Advanced analytics', 'Customer loyalty', 'Priority support'],
        'featured' => true,
        'cta'      => 'Choose Pro',
    ],
    [
        'name'     => 'Enterprise',
        'price'    => '129',
        'tagline'  => 'For multi-location chains.',
        'features' => ['Unlimited registers', 'Multi-store inventory', 'API & integrations', 'Dedicated account manager', '24/7 phone support'],
        'featured' => false,
        'cta'      => 'Contact Sales',
    ],
];
?>
<section class="section pricing" id="pricing" aria-labelledby="pricing-title">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Pricing</span>
            <h2 id="pricing-title">Simple plans that grow with you</h2>
            <p>No setup fees. No long contracts. Cancel any time.</p>
        </div>
        <div class="pricing-grid">
            <?php foreach ($plans as $plan): ?>
                <article class="price-card<?= $plan['featured'] ? ' is-featured' : '' ?>">
                    <?php if ($plan['featured']): ?>
                        <span class="badge">Most popular</span>
                    <?php endif; ?>
                    <h3><?= e($plan['name']) ?></h3>
                    <p class="plan-tagline"><?= e($plan['tagline']) ?></p>
                    <p class="price"><span class="currency">$</span><?= e($plan['price']) ?><span class="period">/month</span></p>
                    <ul class="plan-features">
                        <?php foreach ($plan['features'] as $item): ?>
                            <li><?= e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="#contact" class="btn <?= $plan['featured'] ? 'btn-primary' : 'btn-outline' ?> btn-block" data-plan="<?= e($plan['name']) ?>"><?= e($plan['cta']) ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
