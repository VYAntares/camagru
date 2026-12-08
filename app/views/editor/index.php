<h1>Editor</h1>

<div class="editor">
    <section class="box editor-main">
        <form id="editor-form" method="post" action="/editor" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="photo_data" id="photo_data" value="">

            <h2>1. Choose stickers</h2>
            <p class="muted">You can choose more than one.</p>
            <div class="stickers">
                <?php foreach ($stickers as $sticker): ?>
                    <label class="sticker">
                        <input type="checkbox" name="stickers[]" value="<?= e($sticker) ?>">
                        <img src="/stickers/<?= e($sticker) ?>.png" alt="<?= e($sticker) ?>">
                    </label>
                <?php endforeach; ?>
            </div>

            <h2>2. Take a picture</h2>
            <div class="camera" id="camera">
                <div class="camera-frame">
                    <video id="webcam" autoplay playsinline muted></video>
                    <?php foreach ($stickers as $sticker): ?>
                        <img class="sticker-preview" data-sticker="<?= e($sticker) ?>"
                             src="/stickers/<?= e($sticker) ?>.png" alt="" hidden>
                    <?php endforeach; ?>
                </div>
            </div>
            <canvas id="canvas" width="640" height="480" hidden></canvas>
            <p id="webcam-error" class="muted" hidden>No webcam found. You can upload a picture below.</p>
            <button type="button" id="capture" disabled>Take the picture</button>

            <h2>Or upload a picture</h2>
            <input type="file" name="photo_file" id="photo_file" accept="image/jpeg,image/png,image/gif">
            <small>JPEG, PNG or GIF, max 5 MB. Stickers are optional for an upload.</small>
            <button type="submit" id="upload" disabled>Upload</button>

            <p class="muted" id="hint">Choose at least one sticker to take a picture.</p>
        </form>
    </section>

    <aside class="box editor-side">
        <h2>My pictures</h2>
        <?php if (!$myImages): ?>
            <p class="muted">No pictures yet.</p>
        <?php endif; ?>
        <?php foreach ($myImages as $image): ?>
            <div class="thumb">
                <a href="/image/<?= (int) $image['id'] ?>">
                    <img src="/uploads/<?= e($image['filename']) ?>" alt="My picture">
                </a>
                <form method="post" action="/image/<?= (int) $image['id'] ?>/delete">
                    <?= csrf_field() ?>
                    <button type="submit" class="danger small">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </aside>
</div>

<script src="<?= asset('/js/editor.js') ?>"></script>
