<?php

declare(strict_types=1);

// Draws the sticker PNG files (640x480, transparent background) with GD.
// Run once: docker compose run --rm -v "$PWD/tools:/tools" app php /tools/make-stickers.php
// The files are saved in app/public/stickers (mounted at /out).

const W = 640;
const H = 480;

$out = $argv[1] ?? '/out';

function canvas(): GdImage
{
    $img = imagecreatetruecolor(W, H);
    imagealphablending($img, false);
    imagesavealpha($img, true);
    imagefill($img, 0, 0, imagecolorallocatealpha($img, 0, 0, 0, 127));
    imagealphablending($img, true);
    return $img;
}

function save(GdImage $img, string $path): void
{
    imagepng($img, $path);
    echo "Saved $path\n";
}

// 1. Frame
$img = canvas();
$gold = imagecolorallocate($img, 212, 175, 55);
$dark = imagecolorallocate($img, 120, 90, 20);
imagefilledrectangle($img, 0, 0, W - 1, 30, $gold);
imagefilledrectangle($img, 0, H - 31, W - 1, H - 1, $gold);
imagefilledrectangle($img, 0, 0, 30, H - 1, $gold);
imagefilledrectangle($img, W - 31, 0, W - 1, H - 1, $gold);
imagesetthickness($img, 4);
imagerectangle($img, 30, 30, W - 31, H - 31, $dark);
save($img, "$out/frame.png");

// 2. Sunglasses
$img = canvas();
$black = imagecolorallocate($img, 20, 20, 20);
$shine = imagecolorallocatealpha($img, 255, 255, 255, 80);
imagefilledellipse($img, 240, 200, 150, 100, $black);
imagefilledellipse($img, 400, 200, 150, 100, $black);
imagesetthickness($img, 12);
imageline($img, 300, 185, 340, 185, $black);
imageline($img, 165, 190, 120, 175, $black);
imageline($img, 475, 190, 520, 175, $black);
imagefilledellipse($img, 210, 185, 40, 20, $shine);
imagefilledellipse($img, 370, 185, 40, 20, $shine);
save($img, "$out/glasses.png");

// 3. Party hat
$img = canvas();
$red = imagecolorallocate($img, 220, 50, 60);
$yellow = imagecolorallocate($img, 250, 210, 40);
imagefilledpolygon($img, [320, 10, 250, 170, 390, 170], $red);
imagesetthickness($img, 10);
imageline($img, 290, 90, 350, 90, $yellow);
imageline($img, 272, 130, 368, 130, $yellow);
imagefilledellipse($img, 320, 12, 36, 36, $yellow);
save($img, "$out/hat.png");

// 4. Mustache
$img = canvas();
$brown = imagecolorallocate($img, 80, 45, 20);
imagefilledellipse($img, 285, 320, 110, 45, $brown);
imagefilledellipse($img, 355, 320, 110, 45, $brown);
imagefilledellipse($img, 230, 310, 40, 30, $brown);
imagefilledellipse($img, 410, 310, 40, 30, $brown);
save($img, "$out/mustache.png");

// 5. Cat ears
$img = canvas();
$grey = imagecolorallocate($img, 90, 90, 90);
$pink = imagecolorallocate($img, 240, 160, 180);
imagefilledpolygon($img, [180, 20, 140, 160, 260, 120], $grey);
imagefilledpolygon($img, [460, 20, 380, 120, 500, 160], $grey);
imagefilledpolygon($img, [185, 50, 160, 140, 235, 115], $pink);
imagefilledpolygon($img, [455, 50, 405, 115, 480, 140], $pink);
save($img, "$out/cat-ears.png");

// 6. Hearts
$img = canvas();
$heart = imagecolorallocate($img, 230, 40, 90);
foreach ([[60, 60, 1.0], [580, 60, 0.8], [70, 410, 0.8], [570, 400, 1.0]] as [$x, $y, $s]) {
    $r = (int) (22 * $s);
    imagefilledellipse($img, (int) ($x - $r), $y, 2 * $r + 2, 2 * $r + 2, $heart);
    imagefilledellipse($img, (int) ($x + $r), $y, 2 * $r + 2, 2 * $r + 2, $heart);
    imagefilledpolygon($img, [
        (int) ($x - 2 * $r), $y + 4,
        (int) ($x + 2 * $r), $y + 4,
        $x, (int) ($y + 2.6 * $r),
    ], $heart);
}
save($img, "$out/hearts.png");
