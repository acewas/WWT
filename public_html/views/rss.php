<?php
$base = rtrim((string)($config['site_url'] ?? ''), '/');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<rss version="2.0"><channel>
    <title>Pandora Deployed Inc</title>
    <link><?= e($base) ?></link>
    <description>News and insights from Pandora Deployed Inc.</description>
    <?php foreach ($posts as $post): ?>
    <item>
        <title><?= e($post['title']) ?></title>
        <link><?= e($base . url('blog/' . $post['slug'])) ?></link>
        <guid><?= e($base . url('blog/' . $post['slug'])) ?></guid>
        <description><?= e($post['summary']) ?></description>
        <pubDate><?= e(gmdate(DATE_RSS, strtotime($post['published_at']))) ?></pubDate>
    </item>
    <?php endforeach; ?>
</channel></rss>
