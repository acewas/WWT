<?php

function admin_resources(): array
{
    return [
        'services' => [
            'label' => 'Services',
            'fields' => [
                'title' => ['Title', 'text', true], 'slug' => ['Slug', 'text', true],
                'area' => ['Area', 'select', true, ['technology' => 'Technology', 'energy' => 'Energy', 'design' => 'Design', 'advocacy' => 'Advocacy']],
                'summary' => ['Summary', 'textarea', true], 'description' => ['Description', 'textarea'],
                'technologies' => ['Technologies (one per line)', 'textarea'], 'industries' => ['Industries (one per line)', 'textarea'],
                'benefits' => ['Benefits (one per line)', 'textarea'], 'icon' => ['Bootstrap icon class', 'text'],
                'display_order' => ['Display order', 'number'], 'is_active' => ['Active', 'boolean'],
            ],
        ],
        'products' => [
            'label' => 'Products',
            'fields' => [
                'name' => ['Name', 'text', true], 'slug' => ['Slug', 'text', true],
                'description' => ['Description', 'textarea', true], 'price' => ['Price', 'text'],
                'image_path' => ['Image path (optional)', 'text'], 'is_featured' => ['Featured', 'boolean'], 'is_active' => ['Active', 'boolean'],
            ],
        ],
        'projects' => [
            'label' => 'Projects',
            'fields' => [
                'title' => ['Title', 'text', true], 'slug' => ['Slug', 'text', true],
                'project_type' => ['Project type', 'text', true], 'summary' => ['Summary', 'textarea', true],
                'description' => ['Description', 'textarea'], 'client' => ['Client', 'text'], 'location' => ['Location', 'text'],
                'project_year' => ['Year', 'number'], 'technologies' => ['Technologies (one per line)', 'textarea'],
                'outcome' => ['Outcome', 'textarea'], 'is_featured' => ['Featured', 'boolean'], 'is_published' => ['Published', 'boolean'],
            ],
        ],
        'job_openings' => [
            'label' => 'Job openings',
            'fields' => [
                'title' => ['Title', 'text', true], 'slug' => ['Slug', 'text', true], 'location' => ['Location', 'text'],
                'employment_type' => ['Employment type', 'text'], 'summary' => ['Summary', 'textarea', true],
                'responsibilities' => ['Responsibilities (one per line)', 'textarea', true],
                'requirements' => ['Requirements (one per line)', 'textarea', true], 'closing_date' => ['Closing date', 'date'],
                'is_active' => ['Open', 'boolean'],
            ],
        ],
        'outreach_events' => [
            'label' => 'Outreach events',
            'fields' => [
                'title' => ['Title', 'text', true], 'slug' => ['Slug', 'text', true], 'summary' => ['Summary', 'textarea', true],
                'description' => ['Description', 'textarea'], 'program_type' => ['Program type', 'text'],
                'location' => ['Location', 'text'], 'event_date' => ['Event date', 'date'], 'is_published' => ['Published', 'boolean'],
            ],
        ],
        'mentorship_cohorts' => [
            'label' => 'Mentorship cohorts',
            'fields' => [
                'title' => ['Title', 'text', true], 'slug' => ['Slug', 'text', true], 'track' => ['Track', 'text', true],
                'summary' => ['Summary', 'textarea', true], 'description' => ['Description', 'textarea'],
                'start_date' => ['Start date', 'date'], 'application_deadline' => ['Application deadline', 'date'],
                'is_open' => ['Open', 'boolean'],
            ],
        ],
        'pricing_plans' => [
            'label' => 'Pricing plans',
            'fields' => [
                'name' => ['Name', 'text', true], 'price' => ['Price label', 'text', true],
                'description' => ['Description', 'textarea', true], 'features' => ['Features (one per line)', 'textarea', true],
                'is_featured' => ['Featured', 'boolean'], 'display_order' => ['Display order', 'number'],
            ],
        ],
        'team_members' => [
            'label' => 'Team members',
            'fields' => [
                'name' => ['Name', 'text', true], 'role' => ['Role', 'text', true], 'bio' => ['Bio', 'textarea', true],
                'linkedin' => ['LinkedIn URL', 'text'], 'display_order' => ['Display order', 'number'], 'is_active' => ['Active', 'boolean'],
            ],
        ],
        'partners' => [
            'label' => 'Partners',
            'fields' => [
                'name' => ['Name', 'text', true], 'description' => ['Description', 'textarea'],
                'website' => ['Website URL', 'text'], 'is_active' => ['Active', 'boolean'],
            ],
        ],
        'testimonials' => [
            'label' => 'Testimonials',
            'fields' => [
                'name' => ['Name', 'text', true], 'role' => ['Role', 'text'], 'quote' => ['Quote', 'textarea', true],
                'is_active' => ['Active', 'boolean'],
            ],
        ],
        'blog_categories' => [
            'label' => 'Blog categories',
            'fields' => [
                'name' => ['Name', 'text', true], 'slug' => ['Slug', 'text', true], 'description' => ['Description', 'textarea'],
            ],
        ],
        'blog_tags' => [
            'label' => 'Blog tags',
            'fields' => ['name' => ['Name', 'text', true], 'slug' => ['Slug', 'text', true]],
        ],
        'blog_posts' => [
            'label' => 'Blog posts',
            'fields' => [
                'category_id' => ['Category ID (optional)', 'number'], 'title' => ['Title', 'text', true],
                'slug' => ['Slug', 'text', true], 'author_name' => ['Author', 'text'],
                'summary' => ['Summary', 'textarea', true], 'content' => ['Content (plain text)', 'textarea', true],
                'featured_image_path' => ['Image path (optional)', 'text'], 'is_published' => ['Published', 'boolean'],
                'published_at' => ['Publish date/time (YYYY-MM-DD HH:MM:SS)', 'text'],
            ],
        ],
        'contact_messages' => [
            'label' => 'Contact messages',
            'readonly' => true,
            'fields' => [
                'name' => ['Name', 'text'], 'email' => ['Email', 'text'], 'subject' => ['Subject', 'text'],
                'message' => ['Message', 'textarea'], 'is_read' => ['Read', 'boolean'],
            ],
        ],
        'job_applications' => [
            'label' => 'Job applications',
            'readonly' => true,
            'fields' => [
                'job_id' => ['Job ID', 'number'], 'full_name' => ['Applicant', 'text'], 'email' => ['Email', 'text'],
                'phone' => ['Phone', 'text'], 'cover_letter' => ['Cover letter', 'textarea'], 'reviewed' => ['Reviewed', 'boolean'],
            ],
        ],
        'mentorship_registrations' => [
            'label' => 'Mentorship registrations',
            'readonly' => true,
            'fields' => [
                'name' => ['Name', 'text'], 'email' => ['Email', 'text'], 'university_or_organization' => ['Organization', 'text'],
                'interests' => ['Interests', 'textarea'], 'experience' => ['Experience', 'textarea'], 'goals' => ['Goals', 'textarea'],
                'reviewed' => ['Reviewed', 'boolean'],
            ],
        ],
        'blog_comments' => [
            'label' => 'Blog comments',
            'readonly' => true,
            'fields' => [
                'name' => ['Name', 'text'], 'email' => ['Email', 'text'], 'body' => ['Comment', 'textarea'],
                'is_approved' => ['Approved', 'boolean'],
            ],
        ],
        'newsletter_subscribers' => [
            'label' => 'Newsletter subscribers',
            'readonly' => true,
            'fields' => ['email' => ['Email', 'text'], 'is_active' => ['Active', 'boolean']],
        ],
    ];
}

function admin_logged_in(PDO $pdo): ?array
{
    $id = filter_var($_SESSION['administrator_id'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false || $id === null) {
        return null;
    }
    return row($pdo, 'SELECT id, email FROM administrators WHERE id = ?', [$id]);
}

function admin_signin_required(): void
{
    flash('Sign in to access the content manager.', 'error');
    redirect('admin/login');
}

function handle_admin(PDO $pdo, string $path, string $method): never
{
    $adminCount = (int)(row($pdo, 'SELECT COUNT(*) AS total FROM administrators')['total'] ?? 0);

    if ($path === '/admin/setup') {
        if ($adminCount > 0) {
            render('Admin setup closed', 'admin-setup-closed', [], 404);
        }
        if ($method === 'POST') {
            verify_csrf();
            global $config;
            $token = (string)($_POST['setup_key'] ?? '');
            $email = text_input('email', 190);
            $password = (string)($_POST['password'] ?? '');
            $requiredToken = (string)($config['admin_setup_key'] ?? '');
            if ($requiredToken === '' || !hash_equals($requiredToken, $token)) {
                flash('The one-time setup key is invalid.', 'error');
                redirect('admin/setup');
            }
            if (!valid_email($email) || strlen($password) < 14) {
                flash('Enter a valid email and a password of at least 14 characters.', 'error');
                redirect('admin/setup');
            }
            $stmt = $pdo->prepare('INSERT INTO administrators (email, password_hash) VALUES (?, ?)');
            $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['administrator_id'] = (int)$pdo->lastInsertId();
            flash('Administrator account created. The one-time setup page is now disabled.');
            redirect('admin');
        }
        render('Create administrator', 'admin-setup');
    }

    if ($path === '/admin/login') {
        if (admin_logged_in($pdo) !== null) {
            redirect('admin');
        }
        if ($method === 'POST') {
            verify_csrf();
            $email = text_input('email', 190);
            $password = (string)($_POST['password'] ?? '');
            $admin = row($pdo, 'SELECT id, password_hash FROM administrators WHERE email = ?', [$email]);
            if ($admin !== null && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['administrator_id'] = (int)$admin['id'];
                unset($_SESSION['admin_login_failures']);
                redirect('admin');
            }
            $_SESSION['admin_login_failures'] = min(10, (int)($_SESSION['admin_login_failures'] ?? 0) + 1);
            usleep(min(1000000, (int)$_SESSION['admin_login_failures'] * 150000));
            flash('Email or password is incorrect.', 'error');
            redirect('admin/login');
        }
        render('Admin sign in', 'admin-login');
    }

    $admin = admin_logged_in($pdo);
    if ($admin === null) {
        admin_signin_required();
    }

    if ($path === '/admin/logout') {
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Method not allowed.');
        }
        verify_csrf();
        $_SESSION = [];
        session_regenerate_id(true);
        flash('You are signed out.');
        redirect('admin/login');
    }

    if (preg_match('#^/admin/download$#', $path)) {
        admin_download($pdo);
    }

    if ($path === '/admin/import') {
        admin_import_public_data($pdo, $method);
    }

    if (preg_match('#^/admin/manage/([a-z_]+)$#', $path, $matches)) {
        admin_manage_resource($pdo, $matches[1], $method);
    }

    if ($path !== '/admin' && $path !== '/admin/') {
        render('Not found', 'not-found', [], 404);
    }

    $resources = admin_resources();
    $counts = [];
    foreach ($resources as $table => $resource) {
        $counts[$table] = (int)(row($pdo, "SELECT COUNT(*) AS total FROM {$table}")['total'] ?? 0);
    }
    render('Content manager', 'admin-dashboard', compact('admin', 'resources', 'counts'));
}

function admin_manage_resource(PDO $pdo, string $table, string $method): never
{
    $resources = admin_resources();
    if (!isset($resources[$table])) {
        render('Not found', 'not-found', [], 404);
    }
    $resource = $resources[$table];
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    $existing = $id ? row($pdo, "SELECT * FROM {$table} WHERE id = ?", [$id]) : null;
    if ($id && $existing === null) {
        render('Not found', 'not-found', [], 404);
    }

    if ($method === 'POST') {
        verify_csrf();
        $action = (string)($_POST['action'] ?? '');
        if ($action === 'toggle' && !empty($resource['readonly'])) {
            $toggleId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            $field = (string)($_POST['field'] ?? '');
            $metadata = $resource['fields'][$field] ?? null;
            if (!$toggleId || !is_array($metadata) || ($metadata[1] ?? '') !== 'boolean') {
                http_response_code(400);
                exit('Invalid status update.');
            }
            $stmt = $pdo->prepare("UPDATE {$table} SET `{$field}` = 1 - `{$field}` WHERE id = ?");
            $stmt->execute([$toggleId]);
            flash('Status updated.');
            redirect('admin/manage/' . $table);
        }
        if ($action === 'delete' && empty($resource['readonly'])) {
            $deleteId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            if ($deleteId) {
                $stmt = $pdo->prepare("DELETE FROM {$table} WHERE id = ?");
                $stmt->execute([$deleteId]);
            }
            flash('Record deleted.');
            redirect('admin/manage/' . $table);
        }
        if ($action !== 'save' || !empty($resource['readonly'])) {
            http_response_code(400);
            exit('Invalid admin action.');
        }

        $values = [];
        foreach ($resource['fields'] as $field => $metadata) {
            $value = trim((string)($_POST[$field] ?? ''));
            if ($field === 'is_active' || $field === 'is_featured' || $field === 'is_published' || $field === 'is_open' || $field === 'is_read' || $field === 'reviewed' || $field === 'is_approved') {
                $value = $value === '1' ? 1 : 0;
            } elseif (($metadata[1] ?? '') === 'number' && $value === '') {
                $value = null;
            } elseif (($metadata[1] ?? '') === 'date' && $value === '') {
                $value = null;
            }
            if (!empty($metadata[2]) && ($value === '' || $value === null)) {
                flash($metadata[0] . ' is required.', 'error');
                redirect('admin/manage/' . $table . ($id ? '?id=' . $id : '?new=1'));
            }
            if ($field === 'slug' && $value !== '' && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string)$value)) {
                flash('Slugs may contain lowercase letters, numbers, and single hyphens.', 'error');
                redirect('admin/manage/' . $table . ($id ? '?id=' . $id : '?new=1'));
            }
            if (($field === 'website' || $field === 'linkedin') && $value !== '' && filter_var($value, FILTER_VALIDATE_URL) === false) {
                flash($metadata[0] . ' must be a valid URL.', 'error');
                redirect('admin/manage/' . $table . ($id ? '?id=' . $id : '?new=1'));
            }
            $values[$field] = $value;
        }

        try {
            if ($id) {
                $assignments = implode(', ', array_map(static fn(string $field): string => "`{$field}` = ?", array_keys($values)));
                $stmt = $pdo->prepare("UPDATE {$table} SET {$assignments} WHERE id = ?");
                $stmt->execute([...array_values($values), $id]);
                flash('Record updated.');
            } else {
                $columns = implode(', ', array_map(static fn(string $field): string => "`{$field}`", array_keys($values)));
                $placeholders = implode(', ', array_fill(0, count($values), '?'));
                $stmt = $pdo->prepare("INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})");
                $stmt->execute(array_values($values));
                flash('Record created.');
            }
            redirect('admin/manage/' . $table);
        } catch (PDOException $error) {
            error_log('Admin content save failed for ' . $table . ': ' . $error->getMessage());
            flash('Could not save this record. Check that slugs are unique and dates are valid.', 'error');
            redirect('admin/manage/' . $table . ($id ? '?id=' . $id : '?new=1'));
        }
    }

    $records = rows($pdo, "SELECT * FROM {$table} ORDER BY id DESC LIMIT 100");
    $isNew = (string)($_GET['new'] ?? '') === '1';
    render($resource['label'], 'admin-resource', compact('table', 'resource', 'records', 'existing', 'isNew'));
}

function admin_import_public_data(PDO $pdo, string $method): never
{
    $allowed = [
        'services' => ['id', 'title', 'slug', 'area', 'summary', 'description', 'technologies', 'industries', 'benefits', 'icon', 'display_order', 'is_active'],
        'products' => ['id', 'name', 'slug', 'description', 'price', 'image_path', 'is_featured', 'is_active'],
        'team_members' => ['id', 'name', 'role', 'bio', 'photo_path', 'linkedin', 'display_order', 'is_active'],
        'partners' => ['id', 'name', 'description', 'logo_path', 'website', 'is_active'],
        'projects' => ['id', 'title', 'slug', 'project_type', 'summary', 'description', 'image_path', 'client', 'location', 'project_year', 'technologies', 'outcome', 'is_featured', 'is_published', 'created_at'],
        'job_openings' => ['id', 'title', 'slug', 'location', 'employment_type', 'summary', 'responsibilities', 'requirements', 'closing_date', 'is_active', 'created_at'],
        'outreach_events' => ['id', 'title', 'slug', 'summary', 'description', 'program_type', 'location', 'event_date', 'image_path', 'is_published', 'created_at'],
        'mentorship_cohorts' => ['id', 'title', 'slug', 'track', 'summary', 'description', 'start_date', 'application_deadline', 'is_open', 'created_at'],
        'testimonials' => ['id', 'name', 'role', 'quote', 'is_active'],
        'pricing_plans' => ['id', 'name', 'price', 'description', 'features', 'is_featured', 'display_order'],
        'blog_categories' => ['id', 'name', 'slug', 'description'],
        'blog_tags' => ['id', 'name', 'slug'],
        'blog_posts' => ['id', 'category_id', 'title', 'slug', 'author_name', 'summary', 'content', 'featured_image_path', 'is_published', 'published_at', 'created_at', 'updated_at'],
        'blog_post_tags' => ['post_id', 'tag_id'],
    ];

    if ($method === 'POST') {
        verify_csrf();
        $upload = $_FILES['public_data'] ?? null;
        if (!is_array($upload) || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || (int)($upload['size'] ?? 0) > 20 * 1024 * 1024) {
            flash('Choose a valid public content export smaller than 20 MB.', 'error');
            redirect('admin/import');
        }
        $contents = file_get_contents((string)$upload['tmp_name']);
        try {
            $bundle = json_decode((string)$contents, true, 64, JSON_THROW_ON_ERROR);
        } catch (JsonException $error) {
            flash('The selected file is not valid JSON.', 'error');
            redirect('admin/import');
        }
        if (!is_array($bundle) || ($bundle['schema_version'] ?? null) !== 1 || !is_array($bundle['tables'] ?? null)) {
            flash('The file is not a supported Pandora public-content export.', 'error');
            redirect('admin/import');
        }

        $pdo->beginTransaction();
        $imported = 0;
        try {
            foreach ($allowed as $table => $columns) {
                $records = $bundle['tables'][$table] ?? [];
                if (!is_array($records) || count($records) > 5000) {
                    throw new RuntimeException('The content export contains an invalid table.');
                }
                foreach ($records as $record) {
                    if (!is_array($record) || array_diff(array_keys($record), $columns) !== []) {
                        throw new RuntimeException('The content export contains unsupported fields.');
                    }
                    $record = array_intersect_key($record, array_flip($columns));
                    if ($record === []) {
                        continue;
                    }
                    foreach ($record as $value) {
                        if (is_array($value) || is_object($value)) {
                            throw new RuntimeException('The content export contains an invalid field value.');
                        }
                    }
                    $names = array_keys($record);
                    $quoted = implode(', ', array_map(static fn(string $column): string => "`{$column}`", $names));
                    $marks = implode(', ', array_fill(0, count($names), '?'));
                    $updates = array_values(array_filter($names, static fn(string $column): bool => $column !== 'id' && $column !== 'post_id' && $column !== 'tag_id'));
                    if ($table === 'blog_post_tags') {
                        $sql = "INSERT IGNORE INTO `{$table}` ({$quoted}) VALUES ({$marks})";
                    } elseif ($updates !== []) {
                        $updateSql = implode(', ', array_map(static fn(string $column): string => "`{$column}` = VALUES(`{$column}`)", $updates));
                        $sql = "INSERT INTO `{$table}` ({$quoted}) VALUES ({$marks}) ON DUPLICATE KEY UPDATE {$updateSql}";
                    } else {
                        $sql = "INSERT IGNORE INTO `{$table}` ({$quoted}) VALUES ({$marks})";
                    }
                    $statement = $pdo->prepare($sql);
                    $statement->execute(array_values($record));
                    $imported += $statement->rowCount() > 0 ? 1 : 0;
                }
            }
            $pdo->commit();
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Public content import failed: ' . $error->getMessage());
            flash('The content export could not be imported. Check that the database schema is current.', 'error');
            redirect('admin/import');
        }
        flash($imported . ' public content records imported or updated.');
        redirect('admin');
    }
    render('Import existing public content', 'admin-import');
}

function admin_download(PDO $pdo): never
{
    $table = (string)($_GET['table'] ?? '');
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    $fieldMap = [
        'job_applications' => 'cv_path',
        'mentorship_registrations' => 'resume_path',
    ];
    if (!isset($fieldMap[$table]) || !$id) {
        http_response_code(404);
        exit('File not found.');
    }
    $field = $fieldMap[$table];
    $record = row($pdo, "SELECT `{$field}` AS stored_path FROM {$table} WHERE id = ?", [$id]);
    $storedPath = (string)($record['stored_path'] ?? '');
    if (!str_starts_with($storedPath, 'storage/private/')) {
        http_response_code(404);
        exit('File not found.');
    }
    $root = realpath(dirname(__DIR__));
    $file = realpath(dirname(__DIR__) . '/' . $storedPath);
    if ($root === false || $file === false || !str_starts_with($file, $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'private' . DIRECTORY_SEPARATOR) || !is_file($file)) {
        http_response_code(404);
        exit('File not found.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file) ?: 'application/octet-stream';
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($file));
    header('Content-Disposition: attachment; filename="' . basename($file) . '"');
    header('X-Content-Type-Options: nosniff');
    readfile($file);
    exit;
}
