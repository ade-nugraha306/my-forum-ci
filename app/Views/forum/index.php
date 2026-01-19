<?= $this->extend('forum/layout') ?>
<?= $this->section('content') ?>

<?php if (empty($posts)): ?>
    <p>No posts yet.</p>
<?php else: ?>
    <ul>
        <?php foreach ($posts as $post): ?>
            <li>
                <h3>
                    <a href="<?= base_url('forum/post/' . $post['id']) ?>">
                        <?= esc($post['title']) ?>
                    </a>
                </h3>

                <p><?= esc($post['content']) ?></p>

                <small>
                    by <?= esc($post['username'] ?? 'unknown') ?>
                </small>
            </li>
        <?php endforeach ?>
    </ul>

    <!-- PAGINATION -->
    <div>
        <?= $pager->links() ?>
    </div>
<?php endif ?>

<?= $this->endSection() ?>
