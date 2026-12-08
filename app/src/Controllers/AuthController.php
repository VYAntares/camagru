<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Mailer;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Token;
use App\Models\User;

final class AuthController
{
    private const VERIFY_LIFETIME = 86400; // 24 hours
    private const RESET_LIFETIME = 3600;   // 1 hour

    // ---------- Sign up ----------

    /** Shows the sign up form. */
    public function showRegister(): void
    {
        $this->redirectIfLoggedIn();
        View::render('auth/register', ['title' => 'Sign up', 'old' => Session::takeOld()]);
    }

    /** Checks the sign up form, creates the user and sends the confirmation email. */
    public function register(): void
    {
        $this->redirectIfLoggedIn();
        $username = post('username');
        $email = post('email');
        $password = post_raw('password');

        $errors = array_filter([
            Validator::username($username),
            Validator::email($email),
            Validator::password($password),
            $password !== post_raw('password_confirm') ? 'The two passwords are not the same.' : null,
        ]);
        if (!$errors && User::findByUsername($username) !== null) {
            $errors[] = 'This username is already taken.';
        }
        if (!$errors && User::findByEmail($email) !== null) {
            $errors[] = 'This email is already used.';
        }
        if ($errors) {
            $this->failWith($errors, ['username' => $username, 'email' => $email], '/register');
        }

        $userId = User::create($username, $email, $password);
        $this->sendVerifyEmail($userId, $username, $email);
        Session::flash('success', 'Your account was created. Please check your email and click the link to confirm it.');
        redirect('/login');
    }

    /** Confirms the account when the user clicks the link from the email. */
    public function verify(): void
    {
        $userId = Token::consume(query('token'), Token::VERIFY);
        if ($userId === null) {
            Session::flash('error', 'This link is not valid or has expired. Log in to get a new one.');
            redirect('/login');
        }
        User::markVerified($userId);
        Session::flash('success', 'Your account is confirmed. You can log in now.');
        redirect('/login');
    }

    // ---------- Log in / log out ----------

    /** Shows the login form. */
    public function showLogin(): void
    {
        $this->redirectIfLoggedIn();
        View::render('auth/login', ['title' => 'Log in', 'old' => Session::takeOld()]);
    }

    /** Logs the user in if the username and password are right and the account is confirmed. */
    public function login(): void
    {
        $this->redirectIfLoggedIn();
        $username = post('username');
        $password = post_raw('password');

        $user = $username !== '' ? User::findByUsername($username) : null;
        // Always check a hash, so the answer time does not show if the user exists.
        $hash = $user['password_hash'] ?? '$2y$10$u9v0uCLYkK1CgmBUvlw6juQcFKyVw8t2UfssMpNNDz2jFVvonAsV6';
        if (!password_verify($password, $hash) || $user === null) {
            $this->failWith(['Wrong username or password.'], ['username' => $username], '/login');
        }

        if ((int) $user['is_verified'] !== 1) {
            $this->sendVerifyEmail((int) $user['id'], $user['username'], $user['email']);
            $this->failWith(
                ['Your account is not confirmed yet. We sent you a new confirmation email.'],
                ['username' => $username],
                '/login'
            );
        }

        Auth::login((int) $user['id']);
        Session::flash('success', 'Welcome, ' . $user['username'] . '!');
        redirect('/');
    }

    /** Logs the user out and goes back to the gallery. */
    public function logout(): void
    {
        Auth::logout();
        Session::flash('success', 'You are logged out.');
        redirect('/');
    }

    // ---------- Forgot password ----------

    /** Shows the form to ask for a password reset email. */
    public function showForgot(): void
    {
        View::render('auth/forgot', ['title' => 'Forgot password']);
    }

    /** Sends an email with a link to reset the password, if the email has an account. */
    public function forgot(): void
    {
        $email = post('email');
        $user = Validator::email($email) === null ? User::findByEmail($email) : null;
        if ($user !== null) {
            $token = Token::create((int) $user['id'], Token::RESET, self::RESET_LIFETIME);
            Mailer::send(
                $user['email'],
                'Reset your Camagru password',
                "Hello {$user['username']},\n\n"
                . "Click this link to choose a new password (valid for 1 hour):\n"
                . absolute_url('/reset-password?token=' . $token) . "\n\n"
                . "If you did not ask for this, you can ignore this email.\n"
            );
        }
        // Same message in all cases, so nobody can find out which emails have an account.
        Session::flash('success', 'If this email has an account, we sent a link to reset the password.');
        redirect('/login');
    }

    /** Shows the form to choose a new password, if the link from the email is valid. */
    public function showReset(): void
    {
        $token = query('token');
        $userId = Token::findUserId($token, Token::RESET);
        $user = $userId !== null ? User::findById($userId) : null;
        if ($user === null) {
            Session::flash('error', 'This link is not valid or has expired. Please ask for a new one.');
            redirect('/forgot-password');
        }
        View::render('auth/reset', ['title' => 'New password', 'token' => $token, 'username' => $user['username']]);
    }

    /** Saves the new password from the reset form. The link works only once. */
    public function reset(): void
    {
        $token = post('token');
        $password = post_raw('password');

        $errors = array_filter([
            Validator::password($password),
            $password !== post_raw('password_confirm') ? 'The two passwords are not the same.' : null,
        ]);
        if ($errors) {
            $this->failWith($errors, [], '/reset-password?token=' . urlencode($token));
        }

        $userId = Token::consume($token, Token::RESET);
        if ($userId === null) {
            Session::flash('error', 'This link is not valid or has expired. Please ask for a new one.');
            redirect('/forgot-password');
        }
        User::updatePassword($userId, $password);
        // The user clicked a link sent to their email, so the email is confirmed too.
        User::markVerified($userId);
        Session::flash('success', 'Your password was changed. You can log in now.');
        redirect('/login');
    }

    // ---------- Helpers ----------

    /** Makes a new confirmation link (valid 24 hours) and sends it by email. */
    private function sendVerifyEmail(int $userId, string $username, string $email): void
    {
        $token = Token::create($userId, Token::VERIFY, self::VERIFY_LIFETIME);
        $sent = Mailer::send(
            $email,
            'Confirm your Camagru account',
            "Hello $username,\n\n"
            . "Click this link to confirm your account (valid for 24 hours):\n"
            . absolute_url('/verify?token=' . $token) . "\n"
        );
        if (!$sent) {
            Session::flash('error', 'We could not send the email. Please try to log in later to get a new link.');
        }
    }

    /** Sends a logged-in user to the gallery: they do not need the login or sign up pages. */
    private function redirectIfLoggedIn(): void
    {
        if (Auth::check()) {
            redirect('/');
        }
    }

    /** Shows the error messages, keeps the form values and goes back to the form. */
    private function failWith(array $errors, array $old, string $path): never
    {
        foreach ($errors as $error) {
            Session::flash('error', $error);
        }
        Session::setOld($old);
        redirect($path);
    }
}
