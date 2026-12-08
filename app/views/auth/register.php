<section class="box narrow">
    <h1>Sign up</h1>
    <form method="post" action="/register">
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required minlength="3" maxlength="20"
               pattern="[A-Za-z0-9_]{3,20}" autocomplete="username" value="<?= e($old['username'] ?? '') ?>">
        <small>3 to 20 characters: letters, numbers and _.</small>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" required maxlength="254"
               autocomplete="email" value="<?= e($old['email'] ?? '') ?>">

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required minlength="8" maxlength="72"
               autocomplete="new-password">
        <small>At least 8 characters, with a lowercase letter, an uppercase letter and a number.</small>

        <label for="password_confirm">Confirm password</label>
        <input id="password_confirm" name="password_confirm" type="password" required minlength="8" maxlength="72"
               autocomplete="new-password">

        <button type="submit">Create my account</button>
    </form>
    <p>Already have an account? <a href="/login">Log in</a></p>
</section>
