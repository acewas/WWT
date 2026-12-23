<section class="page-heading"><div class="container">
    <p class="eyebrow"><?= e(ucwords(str_replace('_', ' ', $service['area']))) ?></p>
    <h1><?= e($service['title']) ?></h1><p class="lead"><?= e($service['summary']) ?></p>
    <a class="button button-gold" href="<?= e(url('contact')) ?>">Discuss this service</a>
</div></section>
<section class="section"><div class="container split-grid">
    <article class="content-card"><h2>About this service</h2><p class="preserve-lines"><?= e($service['description'] ?: $service['summary']) ?></p><h3>Benefits</h3>
        <ul class="check-list"><?php foreach (lines($service['benefits']) as $benefit): ?><li><?= e($benefit) ?></li><?php endforeach; ?></ul>
    </article>
    <aside class="content-card"><h2>Technologies</h2><div class="tag-list"><?php foreach (lines($service['technologies']) as $item): ?><span class="category"><?= e($item) ?></span><?php endforeach; ?></div>
        <h3>Industries</h3><ul class="check-list"><?php foreach (lines($service['industries']) as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
    </aside>
</div></section>
