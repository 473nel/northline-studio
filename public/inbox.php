<?php
declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';
require_login();

$title  = 'Inbox';
$active = 'inbox';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_verify();

        $id     = (int) ($_POST['id'] ?? 0);
        $action = (string) ($_POST['action'] ?? '');

        if ($id > 0 && $action === 'read') {
            db()->prepare('UPDATE messages SET is_read = 1 WHERE id = :id')->execute([':id' => $id]);
            flash('success', 'Marked as read.');
        } elseif ($id > 0 && $action === 'unread') {
            db()->prepare('UPDATE messages SET is_read = 0 WHERE id = :id')->execute([':id' => $id]);
            flash('success', 'Marked as unread.');
        } elseif ($id > 0 && $action === 'delete') {
            db()->prepare('DELETE FROM messages WHERE id = :id')->execute([':id' => $id]);
            flash('success', 'Message deleted.');
        }

        redirect('inbox.php');
    }

    $rows = messages();
} catch (Throwable $e) {
    render_error($e);
}

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="eyebrow mb-1">Studio inbox</p>
                <h1 class="h2 mb-0">Messages</h1>
            </div>
            <p class="text-secondary mb-0">
                <?= count($rows) ?> message(s), <?= unread_count() ?> unread &middot;
                <a href="contact.php">open the contact form</a>
            </p>
        </div>

        <?php if ($rows === []): ?>
            <div class="empty-state">
                <p class="mb-2">No messages yet.</p>
                <a class="btn btn-sm btn-outline-dark" href="contact.php">Send the first one</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle inbox-table">
                    <thead>
                    <tr>
                        <th scope="col">From</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Message</th>
                        <th scope="col">Received</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr class="<?= (int) $row['is_read'] === 0 ? 'table-warning' : '' ?>">
                            <td>
                                <span class="d-block fw-semibold"><?= e($row['name']) ?></span>
                                <a class="small" href="mailto:<?= e($row['email']) ?>"><?= e($row['email']) ?></a>
                            </td>
                            <td><?= e($row['subject']) ?></td>
                            <td class="small"><?= nl2br(e($row['body'])) ?></td>
                            <td class="small text-secondary"><?= e($row['created_at']) ?></td>
                            <td class="small"><?= (int) $row['is_read'] === 0 ? 'Unread' : 'Read' ?></td>
                            <td class="text-nowrap">
                                <form method="post" action="inbox.php" class="d-inline">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <button class="btn btn-sm btn-link p-0" type="submit"
                                            name="action" value="<?= (int) $row['is_read'] === 0 ? 'read' : 'unread' ?>">
                                        <?= (int) $row['is_read'] === 0 ? 'Mark read' : 'Mark unread' ?>
                                    </button>
                                </form>
                                <form method="post" action="inbox.php" class="d-inline ms-2"
                                      onsubmit="return confirm('Delete this message permanently?');">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <button class="btn btn-sm btn-link p-0 text-danger" type="submit" name="action" value="delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
