<section class="page-heading"><div class="container admin-heading">
    <div><p class="eyebrow">Content manager</p><h1>Welcome, <?= e($admin['email']) ?></h1></div>
    <form method="post" action="<?= e(url('admin/logout')) ?>"><?= csrf_field() ?><button class="button button-outline" type="submit">Sign out</button></form>
</div></section>
<section class="section"><div class="container">
    <p><a class="button button-outline" href="<?= e(url('admin/import')) ?>">Import public content from the Django database</a></p>
    <div class="admin-links"><?php foreach ($resources as $table => $resource): ?><a class="content-card" href="<?= e(url('admin/manage/' . $table)) ?>">
        <span class="admin-count"><?= e($counts[$table] ?? 0) ?></span><strong><?= e($resource['label']) ?></strong>
    </a><?php endforeach; ?></div>
    <p class="form-note">Submission records and uploaded CVs are private to administrator accounts. Keep your password unique and sign out on shared devices.</p>
</div></section>
