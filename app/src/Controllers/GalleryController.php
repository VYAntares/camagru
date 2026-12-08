<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Image;

final class GalleryController
{
    public const PER_PAGE = 6;

    /** Shows one page of the public gallery, newest pictures first. */
    public function index(): void
    {
        $total = Image::countAll();
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = (int) query('page');
        $page = min(max($page, 1), $pages);

        View::render('gallery/index', [
            'title' => 'Gallery',
            'images' => Image::page(self::PER_PAGE, ($page - 1) * self::PER_PAGE),
            'page' => $page,
            'pages' => $pages,
        ]);
    }
}
