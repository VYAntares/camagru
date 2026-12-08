<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> - Camagru</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="<?= asset('/css/style.css') ?>">
</head>
<body>
<header class="header">
    <a class="logo" href="/">Camagru</a>
    <nav class="nav">
        <a href="/">Gallery</a>
        <?php if ($currentUser): ?>
            <a href="/editor">Editor</a>
            <a href="/account"><?= e($currentUser['username']) ?></a>
            <form method="post" action="/logout" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="link-button">Log out</button>
            </form>
        <?php else: ?>
            <a href="/login">Log in</a>
            <a href="/register">Sign up</a>
        <?php endif; ?>
    </nav>
</header>

<main class="main">
    <?php foreach ($flashes as $flash): ?>
        <p class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
    <?php endforeach; ?>

    <?= $content ?>
</main>

<footer class="footer">
    <p>Camagru - 42 project</p>
</footer>
</body>
</html>
