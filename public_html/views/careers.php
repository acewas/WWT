<section class="page-heading"><div class="container"><p class="eyebrow">Careers</p><h1>Build the future of practical technology with Pandora Deployed Inc.</h1><p class="lead">Explore current opportunities and submit an application online.</p></div></section>
<section class="section"><div class="container">
<?php if ($jobs === []): ?><p class="empty-state">There are no open positions right now. Please check back later.</p><?php else: ?>
<div class="card-grid"><?php foreach ($jobs as $job): ?><article class="content-card">
    <span class="category"><?= e(ucwords(str_replace('_', ' ', $job['employment_type']))) ?></span>
    <h2><?= e($job['title']) ?></h2><p><?= e($job['summary']) ?></p>
    <p class="meta"><?= e($job['location']) ?><?= $job['closing_date'] ? ' / Closes ' . e(formatted_date($job['closing_date'])) : '' ?></p>
    <a class="button button-gold" href="<?= e(url('careers/' . $job['slug'])) ?>">View opportunity</a>
</article><?php endforeach; ?></div><?php endif; ?>
</div></section>
