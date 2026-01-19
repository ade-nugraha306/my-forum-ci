<?= $this->extend('forum/layout') ?>
<?= $this->section('content') ?>

<h2>Edit Post</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form method="post" action="<?= base_url('forum/edit/' . $post['id']) ?>">
    <?= csrf_field() ?>

    <p>
        <input type="text" name="title" value="<?= esc($post['title']) ?>" required>
    </p>

    <p>
        <textarea name="content" rows="6" required><?= esc($post['content']) ?></textarea>
    </p>

    <button type="submit">Update</button>
</form>

<form method="post" action="<?= base_url('forum/delete/' . $post['id']) ?>">
    <button type="submit">Delete</button>
</form>

<p>
    <a href="<?= base_url('forum/post/' . $post['id']) ?>">← Back</a>
</p>

<?= $this->endSection() ?>
