<section class="page-heading"><div class="container"><p class="eyebrow">Projects</p><h1>Selected work across technology, energy, and research.</h1></div></section>
<section class="section"><div class="container">
<?php if ($projects === []): ?><p class="empty-state">Project highlights are being updated.</p><?php else: ?>
<div class="card-grid"><?php foreach ($projects as $project): ?><article class="content-card">
    <span class="category"><?= e(ucfirst($project['project_type'])) ?></span><h2><?= e($project['title']) ?></h2><p><?= e($project['summary']) ?></p>
    <?php if ($project['description']): ?><p><?= e($project['description']) ?></p><?php endif; ?>
    <p class="meta"><?= e($project['location']) ?><?= $project['project_year'] ? ' / ' . e($project['project_year']) : '' ?></p>
    <?php if ($project['technologies']): ?><div class="tag-list"><?php foreach (lines($project['technologies']) as $item): ?><span class="category"><?= e($item) ?></span><?php endforeach; ?></div><?php endif; ?>
</article><?php endforeach; ?></div><?php endif; ?>
</div></section>
