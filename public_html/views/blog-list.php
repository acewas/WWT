<section class="page-heading"><div class="container">
    <p class="eyebrow">Knowledge hub</p><h1><?= $category ? e($category['name']) . ' articles' : 'Insights, guides, and updates.' ?></h1>
    <form class="search-form" method="get" action="<?= e(url('blog')) ?>">
        <?php if ($category): ?><input type="hidden" name="category" value="<?= e($category['slug']) ?>"><?php endif; ?>
        <label class="visually-hidden" for="blog-search">Search articles</label>
        <input id="blog-search" type="search" name="q" value="<?= e($search) ?>" placeholder="Search articles">
        <button class="button button-gold" type="submit">Search</button>
    </form>
</div></section>
<section class="section"><div class="container blog-layout">
    <div>
        <?php if ($posts === []): ?><p class="empty-state">No articles found.</p><?php else: ?>
        <div class="card-grid"><?php foreach ($posts as $post): ?><article class="content-card">
            <?php if ($post['category_name']): ?><a class="category" href="<?= e(url('blog/category/' . $post['category_slug'])) ?>"><?= e($post['category_name']) ?></a><?php endif; ?>
            <h2><a href="<?= e(url('blog/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h2>
            <p><?= e($post['summary']) ?></p><span class="meta"><?= e(formatted_date($post['published_at'])) ?></span>
        </article><?php endforeach; ?></div>
        <?php endif; ?>
        <?php if ($totalPages > 1): ?><nav class="pagination-links" aria-label="Blog pages">
            <?php if ($page > 1): ?><a href="?<?= e(http_build_query(['q' => $search, 'category' => $category['slug'] ?? '', 'page' => $page - 1])) ?>">Previous</a><?php endif; ?>
            <span>Page <?= e($page) ?> of <?= e($totalPages) ?></span>
            <?php if ($page < $totalPages): ?><a href="?<?= e(http_build_query(['q' => $search, 'category' => $category['slug'] ?? '', 'page' => $page + 1])) ?>">Next</a><?php endif; ?>
        </nav><?php endif; ?>
    </div>
    <aside class="sidebar">
        <section class="content-card"><h2>Categories</h2>
            <?php foreach ($categories as $item): ?><a class="sidebar-link" href="<?= e(url('blog/category/' . $item['slug'])) ?>"><?= e($item['name']) ?> <span>(<?= e($item['post_count']) ?>)</span></a><?php endforeach; ?>
        </section>
        <section class="content-card"><h2>Recent articles</h2>
            <?php foreach ($featuredPosts as $item): ?><a class="sidebar-link" href="<?= e(url('blog/' . $item['slug'])) ?>"><?= e($item['title']) ?></a><?php endforeach; ?>
        </section>
    </aside>
</div></section>
