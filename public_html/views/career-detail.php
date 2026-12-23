<section class="page-heading"><div class="container"><p class="eyebrow">Career opportunity</p><h1><?= e($job['title']) ?></h1><p class="lead"><?= e($job['location']) ?> / <?= e(ucwords(str_replace('_', ' ', $job['employment_type']))) ?></p></div></section>
<section class="section"><div class="container split-grid">
    <article class="content-card"><h2>About the role</h2><p><?= e($job['summary']) ?></p>
        <h3>Responsibilities</h3><ul class="check-list"><?php foreach (lines($job['responsibilities']) as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
        <h3>Requirements</h3><ul class="check-list"><?php foreach (lines($job['requirements']) as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
    </article>
    <form class="content-card form-panel" method="post" enctype="multipart/form-data" action="<?= e(url('careers/' . $job['slug'])) ?>">
        <h2>Apply for this role</h2><?= csrf_field() ?><input type="hidden" name="next" value="<?= e(current_path()) ?>">
        <label class="honeypot" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
        <label>Full name<input name="full_name" maxlength="140" required></label>
        <label>Email<input type="email" name="email" maxlength="190" required></label>
        <label>Phone<input name="phone" maxlength="60"></label>
        <label>Cover letter<textarea name="cover_letter" rows="5" required></textarea></label>
        <label>CV (PDF, DOC, or DOCX, up to 5 MB)<input type="file" name="cv" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"></label>
        <label>Portfolio URL<input type="url" name="portfolio"></label>
        <label>LinkedIn URL<input type="url" name="linkedin"></label>
        <label>GitHub URL<input type="url" name="github"></label>
        <button class="button button-gold" type="submit">Submit application</button>
    </form>
</div></section>
