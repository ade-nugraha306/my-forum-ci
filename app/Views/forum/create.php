<?= $this->extend('forum/layout') ?>
<?= $this->section('content') ?>

<h2>Create Post</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form method="post" action="<?= base_url('forum/create') ?>">
    <?= csrf_field() ?>

    <p>
        <label>Title</label><br>
        <input type="text" name="title" required>
    </p>

    <p>
        <label>Content</label><br>
        <textarea name="content" rows="6" required></textarea>
    </p>

    <button type="submit">Publish</button>
</form>

<p>
    <a href="<?= base_url('forum') ?>">← Back</a>
</p>

<?= $this->endSection() ?>
