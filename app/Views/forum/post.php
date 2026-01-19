<?= $this->extend('forum/layout') ?>

<?= $this->section('content') ?>

<?php if (empty($post)): ?>
    <p>Post not found.</p>
<?php else: ?>

<article>
    <h2><?= esc($post['title']) ?></h2>

    <p>
        <small>
            by <?= esc($post['username'] ?? 'unknown') ?>
        </small>
    </p>

    <div>
        <p><?= esc($post['content']) ?></p>
    </div>

    <?php if (session()->get('user_id') === $post['user_id']): ?>
    <p>
        <a href="<?= base_url('forum/edit/' . $post['id']) ?>">Edit</a>
    </p>
    <?php endif; ?>

    <?php if (session()->get('role') === 'admin' && $post['deleted_at'] !== null): ?>
    <form method="post" action="<?= base_url('forum/admin/restore/' . $post['id']) ?>">
        <?= csrf_field() ?>
        <button type="submit">Restore</button>
    </form>
    <?php endif; ?>

    <p>
        <a href="<?= base_url('forum') ?>">← Back to forum</a>
    </p>
</article>

<?php endif; ?>

<?= $this->endSection() ?>
