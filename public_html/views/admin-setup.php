<section class="section admin-section"><div class="container narrow">
    <div class="content-card form-panel">
        <p class="eyebrow">One-time setup</p><h1>Create the first administrator</h1>
        <p>This setup page disables itself after the first administrator is created.</p>
        <form method="post" action="<?= e(url('admin/setup')) ?>">
            <?= csrf_field() ?>
            <label>One-time setup key<input type="password" name="setup_key" autocomplete="off" required></label>
            <label>Administrator email<input type="email" name="email" autocomplete="email" required></label>
            <label>Password (at least 14 characters)<input type="password" name="password" minlength="14" autocomplete="new-password" required></label>
            <button class="button button-gold" type="submit">Create administrator</button>
        </form>
    </div>
</div></section>
