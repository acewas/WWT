<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

try {
    $pdo = db();
} catch (PDOException $error) {
    error_log('Pandora database connection failed: ' . $error->getMessage());
    http_response_code(503);
    exit('The site database is temporarily unavailable. Please try again later.');
} catch (RuntimeException $error) {
    error_log('Pandora site configuration error: ' . $error->getMessage());
    http_response_code(503);
    exit('The site is not configured. Please contact the site administrator.');
}

$path = current_path();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if (str_starts_with($path, '/admin')) {
    require __DIR__ . '/includes/admin.php';
    handle_admin($pdo, $path, $method);
    exit;
}

if ($method === 'POST') {
    handle_public_post($pdo, $path);
}

if ($path === '/health') {
    header('Content-Type: text/plain; charset=utf-8');
    echo 'ok';
    exit;
}

if ($path === '/robots.txt') {
    $base = rtrim((string)($config['site_url'] ?? ''), '/');
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: {$base}/sitemap.xml\n";
    exit;
}

if ($path === '/') {
    $services = rows($pdo, 'SELECT * FROM services WHERE is_active = 1 ORDER BY display_order, title LIMIT 3');
    $projects = rows($pdo, 'SELECT * FROM projects WHERE is_published = 1 AND is_featured = 1 ORDER BY project_year DESC, title LIMIT 3');
    $posts = rows($pdo, 'SELECT p.*, c.name AS category_name FROM blog_posts p LEFT JOIN blog_categories c ON c.id = p.category_id WHERE p.is_published = 1 AND p.published_at <= NOW() ORDER BY p.published_at DESC LIMIT 3');
    $jobs = rows($pdo, 'SELECT * FROM job_openings WHERE is_active = 1 AND (closing_date IS NULL OR closing_date >= CURDATE()) ORDER BY created_at DESC LIMIT 3');
    render('Home', 'home', compact('services', 'projects', 'posts', 'jobs'));
}

if ($path === '/about') {
    $team = rows($pdo, 'SELECT * FROM team_members WHERE is_active = 1 ORDER BY display_order, name');
    $partners = rows($pdo, 'SELECT * FROM partners WHERE is_active = 1 ORDER BY name');
    render('About', 'about', compact('team', 'partners'));
}

if ($path === '/services') {
    $services = rows($pdo, 'SELECT * FROM services WHERE is_active = 1 ORDER BY display_order, title');
    $plans = rows($pdo, 'SELECT * FROM pricing_plans ORDER BY display_order, name');
    render('Services', 'services', compact('services', 'plans'));
}

if (preg_match('#^/services/([a-z0-9-]+)$#', $path, $matches)) {
    $service = row($pdo, 'SELECT * FROM services WHERE slug = ? AND is_active = 1', [$matches[1]]);
    if ($service === null) {
        render('Not found', 'not-found', [], 404);
    }
    render($service['title'], 'service-detail', compact('service'));
}

if ($path === '/products') {
    $products = rows($pdo, 'SELECT * FROM products WHERE is_active = 1 ORDER BY name');
    render('Products', 'products', compact('products'));
}

if ($path === '/projects') {
    $projects = rows($pdo, 'SELECT * FROM projects WHERE is_published = 1 ORDER BY project_year DESC, title');
    render('Projects', 'projects', compact('projects'));
}

if ($path === '/careers') {
    $jobs = rows($pdo, 'SELECT * FROM job_openings WHERE is_active = 1 AND (closing_date IS NULL OR closing_date >= CURDATE()) ORDER BY created_at DESC');
    render('Careers', 'careers', compact('jobs'));
}

if (preg_match('#^/careers/([a-z0-9-]+)$#', $path, $matches)) {
    $job = row($pdo, 'SELECT * FROM job_openings WHERE slug = ? AND is_active = 1 AND (closing_date IS NULL OR closing_date >= CURDATE())', [$matches[1]]);
    if ($job === null) {
        render('Not found', 'not-found', [], 404);
    }
    render($job['title'], 'career-detail', compact('job'));
}

if ($path === '/outreach') {
    $events = rows($pdo, 'SELECT * FROM outreach_events WHERE is_published = 1 ORDER BY event_date DESC, created_at DESC');
    render('Outreach', 'outreach', compact('events'));
}

if ($path === '/mentorship') {
    $cohorts = rows($pdo, 'SELECT * FROM mentorship_cohorts WHERE is_open = 1 ORDER BY created_at DESC');
    render('Mentorship', 'mentorship', compact('cohorts'));
}

if ($path === '/faqs') {
    render('FAQs', 'faqs');
}

if ($path === '/contact') {
    render('Contact', 'contact');
}

if ($path === '/newsletter/subscribe') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

if ($path === '/blog') {
    $search = trim((string)($_GET['q'] ?? ''));
    $categorySlug = trim((string)($_GET['category'] ?? ''));
    $page = max(1, min(10000, (int)($_GET['page'] ?? 1)));
    $perPage = 6;
    $where = ['p.is_published = 1', 'p.published_at <= NOW()'];
    $params = [];
    if ($search !== '') {
        $where[] = '(p.title LIKE ? OR p.summary LIKE ? OR p.content LIKE ? OR c.name LIKE ? OR t.name LIKE ?)';
        $term = '%' . $search . '%';
        array_push($params, $term, $term, $term, $term, $term);
    }
    $category = null;
    if ($categorySlug !== '') {
        $category = row($pdo, 'SELECT * FROM blog_categories WHERE slug = ?', [$categorySlug]);
        if ($category === null) {
            render('Not found', 'not-found', [], 404);
        }
        $where[] = 'c.id = ?';
        $params[] = $category['id'];
    }
    $whereSql = implode(' AND ', $where);
    $count = row($pdo, "SELECT COUNT(DISTINCT p.id) AS total FROM blog_posts p LEFT JOIN blog_categories c ON c.id = p.category_id LEFT JOIN blog_post_tags pt ON pt.post_id = p.id LEFT JOIN blog_tags t ON t.id = pt.tag_id WHERE {$whereSql}", $params);
    $totalPages = max(1, (int)ceil(((int)($count['total'] ?? 0)) / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;
    $posts = rows($pdo, "SELECT DISTINCT p.*, c.name AS category_name, c.slug AS category_slug FROM blog_posts p LEFT JOIN blog_categories c ON c.id = p.category_id LEFT JOIN blog_post_tags pt ON pt.post_id = p.id LEFT JOIN blog_tags t ON t.id = pt.tag_id WHERE {$whereSql} ORDER BY p.published_at DESC LIMIT {$perPage} OFFSET {$offset}", $params);
    $categories = rows($pdo, 'SELECT c.*, COUNT(p.id) AS post_count FROM blog_categories c LEFT JOIN blog_posts p ON p.category_id = c.id AND p.is_published = 1 AND p.published_at <= NOW() GROUP BY c.id ORDER BY c.name');
    $featuredPosts = rows($pdo, 'SELECT title, slug FROM blog_posts WHERE is_published = 1 AND published_at <= NOW() ORDER BY published_at DESC LIMIT 3');
    render($category ? $category['name'] . ' articles' : 'Blog', 'blog-list', compact('posts', 'categories', 'featuredPosts', 'search', 'category', 'page', 'totalPages'));
}

if (preg_match('#^/blog/category/([a-z0-9-]+)$#', $path, $matches)) {
    redirect('blog?category=' . rawurlencode($matches[1]));
}

if (preg_match('#^/blog/([a-z0-9-]+)$#', $path, $matches)) {
    $post = row($pdo, 'SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM blog_posts p LEFT JOIN blog_categories c ON c.id = p.category_id WHERE p.slug = ? AND p.is_published = 1 AND p.published_at <= NOW()', [$matches[1]]);
    if ($post === null) {
        render('Not found', 'not-found', [], 404);
    }
    $comments = rows($pdo, 'SELECT name, body, created_at FROM blog_comments WHERE post_id = ? AND is_approved = 1 ORDER BY created_at', [$post['id']]);
    $related = rows($pdo, 'SELECT slug, title FROM blog_posts WHERE is_published = 1 AND published_at <= NOW() AND category_id = ? AND id <> ? ORDER BY published_at DESC LIMIT 3', [$post['category_id'], $post['id']]);
    $tags = rows($pdo, 'SELECT t.name FROM blog_tags t INNER JOIN blog_post_tags pt ON pt.tag_id = t.id WHERE pt.post_id = ? ORDER BY t.name', [$post['id']]);
    render($post['title'], 'blog-detail', compact('post', 'comments', 'related', 'tags'));
}

if ($path === '/rss.xml') {
    $posts = rows($pdo, 'SELECT title, slug, summary, published_at FROM blog_posts WHERE is_published = 1 AND published_at <= NOW() ORDER BY published_at DESC LIMIT 20');
    header('Content-Type: application/rss+xml; charset=utf-8');
    require __DIR__ . '/views/rss.php';
    exit;
}

if ($path === '/sitemap.xml') {
    $urls = [
        '/',
        '/about',
        '/services',
        '/products',
        '/projects',
        '/careers',
        '/outreach',
        '/mentorship',
        '/faqs',
        '/blog',
        '/contact',
    ];
    foreach (rows($pdo, 'SELECT slug FROM services WHERE is_active = 1') as $item) {
        $urls[] = '/services/' . $item['slug'];
    }
    foreach (rows($pdo, 'SELECT slug FROM job_openings WHERE is_active = 1') as $item) {
        $urls[] = '/careers/' . $item['slug'];
    }
    foreach (rows($pdo, 'SELECT slug FROM blog_posts WHERE is_published = 1 AND published_at <= NOW()') as $item) {
        $urls[] = '/blog/' . $item['slug'];
    }
    $base = rtrim((string)($config['site_url'] ?? ''), '/');
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (array_unique($urls) as $item) {
        echo '<url><loc>' . e($base . url($item)) . '</loc></url>';
    }
    echo '</urlset>';
    exit;
}

render('Not found', 'not-found', [], 404);

function handle_public_post(PDO $pdo, string $path): never
{
    verify_csrf();
    if (!empty($_POST['website'] ?? '')) {
        flash('Thank you. Your submission has been received.');
        redirect(safe_return_path());
    }

    try {
        if ($path === '/contact') {
            $name = text_input('name', 120);
            $email = text_input('email', 190);
            $subject = text_input('subject', 180);
            $message = text_input('message', 10000);
            if ($name === '' || !valid_email($email) || $subject === '' || $message === '') {
                throw new RuntimeException('Complete every field with a valid email address.');
            }
            $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, $subject, $message]);
            flash('Your message has been received. We will reply as soon as possible.');
            redirect('contact');
        }

        if ($path === '/newsletter/subscribe') {
            $email = text_input('email', 190);
            if (!valid_email($email)) {
                throw new RuntimeException('Enter a valid email address.');
            }
            $stmt = $pdo->prepare('INSERT INTO newsletter_subscribers (email) VALUES (?) ON DUPLICATE KEY UPDATE is_active = 1');
            $stmt->execute([$email]);
            flash('You are subscribed to Pandora Deployed Inc updates.');
            redirect(safe_return_path());
        }

        if (preg_match('#^/blog/([a-z0-9-]+)$#', $path, $matches)) {
            $post = row($pdo, 'SELECT id FROM blog_posts WHERE slug = ? AND is_published = 1 AND published_at <= NOW()', [$matches[1]]);
            if ($post === null) {
                render('Not found', 'not-found', [], 404);
            }
            $name = text_input('name', 120);
            $email = text_input('email', 190);
            $body = text_input('body', 4000);
            if ($name === '' || !valid_email($email) || $body === '') {
                throw new RuntimeException('Complete the comment form with a valid email address.');
            }
            $stmt = $pdo->prepare('INSERT INTO blog_comments (post_id, name, email, body) VALUES (?, ?, ?, ?)');
            $stmt->execute([$post['id'], $name, $email, $body]);
            flash('Thanks. Your comment is awaiting moderation.');
            redirect('blog/' . $matches[1]);
        }

        if ($path === '/mentorship') {
            $name = text_input('name', 140);
            $email = text_input('email', 190);
            $organization = text_input('university_or_organization', 180);
            $interests = text_input('interests');
            $experience = text_input('experience');
            $goals = text_input('goals');
            $cohortId = filter_var($_POST['cohort_id'] ?? '', FILTER_VALIDATE_INT);
            if ($name === '' || !valid_email($email) || $organization === '' || $interests === '' || $experience === '' || $goals === '') {
                throw new RuntimeException('Complete every required field with a valid email address.');
            }
            if ($cohortId !== false && $cohortId !== null) {
                $cohort = row($pdo, 'SELECT id FROM mentorship_cohorts WHERE id = ? AND is_open = 1', [$cohortId]);
                if ($cohort === null) {
                    throw new RuntimeException('Select an open mentorship cohort.');
                }
            } else {
                $cohortId = null;
            }
            $resume = upload_private_file('resume');
            $stmt = $pdo->prepare('INSERT INTO mentorship_registrations (cohort_id, name, email, university_or_organization, interests, experience, goals, resume_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$cohortId, $name, $email, $organization, $interests, $experience, $goals, $resume]);
            flash('Your mentorship registration has been received.');
            redirect('mentorship');
        }

        if (preg_match('#^/careers/([a-z0-9-]+)$#', $path, $matches)) {
            $job = row($pdo, 'SELECT id FROM job_openings WHERE slug = ? AND is_active = 1 AND (closing_date IS NULL OR closing_date >= CURDATE())', [$matches[1]]);
            if ($job === null) {
                render('Not found', 'not-found', [], 404);
            }
            $name = text_input('full_name', 140);
            $email = text_input('email', 190);
            $phone = text_input('phone', 60);
            $coverLetter = text_input('cover_letter', 10000);
            if ($name === '' || !valid_email($email) || $coverLetter === '') {
                throw new RuntimeException('Enter your name, a valid email address, and a cover letter.');
            }
            $cv = upload_private_file('cv');
            if ($cv === null) {
                throw new RuntimeException('Attach a CV in PDF, DOC, or DOCX format.');
            }
            $portfolio = text_input('portfolio', 255);
            $linkedin = text_input('linkedin', 255);
            $github = text_input('github', 255);
            foreach ([$portfolio, $linkedin, $github] as $link) {
                if ($link !== '' && filter_var($link, FILTER_VALIDATE_URL) === false) {
                    throw new RuntimeException('Portfolio, LinkedIn, and GitHub fields must be valid URLs.');
                }
            }
            $stmt = $pdo->prepare('INSERT INTO job_applications (job_id, full_name, email, phone, cover_letter, cv_path, portfolio, linkedin, github) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$job['id'], $name, $email, $phone, $coverLetter, $cv, $portfolio, $linkedin, $github]);
            flash('Your application has been received.');
            redirect('careers/' . $matches[1]);
        }
    } catch (RuntimeException $error) {
        flash($error->getMessage(), 'error');
        redirect(safe_return_path());
    } catch (PDOException $error) {
        error_log('Pandora form submission failed: ' . $error->getMessage());
        flash('We could not save your submission. Please try again later.', 'error');
        redirect(safe_return_path());
    }

    http_response_code(405);
    header('Allow: GET');
    exit('Method not allowed.');
}
