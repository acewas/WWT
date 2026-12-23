<section class="page-heading"><div class="container"><p class="eyebrow">Mentorship</p><h1>Develop practical skills with guided mentorship.</h1></div></section>
<section class="section"><div class="container split-grid">
    <div><h2>Open cohorts</h2>
        <?php if ($cohorts === []): ?><p class="empty-state">There are no open cohorts at the moment.</p><?php endif; ?>
        <?php foreach ($cohorts as $cohort): ?><article class="content-card cohort-card">
            <span class="category"><?= e(ucwords($cohort['track'])) ?></span><h3><?= e($cohort['title']) ?></h3><p><?= e($cohort['summary']) ?></p>
            <?php if ($cohort['start_date']): ?><p class="meta">Starts <?= e(formatted_date($cohort['start_date'])) ?></p><?php endif; ?>
        </article><?php endforeach; ?>
    </div>
    <form class="content-card form-panel" method="post" enctype="multipart/form-data" action="<?= e(url('mentorship')) ?>">
        <h2>Register your interest</h2><?= csrf_field() ?><input type="hidden" name="next" value="/mentorship">
        <label class="honeypot" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
        <label>Open cohort<select name="cohort_id"><option value="">General interest</option><?php foreach ($cohorts as $cohort): ?><option value="<?= e($cohort['id']) ?>"><?= e($cohort['title']) ?></option><?php endforeach; ?></select></label>
        <label>Name<input name="name" maxlength="140" required></label>
        <label>Email<input type="email" name="email" maxlength="190" required></label>
        <label>University or organization<input name="university_or_organization" maxlength="180" required></label>
        <label>Interests<textarea name="interests" rows="3" required></textarea></label>
        <label>Experience<textarea name="experience" rows="3" required></textarea></label>
        <label>Goals<textarea name="goals" rows="4" required></textarea></label>
        <label>Resume (PDF, DOC, or DOCX, up to 5 MB)<input type="file" name="resume" accept=".pdf,.doc,.docx"></label>
        <button class="button button-gold" type="submit">Register interest</button>
    </form>
</div></section>
