<article>
    <header class="page-heading"><div class="container">
        <?php if ($post['category_name']): ?><a class="category" href="<?= e(url('blog/category/' . $post['category_slug'])) ?>"><?= e($post['category_name']) ?></a><?php endif; ?>
        <h1><?= e($post['title']) ?></h1><p class="lead"><?= e($post['summary']) ?></p>
        <p class="meta"><?= e($post['author_name']) ?> / <?= e(formatted_date($post['published_at'])) ?></p>
    </div></header>
    <section class="section"><div class="container blog-layout">
        <div>
            <?php $featuredImage = asset_url($post['featured_image_path']); ?>
            <?php if ($featuredImage !== ''): ?><img class="article-image" src="<?= e($featuredImage) ?>" alt="<?= e($post['title']) ?>"><?php endif; ?>
            <div class="article-content"><?= nl2br(e($post['content'])) ?></div>
            <?php if ($tags !== []): ?><div class="tag-list"><?php foreach ($tags as $tag): ?><span class="category"><?= e($tag['name']) ?></span><?php endforeach; ?></div><?php endif; ?>
            <section class="comments">
                <h2>Comments</h2>
                <?php if ($comments === []): ?><p>No approved comments yet.</p><?php endif; ?>
                <?php foreach ($comments as $comment): ?><article class="comment"><strong><?= e($comment['name']) ?></strong><p><?= e($comment['body']) ?></p><span class="meta"><?= e(formatted_date($comment['created_at'])) ?></span></article><?php endforeach; ?>
                <form class="content-card form-panel" method="post" action="<?= e(url('blog/' . $post['slug'])) ?>">
                    <h3>Leave a comment</h3><?= csrf_field() ?><input type="hidden" name="next" value="<?= e(current_path()) ?>">
                    <label class="honeypot" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                    <label>Name<input name="name" maxlength="120" required></label>
                    <label>Email<input type="email" name="email" maxlength="190" required></label>
                    <label>Comment<textarea name="body" rows="4" maxlength="4000" required></textarea></label>
                    <button class="button button-gold" type="submit">Post comment</button>
                    <p class="form-note">Comments are reviewed before appearing publicly.</p>
                </form>
            </section>
        </div>
        <aside class="sidebar content-card"><h2>Related articles</h2>
            <?php if ($related === []): ?><p>No related articles yet.</p><?php endif; ?>
            <?php foreach ($related as $item): ?><a class="sidebar-link" href="<?= e(url('blog/' . $item['slug'])) ?>"><?= e($item['title']) ?></a><?php endforeach; ?>
        </aside>
    </div></section>
</article>
