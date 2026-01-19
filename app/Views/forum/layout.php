<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forum</title>
    <link rel="stylesheet" href="<?= base_url('css/forum.css') ?>">
</head>
<body data-theme="dark">

<header class="site-header">
    <h1>Forum</h1>

    <nav class="nav">
        <?php if (session()->get('logged_in')): ?>
            <span class="user">
                <?= esc(session()->get('username')) ?>
            </span>

            <a href="<?= base_url('forum/create') ?>">Create</a>
            <a href="<?= base_url('logout') ?>">Logout</a>
        <?php else: ?>
            <a href="<?= base_url('login') ?>">Login</a>
        <?php endif; ?>

        <button id="theme-toggle">Dark/Light</button>
    </nav>
</header>


<main>
    <?= $this->renderSection('content') ?>
</main>

<script>
const btn = document.getElementById('theme-toggle');
btn.onclick = () => {
    const body = document.body;
    body.dataset.theme = body.dataset.theme === 'dark' ? 'light' : 'dark';
};
</script>

</body>
</html>
