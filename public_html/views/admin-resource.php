<section class="page-heading"><div class="container admin-heading">
    <div><p class="eyebrow"><a href="<?= e(url('admin')) ?>">Content manager</a></p><h1><?= e($resource['label']) ?></h1></div>
    <form method="post" action="<?= e(url('admin/logout')) ?>"><?= csrf_field() ?><button class="button button-outline" type="submit">Sign out</button></form>
</div></section>
<section class="section"><div class="container">
    <?php if (empty($resource['readonly'])): ?>
    <details class="content-card admin-editor" <?= $existing !== null || $isNew ? 'open' : '' ?>>
        <summary><?= $existing !== null ? 'Edit record' : ($isNew ? 'Create record' : 'Add a record') ?></summary>
        <form method="post" action="<?= e(url('admin/manage/' . $table . ($existing ? '?id=' . $existing['id'] : ''))) ?>">
            <?= csrf_field() ?><input type="hidden" name="action" value="save">
            <?php foreach ($resource['fields'] as $field => $meta): $value = $existing[$field] ?? ''; $type = $meta[1] ?? 'text'; ?>
                <label><?= e($meta[0]) ?><?= !empty($meta[2]) ? ' *' : '' ?>
                    <?php if ($type === 'textarea'): ?>
                        <textarea name="<?= e($field) ?>" rows="5" <?= !empty($meta[2]) ? 'required' : '' ?>><?= e($value) ?></textarea>
                    <?php elseif ($type === 'boolean'): ?>
                        <select name="<?= e($field) ?>"><option value="1" <?= (string)$value === '1' ? 'selected' : '' ?>>Yes</option><option value="0" <?= (string)$value !== '1' ? 'selected' : '' ?>>No</option></select>
                    <?php elseif ($type === 'select'): ?>
                        <select name="<?= e($field) ?>" <?= !empty($meta[2]) ? 'required' : '' ?>><?php foreach (($meta[3] ?? []) as $option => $label): ?><option value="<?= e($option) ?>" <?= (string)$value === (string)$option ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select>
                    <?php else: ?>
                        <input type="<?= e($type === 'number' ? 'number' : ($type === 'date' ? 'date' : 'text')) ?>" name="<?= e($field) ?>" value="<?= e($value) ?>" <?= !empty($meta[2]) ? 'required' : '' ?>>
                    <?php endif; ?>
                </label>
            <?php endforeach; ?>
            <button class="button button-gold" type="submit">Save</button>
        </form>
    </details>
    <?php endif; ?>
    <p class="form-note">Showing the latest 100 records. User submissions are private and accessible only while signed in.</p>
    <div class="admin-table-wrap"><table class="admin-table">
        <thead><tr><th>ID</th><?php foreach ($resource['fields'] as $field => $meta): ?><th><?= e($meta[0]) ?></th><?php endforeach; ?><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($records as $record): ?><tr>
            <td><?= e($record['id']) ?></td>
            <?php foreach ($resource['fields'] as $field => $meta): ?>
                <td><?= e(mb_strimwidth((string)($record[$field] ?? ''), 0, 100, '...')) ?></td>
            <?php endforeach; ?>
            <td class="action-cell">
                <?php if (empty($resource['readonly'])): ?><a href="<?= e(url('admin/manage/' . $table . '?id=' . $record['id'])) ?>">Edit</a><?php endif; ?>
                <?php if (!empty($resource['readonly'])): ?>
                    <?php foreach ($resource['fields'] as $field => $meta): if (($meta[1] ?? '') === 'boolean'): ?>
                        <form method="post" action="<?= e(url('admin/manage/' . $table)) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= e($record['id']) ?>"><input type="hidden" name="field" value="<?= e($field) ?>"><button class="link-button" type="submit"><?= !empty($record[$field]) ? 'Mark not ' : 'Mark ' ?><?= e(strtolower($meta[0])) ?></button></form>
                    <?php endif; endforeach; ?>
                <?php endif; ?>
                <?php if ($table === 'job_applications' && !empty($record['cv_path'])): ?><a href="<?= e(url('admin/download?table=job_applications&id=' . $record['id'])) ?>">Download CV</a><?php endif; ?>
                <?php if ($table === 'mentorship_registrations' && !empty($record['resume_path'])): ?><a href="<?= e(url('admin/download?table=mentorship_registrations&id=' . $record['id'])) ?>">Download resume</a><?php endif; ?>
                <?php if (empty($resource['readonly'])): ?><form method="post" action="<?= e(url('admin/manage/' . $table)) ?>" onsubmit="return confirm('Delete this record?');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($record['id']) ?>"><button class="link-button" type="submit">Delete</button></form><?php endif; ?>
            </td>
        </tr><?php endforeach; ?>
        <?php if ($records === []): ?><tr><td colspan="<?= e(count($resource['fields']) + 2) ?>">No records yet.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div></section>
