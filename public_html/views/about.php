<section class="page-heading"><div class="container">
    <p class="eyebrow">About Pandora Deployed Inc</p>
    <h1>Practical expertise for a more capable, connected future.</h1>
    <p class="lead">Pandora Deployed Inc brings software, sustainable energy, research, and professional development together to help people and organizations move forward.</p>
</div></section>
<section class="section"><div class="container split-grid">
    <article class="content-card"><p class="eyebrow">Our mission</p><h2>Empower people and organizations.</h2><p>To empower businesses and communities with practical digital services, cloud infrastructure, and intelligent software that drive growth, efficiency, and digital independence.</p></article>
    <article class="content-card"><p class="eyebrow">Our vision</p><h2>Shape a more capable future.</h2><p>To become a trusted leader in digital services, sustainable energy, and professional development for communities and organizations.</p></article>
</div></section>
<section class="section section-soft"><div class="container">
    <div class="section-heading"><p class="eyebrow">Core values</p><h2>How we work</h2></div>
    <div class="card-grid">
        <article class="content-card"><h3>Engineering excellence</h3><p>Dependable solutions, delivered with care and attention to detail.</p></article>
        <article class="content-card"><h3>Client focus</h3><p>Solutions shaped around each client's goals and circumstances.</p></article>
        <article class="content-card"><h3>Practical innovation</h3><p>Use the right tools to solve real problems and build lasting capability.</p></article>
    </div>
</div></section>
<?php if ($team !== []): ?><section class="section"><div class="container">
    <div class="section-heading"><p class="eyebrow">Our team</p><h2>People behind the work</h2></div>
    <div class="card-grid"><?php foreach ($team as $member): ?><article class="content-card">
        <h3><?= e($member['name']) ?></h3><p class="meta"><?= e($member['role']) ?></p><p><?= e($member['bio']) ?></p>
        <?php if ($member['linkedin']): ?><a class="text-link" href="<?= e($member['linkedin']) ?>" rel="noopener noreferrer">LinkedIn</a><?php endif; ?>
    </article><?php endforeach; ?></div>
</div></section><?php endif; ?>
<?php if ($partners !== []): ?><section class="section section-soft"><div class="container">
    <div class="section-heading"><p class="eyebrow">Partners</p><h2>Working together</h2></div>
    <div class="card-grid"><?php foreach ($partners as $partner): ?><article class="content-card">
        <h3><?= e($partner['name']) ?></h3><p><?= e($partner['description']) ?></p>
        <?php if ($partner['website']): ?><a class="text-link" href="<?= e($partner['website']) ?>" rel="noopener noreferrer">Visit partner</a><?php endif; ?>
    </article><?php endforeach; ?></div>
</div></section><?php endif; ?>
