<section class="page-heading"><div class="container admin-heading">
    <div><p class="eyebrow"><a href="<?= e(url('admin')) ?>">Content manager</a></p><h1>Import existing public content</h1></div>
    <form method="post" action="<?= e(url('admin/logout')) ?>"><?= csrf_field() ?><button class="button button-outline" type="submit">Sign out</button></form>
</div></section>
<section class="section"><div class="container narrow">
    <div class="content-card form-panel">
        <p>Upload a JSON export generated from the old Django SQLite database. Only public content is included; accounts, messages, applications, registrations, newsletter addresses, and private uploads are excluded.</p>
        <form method="post" enctype="multipart/form-data" action="<?= e(url('admin/import')) ?>">
            <?= csrf_field() ?>
            <label>Public content export<input type="file" name="public_data" accept="application/json,.json" required></label>
            <button class="button button-gold" type="submit">Import content</button>
        </form>
    </div>
</div></section>
