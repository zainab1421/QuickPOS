<?php
$features = [
    [
        'title' => 'Inventory Management',
        'text'  => 'Track stock in real time across every location and get alerts before popular items run out.',
        'icon'  => '<path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5M12 13v8"/>',
    ],
    [
        'title' => 'Sales Analytics',
        'text'  => 'See your best sellers, peak hours and daily revenue on clear dashboards built for quick decisions.',
        'icon'  => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/>',
    ],
    [
        'title' => 'Customer Profiles',
        'text'  => 'Save customer history, reward repeat visits with loyalty points and send personalised offers.',
        'icon'  => '<circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0"/><path d="M17 11a3 3 0 1 0 0-6M22 21a6 6 0 0 0-4-5.6"/>',
    ],
    [
        'title' => 'Easy Integrations',
        'text'  => 'Connect card readers, receipt printers, accounting tools and online stores in a few clicks.',
        'icon'  => '<path d="M9 7V3M15 7V3M7 7h10v4a5 5 0 0 1-10 0V7Z"/><path d="M12 16v5"/>',
    ],
];
?>
<section class="section features" id="features" aria-labelledby="features-title">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Features</span>
            <h2 id="features-title">Everything you need at the counter</h2>
            <p>One system for selling, stock and customers, without the complexity of enterprise software.</p>
        </div>
        <div class="feature-grid">
            <?php foreach ($features as $feature): ?>
                <article class="feature-card">
                    <div class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $feature['icon'] ?></svg>
                    </div>
                    <h3><?= e($feature['title']) ?></h3>
                    <p><?= e($feature['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
