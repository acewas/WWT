<section class="hero">
    <div class="container hero-inner">
        <div class="hero-lockup" aria-label="Pandora Deployed Inc">
            <svg class="hero-mark" viewBox="0 0 64 64" aria-hidden="true">
                <path d="M32 4 58 18 32 32 6 18 32 4Z" fill="none" stroke="currentColor" stroke-width="4"/>
                <path d="M6 18v28l14 9V27L6 18Z" fill="currentColor"/>
                <path d="M58 18v28L32 60V32l26-14Z" fill="none" stroke="currentColor" stroke-width="4"/>
                <path d="m36 34 17-9v18L36 52V34Z" fill="var(--gold)"/>
            </svg>
            <span>PANDORA<strong>DEPLOYED</strong><small>DIGITAL SERVICES</small></span>
        </div>
        <p class="eyebrow">Digital services for a world of possibility</p>
        <h1>Striving to unbox <span>unleashed glory</span><br class="desktop-break"> to all divisions of technology.</h1>
        <p class="hero-intro">Practical software, data storage, solar and electrical systems, research, and training - delivered with care and expertise.</p>
        <div class="hero-actions">
            <a class="button button-gold" href="<?= e(url('services')) ?>">Explore our services <i class="bi bi-arrow-up-right"></i></a>
            <a class="button button-outline" href="<?= e(url('contact')) ?>">Start a conversation</a>
        </div>
        <div class="hero-qualities">
            <span><i class="bi bi-check2"></i> Reliable &amp; professional</span>
            <span><i class="bi bi-check2"></i> On-time delivery</span>
            <span><i class="bi bi-check2"></i> Tailored solutions</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-intro">
            <p class="eyebrow">What we do</p>
            <h2>Ideas into impact.<br><span>Skills into solutions.</span></h2>
            <p>One partner for your digital, energy, research, and professional development needs.</p>
        </div>
        <div class="offering-grid">
            <article class="offering offering-wide">
                <span class="offering-icon"><i class="bi bi-code-slash"></i></span>
                <div>
                    <p class="audience">For businesses &amp; individuals</p>
                    <h3>Software &amp; apps</h3>
                    <div class="check-columns">
                        <ul>
                            <li>Software testing for web &amp; mobile apps</li><li>SDET and manual QA</li>
                            <li>Cloud DevOps &amp; Kubernetes</li><li>Data engineering</li>
                        </ul>
                        <ul>
                            <li>API vending</li><li>Database solutions</li><li>AI agents &amp; chatbots</li><li>AI advertising</li>
                        </ul>
                    </div>
                </div>
            </article>
            <article class="offering">
                <span class="offering-icon"><i class="bi bi-sun"></i></span>
                <p class="audience">For households &amp; companies</p>
                <h3>Sustainable &amp; renewable energy</h3>
                <ul><li>PV system design</li><li>Solar &amp; electrical systems</li><li>Battery solutions</li><li>Solar shower installations</li></ul>
            </article>
            <article class="offering">
                <span class="offering-icon"><i class="bi bi-mortarboard"></i></span>
                <p class="audience">For postgraduate students</p>
                <h3>Research &amp; professional work</h3>
                <ul><li>Research papers &amp; essays</li><li>Dissertation &amp; thesis support</li><li>Literature reviews</li><li>Content writing &amp; presentations</li><li>Editing, formatting &amp; proofreading</li></ul>
            </article>
            <article class="offering offering-wide training">
                <span class="offering-icon"><i class="bi bi-easel"></i></span>
                <div>
                    <p class="audience">For students</p><h3>Training &amp; skills development</h3>
                    <div class="skill-tags"><span>Software engineering</span><span>AI training</span><span>Accounts management</span><span>Academic writing</span></div>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section technology-section">
    <div class="container panel">
        <div class="section-intro">
            <p class="eyebrow">Built with the right tools</p><h2>Our technology stack</h2>
            <p>Modern, proven technologies for dependable and future-ready work.</p>
        </div>
        <div class="technology-grid">
            <?php foreach (['Python', 'C++', 'SQL', 'R', 'VS Code', 'PyCharm', 'WSL', 'Linux', 'AWS', 'Azure', 'Google Cloud', 'Docker', 'Kubernetes', 'Django', 'PV systems', 'Git', 'SketchUp', 'HOMER', 'LLMs', 'Word', 'PowerPoint'] as $technology): ?>
                <span><?= e($technology) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="contact-banner">
    <div class="container banner-inner">
        <div><p class="eyebrow">Have a project in mind?</p><h2>Let's make it happen.</h2><p>Call or text us for inquiries, quotations, and project consultations.</p></div>
        <a class="banner-phone" href="tel:0726785925"><i class="bi bi-telephone-fill"></i><span>CALL / TEXT<strong>0726 789 525</strong></span></a>
    </div>
</section>

<?php if ($services !== []): ?>
<section class="section">
    <div class="container">
        <div class="section-heading"><p class="eyebrow">Featured services</p><h2>Explore our capabilities</h2></div>
        <div class="card-grid">
            <?php foreach ($services as $service): ?>
                <article class="content-card">
                    <span class="card-icon"><i class="bi <?= e($service['icon'] ?: 'bi-cpu') ?>"></i></span>
                    <h3><?= e($service['title']) ?></h3><p><?= e($service['summary']) ?></p>
                    <a class="text-link" href="<?= e(url('services/' . $service['slug'])) ?>">View capability <i class="bi bi-arrow-right"></i></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($projects !== []): ?>
<section class="section section-soft">
    <div class="container">
        <div class="section-heading"><p class="eyebrow">Selected work</p><h2>Built for real-world impact.</h2><a class="text-link" href="<?= e(url('projects')) ?>">View projects <i class="bi bi-arrow-right"></i></a></div>
        <div class="card-grid">
            <?php foreach ($projects as $project): ?>
                <article class="content-card">
                    <span class="category"><?= e(ucfirst($project['project_type'])) ?></span>
                    <h3><?= e($project['title']) ?></h3><p><?= e($project['summary']) ?></p>
                    <span class="meta"><?= e($project['location']) ?><?= $project['project_year'] ? ' / ' . e($project['project_year']) : '' ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($posts !== []): ?>
<section class="section">
    <div class="container">
        <div class="section-heading"><p class="eyebrow">Knowledge hub</p><h2>Ideas, insights, and updates.</h2><a class="text-link" href="<?= e(url('blog')) ?>">Visit the blog <i class="bi bi-arrow-right"></i></a></div>
        <div class="card-grid">
            <?php foreach ($posts as $post): ?>
                <article class="content-card">
                    <?php if ($post['category_name']): ?><span class="category"><?= e($post['category_name']) ?></span><?php endif; ?>
                    <h3><a href="<?= e(url('blog/' . $post['slug'])) ?>"><?= e($post['title']) ?></a></h3>
                    <p><?= e($post['summary']) ?></p><span class="meta"><?= e(formatted_date($post['published_at'])) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($jobs !== []): ?>
<section class="section section-soft">
    <div class="container">
        <div class="section-heading"><p class="eyebrow">Careers</p><h2>Grow with Pandora Deployed Inc.</h2><a class="text-link" href="<?= e(url('careers')) ?>">View opportunities <i class="bi bi-arrow-right"></i></a></div>
        <div class="card-grid">
            <?php foreach ($jobs as $job): ?>
                <article class="content-card"><h3><?= e($job['title']) ?></h3><p><?= e($job['location']) ?> / <?= e(ucwords(str_replace('_', '-', $job['employment_type']))) ?></p><a class="text-link" href="<?= e(url('careers/' . $job['slug'])) ?>">See role <i class="bi bi-arrow-right"></i></a></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
