<?php $isLoggedIn = \App\Core\Auth::user(); ?>
<section class="box">
    <img class="full" src="/uploads/<?= e($image['filename']) ?>" alt="Picture by <?= e($image['username']) ?>">
    <p>
        By <strong><?= e($image['username']) ?></strong>,
        <?= e(format_date($image['created_at'])) ?>
    </p>

    <div class="actions">
        <span><?= (int) $image['like_count'] ?> likes</span>
        <?php if ($isLoggedIn): ?>
            <form method="post" action="/image/<?= (int) $image['id'] ?>/like" class="inline">
                <?= csrf_field() ?>
                <button type="submit"><?= $liked ? 'Unlike' : 'Like' ?></button>
            </form>
            <?php if ((int) $isLoggedIn['id'] === (int) $image['user_id']): ?>
                <form method="post" action="/image/<?= (int) $image['id'] ?>/delete" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="from" value="gallery">
                    <button type="submit" class="danger">Delete</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<section class="box">
    <h2>Comments (<?= count($comments) ?>)</h2>
    <?php if (!$comments): ?>
        <p>No comments yet.</p>
    <?php endif; ?>
    <?php foreach ($comments as $comment): ?>
        <div class="comment">
            <p class="muted"><strong><?= e($comment['username']) ?></strong> · <?= e(format_date($comment['created_at'])) ?></p>
            <p><?= nl2br(e($comment['body'])) ?></p>
        </div>
    <?php endforeach; ?>

    <?php if ($isLoggedIn): ?>
        <form method="post" action="/image/<?= (int) $image['id'] ?>/comment">
            <?= csrf_field() ?>
            <label for="body">Add a comment</label>
            <textarea id="body" name="body" rows="3" maxlength="500" required><?= e($old['body'] ?? '') ?></textarea>
            <button type="submit">Send</button>
        </form>
    <?php else: ?>
        <p><a href="/login">Log in</a> to like and comment.</p>
    <?php endif; ?>
</section>
