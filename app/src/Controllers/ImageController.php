<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Mailer;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Comment;
use App\Models\Image;
use App\Models\Like;
use App\Models\User;
use App\Services\ImageMaker;

final class ImageController
{
    /** One image with its likes and comments. Public. */
    public function show(int $id): void
    {
        $image = Image::find($id);
        if ($image === null) {
            View::notFound();
            return;
        }
        View::render('gallery/show', [
            'title' => 'Picture by ' . $image['username'],
            'image' => $image,
            'comments' => Comment::forImage($id),
            'liked' => Auth::check() && Like::exists(Auth::id(), $id),
            'old' => Session::takeOld(),
        ]);
    }

    /** Likes the picture, or removes the like if it is already there. Only for logged-in users. */
    public function like(int $id): void
    {
        $user = Auth::requireLogin();
        if (Image::find($id) === null) {
            View::notFound();
            return;
        }
        Like::toggle((int) $user['id'], $id);
        redirect('/image/' . $id);
    }

    /** Adds a comment and sends an email to the author if they want it. Only for logged-in users. */
    public function comment(int $id): void
    {
        $user = Auth::requireLogin();
        $image = Image::find($id);
        if ($image === null) {
            View::notFound();
            return;
        }

        $body = post('body');
        $error = Validator::comment($body);
        if ($error !== null) {
            Session::flash('error', $error);
            Session::setOld(['body' => $body]);
            redirect('/image/' . $id);
        }

        Comment::create($id, (int) $user['id'], $body);

        // Tell the author by email (not if they comment their own picture).
        $author = User::findById((int) $image['user_id']);
        if ($author !== null && (int) $author['id'] !== (int) $user['id'] && (int) $author['notify_comments'] === 1) {
            Mailer::send(
                $author['email'],
                'New comment on your picture',
                "Hello {$author['username']},\n\n"
                . "{$user['username']} wrote a comment on your picture:\n\n"
                . "\"$body\"\n\n"
                . 'See it here: ' . absolute_url('/image/' . $id) . "\n\n"
                . "You can turn off these emails in your account settings.\n"
            );
        }

        Session::flash('success', 'Your comment was added.');
        redirect('/image/' . $id);
    }

    /** Delete an image. Only its author can do it. */
    public function delete(int $id): void
    {
        $user = Auth::requireLogin();
        $image = Image::find($id);
        if ($image === null) {
            View::notFound();
            return;
        }
        if ((int) $image['user_id'] !== (int) $user['id']) {
            View::render('errors/error', ['code' => 403, 'message' => 'You can only delete your own pictures.'], 403);
            return;
        }

        Image::delete($id);
        ImageMaker::deleteFile($image['filename']);
        Session::flash('success', 'Your picture was deleted.');
        redirect(post('from') === 'gallery' ? '/' : '/editor');
    }
}
