<section class="page-heading"><div class="container"><p class="eyebrow">Contact</p><h1>Tell us what you want to build.</h1><p class="lead">Reach out for inquiries, quotations, and project consultations.</p></div></section>
<section class="section"><div class="container split-grid">
    <aside class="content-card contact-details"><p class="eyebrow">Let's talk</p><h2>Start a conversation</h2>
        <p>Describe what you need and our team will get back to you.</p>
        <p><strong>Phone:</strong> <a href="tel:0726785925">0726 789 525</a></p>
    </aside>
    <form class="content-card form-panel" method="post" action="<?= e(url('contact')) ?>">
        <h2>Send us a message</h2><?= csrf_field() ?><input type="hidden" name="next" value="/contact">
        <label class="honeypot" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
        <label>Name<input name="name" maxlength="120" autocomplete="name" required></label>
        <label>Email<input type="email" name="email" maxlength="190" autocomplete="email" required></label>
        <label>Subject<input name="subject" maxlength="180" required></label>
        <label>Message<textarea name="message" rows="6" required></textarea></label>
        <button class="button button-gold" type="submit">Send message</button>
    </form>
</div></section>
