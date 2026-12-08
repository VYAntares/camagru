<h1>My account</h1>

<section class="box narrow">
    <h2>Profile</h2>
    <form method="post" action="/account/profile">
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required minlength="3" maxlength="20"
               pattern="[A-Za-z0-9_]{3,20}" autocomplete="username" value="<?= e($user['username']) ?>">

        <label for="email">Email</label>
        <input id="email" name="email" type="email" required maxlength="254"
               autocomplete="email" value="<?= e($user['email']) ?>">

        <label for="profile_current_password">Current password</label>
        <input id="profile_current_password" name="current_password" type="password" required maxlength="72"
               autocomplete="current-password">

        <button type="submit">Save profile</button>
    </form>
</section>

<section class="box narrow">
    <h2>Password</h2>
    <form method="post" action="/account/password">
        <?= csrf_field() ?>
        <?php /* Password managers need a username in a password form. Not sent. */ ?>
        <input type="text" autocomplete="username" value="<?= e($user['username']) ?>" hidden aria-hidden="true">
        <label for="current_password">Current password</label>
        <input id="current_password" name="current_password" type="password" required maxlength="72"
               autocomplete="current-password">

        <label for="password">New password</label>
        <input id="password" name="password" type="password" required minlength="8" maxlength="72"
               autocomplete="new-password">
        <small>At least 8 characters, with a lowercase letter, an uppercase letter and a number.</small>

        <label for="password_confirm">Confirm new password</label>
        <input id="password_confirm" name="password_confirm" type="password" required minlength="8" maxlength="72"
               autocomplete="new-password">

        <button type="submit">Change password</button>
    </form>
</section>

<section class="box narrow">
    <h2>Emails</h2>
    <form method="post" action="/account/notifications">
        <?= csrf_field() ?>
        <label class="checkbox">
            <input type="checkbox" name="notify_comments" value="1" <?= (int) $user['notify_comments'] === 1 ? 'checked' : '' ?>>
            Send me an email when someone comments on my pictures
        </label>
        <button type="submit">Save preferences</button>
    </form>
</section>
