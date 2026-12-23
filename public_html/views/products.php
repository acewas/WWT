<section class="page-heading"><div class="container"><p class="eyebrow">Products</p><h1>Products and offers</h1></div></section>
<section class="section"><div class="container">
<?php if ($products === []): ?><p class="empty-state">No products are currently listed. Contact us for a tailored quote.</p><?php else: ?>
<div class="card-grid"><?php foreach ($products as $product): ?><article class="content-card">
    <h2><?= e($product['name']) ?></h2><p><?= e($product['description']) ?></p>
    <?php if ($product['price'] !== null): ?><p class="price"><?= e(number_format((float)$product['price'], 2)) ?></p><?php endif; ?>
    <a class="text-link" href="<?= e(url('contact')) ?>">Ask about this product <i class="bi bi-arrow-right"></i></a>
</article><?php endforeach; ?></div><?php endif; ?>
</div></section>
