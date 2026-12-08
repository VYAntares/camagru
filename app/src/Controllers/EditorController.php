<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;
use App\Models\Image;
use App\Services\ImageMaker;
use InvalidArgumentException;

/** Page to take or upload a picture and add a sticker. Only for logged-in users. */
final class EditorController
{
    /** Shows the editor: webcam, stickers, upload form and my pictures. */
    public function index(): void
    {
        $user = Auth::requireLogin();
        View::render('editor/index', [
            'title' => 'Editor',
            'stickers' => ImageMaker::stickers(),
            'myImages' => Image::byUser((int) $user['id']),
        ]);
    }

    /** Gets the photo (webcam or upload), adds the stickers on the server and saves the picture. */
    public function create(): void
    {
        $user = Auth::requireLogin();
        $stickers = $this->chosenStickers();
        $photoData = post('photo_data');
        $file = $_FILES['photo_file'] ?? null;

        try {
            if ($photoData !== '') {
                // The subject asks for a sticker on every webcam picture.
                if (!$stickers) {
                    throw new InvalidArgumentException('Please choose at least one sticker.');
                }
                $photo = ImageMaker::fromDataUrl($photoData);
            } elseif (is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $photo = ImageMaker::fromUpload($file);
            } else {
                throw new InvalidArgumentException('Take a picture with the webcam or choose a file.');
            }
            $filename = ImageMaker::compose($photo, $stickers);
        } catch (InvalidArgumentException $e) {
            Session::flash('error', $e->getMessage());
            redirect('/editor');
        }

        Image::create((int) $user['id'], $filename);
        Session::flash('success', 'Your picture was saved.');
        redirect('/editor');
    }

    /** The sticker names sent by the form (a list of strings, no duplicates). */
    private function chosenStickers(): array
    {
        $values = $_POST['stickers'] ?? [];
        if (!is_array($values)) {
            return [];
        }
        return array_values(array_unique(array_filter($values, 'is_string')));
    }
}
