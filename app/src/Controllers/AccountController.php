<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\User;

/** Account settings. Only for logged-in users. */
final class AccountController
{
    /** Shows the account page with the forms to change the profile, password and email choice. */
    public function index(): void
    {
        $user = Auth::requireLogin();
        View::render('account/index', ['title' => 'My account', 'user' => $user]);
    }

    /** Changes the username and email. Checks the current password and that the new names are free. */
    public function updateProfile(): void
    {
        $user = Auth::requireLogin();
        $username = post('username');
        $email = post('email');

        $errors = array_filter([Validator::username($username), Validator::email($email)]);
        if (!password_verify(post_raw('current_password'), $user['password_hash'])) {
            $errors[] = 'Your current password is wrong.';
        }
        if (!$errors) {
            $other = User::findByUsername($username);
            if ($other !== null && (int) $other['id'] !== (int) $user['id']) {
                $errors[] = 'This username is already taken.';
            }
            $other = User::findByEmail($email);
            if ($other !== null && (int) $other['id'] !== (int) $user['id']) {
                $errors[] = 'This email is already used.';
            }
        }
        if ($errors) {
            $this->fail($errors);
        }

        User::updateProfile((int) $user['id'], $username, $email);
        Session::flash('success', 'Your profile was updated.');
        redirect('/account');
    }

    /** Changes the password. Checks the current password and the strength of the new one. */
    public function updatePassword(): void
    {
        $user = Auth::requireLogin();
        $password = post_raw('password');

        $errors = array_filter([
            password_verify(post_raw('current_password'), $user['password_hash']) ? null : 'Your current password is wrong.',
            Validator::password($password),
            $password !== post_raw('password_confirm') ? 'The two new passwords are not the same.' : null,
        ]);
        if ($errors) {
            $this->fail($errors);
        }

        User::updatePassword((int) $user['id'], $password);
        Session::regenerate();
        Session::flash('success', 'Your password was changed.');
        redirect('/account');
    }

    /** Saves the choice: get an email or not when someone comments on my pictures. */
    public function updateNotifications(): void
    {
        $user = Auth::requireLogin();
        User::setNotifyComments((int) $user['id'], post('notify_comments') === '1');
        Session::flash('success', 'Your email preferences were saved.');
        redirect('/account');
    }

    /** Shows the error messages and goes back to the account page. */
    private function fail(array $errors): never
    {
        foreach ($errors as $error) {
            Session::flash('error', $error);
        }
        redirect('/account');
    }
}
