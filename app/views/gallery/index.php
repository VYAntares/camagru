<h1>Gallery</h1>

<?php if (!$images): ?>
    <p>No pictures yet. <a href="/editor">Make the first one!</a></p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($images as $image): ?>
            <a class="card" href="/image/<?= (int) $image['id'] ?>">
                <img src="/uploads/<?= e($image['filename']) ?>" alt="Picture by <?= e($image['username']) ?>">
                <span class="card-info">
                    <strong><?= e($image['username']) ?></strong>
                    <span><?= e(format_date($image['created_at'])) ?></span>
                    <span><?= (int) $image['like_count'] ?> likes · <?= (int) $image['comment_count'] ?> comments</span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
        <nav class="pagination">
            <?php if ($page > 1): ?>
                <a href="/?page=<?= $page - 1 ?>">&larr; Previous</a>
            <?php endif; ?>
            <span>Page <?= $page ?> of <?= $pages ?></span>
            <?php if ($page < $pages): ?>
                <a href="/?page=<?= $page + 1 ?>">Next &rarr;</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
