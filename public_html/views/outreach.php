<section class="page-heading"><div class="container"><p class="eyebrow">Outreach</p><h1>Community impact through STEM, renewable energy, and practical technology.</h1></div></section>
<section class="section"><div class="container">
<?php if ($events === []): ?><p class="empty-state">Outreach programs and events will be listed here.</p><?php else: ?>
<div class="card-grid"><?php foreach ($events as $event): ?><article class="content-card">
    <span class="category"><?= e($event['program_type'] ?: 'Outreach') ?></span><h2><?= e($event['title']) ?></h2><p><?= e($event['summary']) ?></p>
    <?php if ($event['description']): ?><p><?= e($event['description']) ?></p><?php endif; ?>
    <p class="meta"><?= e($event['location']) ?><?= $event['event_date'] ? ' / ' . e(formatted_date($event['event_date'])) : '' ?></p>
</article><?php endforeach; ?></div><?php endif; ?>
</div></section>
