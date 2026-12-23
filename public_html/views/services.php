<section class="page-heading"><div class="container"><p class="eyebrow">Services</p><h1>Practical solutions across software, energy, and professional development.</h1></div></section>
<section class="section"><div class="container">
    <?php if ($services === []): ?><p class="empty-state">Services are being updated. Please contact us to discuss your needs.</p><?php else: ?>
    <div class="card-grid"><?php foreach ($services as $service): ?><article class="content-card">
        <span class="card-icon"><i class="bi <?= e($service['icon'] ?: 'bi-check2-circle') ?>"></i></span>
        <span class="category"><?= e(ucwords(str_replace('_', ' ', $service['area']))) ?></span>
        <h2><?= e($service['title']) ?></h2><p><?= e($service['summary']) ?></p>
        <a class="text-link" href="<?= e(url('services/' . $service['slug'])) ?>">Explore service <i class="bi bi-arrow-right"></i></a>
    </article><?php endforeach; ?></div><?php endif; ?>
</div></section>
<?php if ($plans !== []): ?><section class="section section-soft"><div class="container">
    <div class="section-heading"><p class="eyebrow">Engagement models</p><h2>Ways to work with us</h2></div>
    <div class="card-grid"><?php foreach ($plans as $plan): ?><article class="content-card">
        <h3><?= e($plan['name']) ?></h3><p class="price"><?= e($plan['price']) ?></p><p><?= e($plan['description']) ?></p>
        <ul class="check-list"><?php foreach (lines($plan['features']) as $feature): ?><li><?= e($feature) ?></li><?php endforeach; ?></ul>
    </article><?php endforeach; ?></div>
</div></section><?php endif; ?>
