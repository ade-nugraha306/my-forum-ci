<?= $this->extend('forum/layout') ?>
<?= $this->section('content') ?>

<h2>Login</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form method="post" action="<?= base_url('login') ?>">
    <?= csrf_field() ?>

    <p>
        <label>Email</label><br>
        <input type="email" name="email" required>
    </p>

    <p>
        <label>Password</label><br>
        <input type="password" name="password" required>
    </p>

    <button type="submit">Login</button>
</form>

<p>
    <a href="<?= base_url('register') ?>">Register</a>
</p>

<?= $this->endSection() ?>
