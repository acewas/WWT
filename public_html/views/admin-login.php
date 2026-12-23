<section class="section admin-section"><div class="container narrow">
    <div class="content-card form-panel">
        <p class="eyebrow">Admin</p><h1>Sign in</h1>
        <form method="post" action="<?= e(url('admin/login')) ?>">
            <?= csrf_field() ?>
            <label>Email<input type="email" name="email" autocomplete="username" required></label>
            <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
            <button class="button button-gold" type="submit">Sign in</button>
        </form>
    </div>
</div></section>
