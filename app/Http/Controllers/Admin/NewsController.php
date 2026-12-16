<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;

class NewsController extends PostController
{
    protected string $type = Post::TYPE_NEWS;

    protected string $routePrefix = 'admin.berita';

    protected string $label = 'Berita';

    protected string $defaultCategory = 'Umum';
}
