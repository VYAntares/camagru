<section class="box narrow">
    <h1>Forgot password</h1>
    <p>Enter your email. We will send you a link to choose a new password.</p>
    <form method="post" action="/forgot-password">
        <?= csrf_field() ?>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required maxlength="254" autocomplete="email">
        <button type="submit">Send the link</button>
    </form>
    <p><a href="/login">Back to log in</a></p>
</section>
