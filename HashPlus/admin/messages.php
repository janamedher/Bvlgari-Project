<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

if (is_post()) {
    require_csrf();
    $id = (int) input('id');
    match (input('action')) {
        'read'   => db_query('UPDATE messages SET is_read = 1 WHERE id = ?', [$id]),
        'unread' => db_query('UPDATE messages SET is_read = 0 WHERE id = ?', [$id]),
        'delete' => db_query('DELETE FROM messages WHERE id = ?', [$id]),
        default  => null,
    };
    if (input('action') === 'delete') flash('success', 'Message deleted.');
    redirect('admin/messages.php');
}

$messages = db_all('SELECT * FROM messages ORDER BY is_read ASC, created_at DESC');

$pageTitle = 'Messages';
$adminTab  = 'messages';
require __DIR__ . '/_header.php';
?>
<?php if (!$messages): ?>
    <div class="empty-state"><i class="fas fa-envelope-open"></i><p>No messages yet.</p></div>
<?php endif; ?>

<div class="message-list">
    <?php foreach ($messages as $m): ?>
        <article class="card-luxury message<?= $m['is_read'] ? '' : ' unread' ?>">
            <header>
                <div>
                    <strong><?= e($m['name']) ?></strong>
                    <a href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: ' . ($m['subject'] ?: 'Your message to Bvlgari')) ?>" class="text-gold small ms-2"><?= e($m['email']) ?></a>
                    <?php if ($m['subject']): ?><div class="small fw-semibold mt-1"><?= e($m['subject']) ?></div><?php endif; ?>
                </div>
                <small class="text-muted text-nowrap"><?= e(date('d M Y, H:i', strtotime($m['created_at']))) ?></small>
            </header>
            <p class="mb-3"><?= nl2br(e($m['message'])) ?></p>
            <form method="POST" class="d-flex gap-2">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                <a href="mailto:<?= e($m['email']) ?>" class="btn-gold btn-sm"><i class="fas fa-reply me-1"></i>Reply</a>
                <button name="action" value="<?= $m['is_read'] ? 'unread' : 'read' ?>" class="btn-outline-gold btn-sm"><?= $m['is_read'] ? 'Mark unread' : 'Mark as read' ?></button>
                <button name="action" value="delete" class="icon-btn sm danger ms-auto" title="Delete" data-confirm="Delete this message?"><i class="fas fa-trash"></i></button>
            </form>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
