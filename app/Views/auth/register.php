<?= $this->extend('forum/layout') ?>
<?= $this->section('content') ?>

<h2>Register</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <p><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif; ?>

<form method="post" action="<?= base_url('register') ?>">
    <?= csrf_field() ?>

    <p>
        <label>Username</label><br>
        <input type="text" name="username" required>
    </p>

    <p>
        <label>Email</label><br>
        <input type="email" name="email" required>
    </p>

    <p>
        <label>Password</label><br>
        <input type="password" name="password" required>
    </p>

    <button type="submit">Register</button>
</form>

<p>
    <a href="<?= base_url('login') ?>">Back to login</a>
</p>

<?= $this->endSection() ?>
