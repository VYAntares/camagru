<section class="box narrow">
    <h1>Choose a new password</h1>
    <form method="post" action="/reset-password">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <?php /* Password managers need a username in a password form. Not sent. */ ?>
        <input type="text" autocomplete="username" value="<?= e($username) ?>" hidden aria-hidden="true">

        <label for="password">New password</label>
        <input id="password" name="password" type="password" required minlength="8" maxlength="72"
               autocomplete="new-password">
        <small>At least 8 characters, with a lowercase letter, an uppercase letter and a number.</small>

        <label for="password_confirm">Confirm new password</label>
        <input id="password_confirm" name="password_confirm" type="password" required minlength="8" maxlength="72"
               autocomplete="new-password">

        <button type="submit">Save</button>
    </form>
</section>
