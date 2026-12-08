<section class="box narrow">
    <h1>Log in</h1>
    <form method="post" action="/login">
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required maxlength="20"
               autocomplete="username" value="<?= e($old['username'] ?? '') ?>">

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required maxlength="72"
               autocomplete="current-password">

        <button type="submit">Log in</button>
    </form>
    <p><a href="/forgot-password">Forgot your password?</a></p>
    <p>No account yet? <a href="/register">Sign up</a></p>
</section>
