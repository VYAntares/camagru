<?php

declare(strict_types=1);

namespace App\Services;

use GdImage;
use InvalidArgumentException;

/**
 * Makes the final picture on the server: photo + sticker on top.
 * Every photo is decoded and saved again by GD, so no unwanted
 * content (scripts, hidden data) can reach the server.
 */
final class ImageMaker
{
    public const WIDTH = 640;
    public const HEIGHT = 480;
    public const MAX_BYTES = 5 * 1024 * 1024;
    private const MAX_SIDE = 4000;

    /** Names of the available stickers (files in public/stickers). */
    public static function stickers(): array
    {
        $names = [];
        foreach (glob(ROOT . '/public/stickers/*.png') ?: [] as $file) {
            $names[] = basename($file, '.png');
        }
        sort($names);
        return $names;
    }

    /** Photo from the webcam: a "data:image/...;base64,..." string. */
    public static function fromDataUrl(string $dataUrl): GdImage
    {
        if (!preg_match('#^data:image/(png|jpeg);base64,([A-Za-z0-9+/=]+)$#', $dataUrl, $m)) {
            throw new InvalidArgumentException('The webcam picture is not valid.');
        }
        $binary = base64_decode($m[2], true);
        if ($binary === false) {
            throw new InvalidArgumentException('The webcam picture is not valid.');
        }
        return self::fromBinary($binary);
    }

    /** Photo from a file upload ($_FILES['...']). */
    public static function fromUpload(array $file): GdImage
    {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            throw new InvalidArgumentException('The file is too big (max 5 MB).');
        }
        if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
            throw new InvalidArgumentException('The upload failed. Please try again.');
        }
        $binary = file_get_contents($file['tmp_name']);
        if ($binary === false) {
            throw new InvalidArgumentException('The upload failed. Please try again.');
        }
        return self::fromBinary($binary);
    }

    /** Checks the file content (type, size) and opens it as an image with GD. */
    private static function fromBinary(string $binary): GdImage
    {
        if (strlen($binary) > self::MAX_BYTES) {
            throw new InvalidArgumentException('The picture is too big (max 5 MB).');
        }
        // Check the real content, not the file name.
        $info = @getimagesizefromstring($binary);
        if ($info === false || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF], true)) {
            throw new InvalidArgumentException('Only JPEG, PNG and GIF pictures are allowed.');
        }
        if ($info[0] < 1 || $info[1] < 1 || $info[0] > self::MAX_SIDE || $info[1] > self::MAX_SIDE) {
            throw new InvalidArgumentException('The picture size must be at most 4000 x 4000 pixels.');
        }
        $image = @imagecreatefromstring($binary);
        if ($image === false) {
            throw new InvalidArgumentException('The picture could not be read.');
        }
        return $image;
    }

    /**
     * Put the stickers (zero, one or more) on the photo,
     * save it in public/uploads, return the file name.
     */
    public static function compose(GdImage $photo, array $stickers): string
    {
        foreach ($stickers as $sticker) {
            if (!in_array($sticker, self::stickers(), true)) {
                throw new InvalidArgumentException('This sticker does not exist.');
            }
        }

        $result = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagefill($result, 0, 0, imagecolorallocate($result, 255, 255, 255));

        // Crop the photo to fill 640x480 without stretching it.
        $srcW = imagesx($photo);
        $srcH = imagesy($photo);
        $scale = max(self::WIDTH / $srcW, self::HEIGHT / $srcH);
        $cropW = (int) round(self::WIDTH / $scale);
        $cropH = (int) round(self::HEIGHT / $scale);
        $srcX = (int) (($srcW - $cropW) / 2);
        $srcY = (int) (($srcH - $cropH) / 2);
        imagecopyresampled($result, $photo, 0, 0, $srcX, $srcY, self::WIDTH, self::HEIGHT, $cropW, $cropH);

        imagealphablending($result, true);
        foreach ($stickers as $sticker) {
            self::drawSticker($result, $sticker);
        }

        $filename = bin2hex(random_bytes(16)) . '.jpg';
        if (!imagejpeg($result, self::uploadDir() . '/' . $filename, 90)) {
            throw new \RuntimeException('Could not save the picture.');
        }
        return $filename;
    }

    /** A sticker is a 640x480 PNG with transparency. Draw it on top. */
    private static function drawSticker(GdImage $result, string $sticker): void
    {
        $overlay = @imagecreatefrompng(ROOT . '/public/stickers/' . $sticker . '.png');
        if ($overlay === false) {
            throw new InvalidArgumentException('This sticker could not be read.');
        }
        imagecopyresampled(
            $result, $overlay, 0, 0, 0, 0,
            self::WIDTH, self::HEIGHT, imagesx($overlay), imagesy($overlay)
        );
    }

    /** Deletes a picture file from the uploads folder. */
    public static function deleteFile(string $filename): void
    {
        // The name comes from the database, but we check it anyway.
        if (preg_match('/^[a-f0-9]{32}\.jpg$/', $filename)) {
            $path = self::uploadDir() . '/' . $filename;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    /** Folder where the final pictures are saved. */
    private static function uploadDir(): string
    {
        return ROOT . '/public/uploads';
    }
}
